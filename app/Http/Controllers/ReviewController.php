<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BookRequest;
use App\Models\Review;
use App\Notifications\NewReviewNotification;
use App\Models\Report;

class ReviewController extends Controller
{
    // ⭐ show review form
    
    public function create($requestId)
    {
        $bookRequest = BookRequest::with(['book', 'requester', 'owner'])
            ->findOrFail($requestId);

        // Allow reviews for both Sell and Exchange transactions.
        if (
            !$bookRequest->book ||
            !in_array($bookRequest->book->listing_type, ['sell', 'exchange'], true)
        ) {
            abort(404);
        }

        // Only the buyer and seller can review each other.
        $isRequester = $bookRequest->requester_id == auth()->id();
        $isOwner = $bookRequest->owner_id == auth()->id();

        if (!$isRequester && !$isOwner) {
            return back()->with('error', 'Unauthorized.');
        }

        // Both students must confirm handover first.
        if ($bookRequest->status !== 'completed') {
            return back()->with('error', 'You can only review after both students confirm handover.');
        }

        // Determine who receives the review.
        $reviewedUser = $isRequester
            ? $bookRequest->owner
            : $bookRequest->requester;

        // Prevent duplicate reviews for this transaction.
        $existing = Review::where('book_request_id', $bookRequest->id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($existing) {
            return back()->with('error', 'You have already reviewed this transaction.');
        }

        return view('review-create', [
            'request' => $bookRequest,
            'reviewedUser' => $reviewedUser,
        ]);
    }


    // ⭐ store review
    
    public function store(Request $request, $requestId)
    {
        $bookRequest = BookRequest::with(['book', 'requester', 'owner'])
            ->findOrFail($requestId);

        // Sell reviews only. Keep Exchange unchanged.
        if (
            !$bookRequest->book ||
            !in_array($bookRequest->book->listing_type, ['sell', 'exchange'], true)
        ) {
            abort(404);
        }

        $isRequester = $bookRequest->requester_id == auth()->id();
        $isOwner = $bookRequest->owner_id == auth()->id();

        if (!$isRequester && !$isOwner) {
            return back()->with('error', 'Unauthorized.');
        }

        if ($bookRequest->status !== 'completed') {
            return back()->with('error', 'Both students must confirm handover before reviewing.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:2000',
        ]);

        $existing = Review::where('book_request_id', $bookRequest->id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($existing) {
            return back()->with('error', 'You have already reviewed this transaction.');
        }

        // Review the other student.
        $reviewedUserId = $isRequester
            ? $bookRequest->owner_id
            : $bookRequest->requester_id;

        $review = Review::create([
            'book_id' => $bookRequest->book_id,
            'book_request_id' => $bookRequest->id,
            'user_id' => auth()->id(),
            'reviewed_user_id' => $reviewedUserId,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        // Notify the student who received the review.
        $reviewedUser = $isRequester
            ? $bookRequest->owner
            : $bookRequest->requester;

            \Log::info('Review notification debug', [
            'review_id' => $review->id,
            'reviewer_id' => auth()->id(),
            'recipient_id' => $reviewedUser?->id,
        ]);

        try {
            $reviewedUser->notify(new NewReviewNotification($review));

            \Log::info('Review notification sent successfully', [
                'recipient_id' => $reviewedUser->id,
            ]);

        } catch (\Throwable $e) {
            \Log::error('Review notification failed', [
                'recipient_id' => $reviewedUser->id,
                'error' => $e->getMessage(),
            ]);
        }
        
        if ($isRequester) {
            return redirect('/sent-requests')
                ->with('success', 'Review submitted successfully!');
        }

        return redirect()->route('inbox')
            ->with('success', 'Review submitted successfully!');
    }


    public function myReviews()
    {
        $reviews = Review::with('book')
            ->where('user_id', auth()->id())
            ->where('review_status', 'published')
            ->latest()
            ->get();

        return view('my-reviews', compact('reviews'));
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        // only owner can delete
        if ($review->user_id != auth()->id()) {
            return back()->with('error', 'Unauthorized');
        }

        $review->delete();

        return back()->with('success', 'Review deleted successfully!');
    }

    public function received()
    {
        $reviews = Review::with(['book', 'user'])
            ->where('review_status', 'published')
            ->where(function ($query) {
                $query->where('reviewed_user_id', auth()->id())

                    // Preserve older reviews created before the new columns.
                    ->orWhere(function ($legacyQuery) {
                        $legacyQuery->whereNull('reviewed_user_id')
                            ->whereHas('book', function ($bookQuery) {
                                $bookQuery->where('user_id', auth()->id());
                            });
                    });
            })
            ->latest()
            ->get();

        // Get all review IDs that this student has already reported
        // and are still pending.
        $pendingReportReviewIds = Report::where('type', 'review')
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->whereIn('review_id', $reviews->pluck('id'))
            ->pluck('review_id')
            ->flip();

        // Attach a flag to each review for the Blade page.
        $reviews->each(function ($review) use ($pendingReportReviewIds) {
            $review->has_pending_report = isset($pendingReportReviewIds[$review->id]);
        });

        return view('received', compact('reviews'));
    }

    public function adminreview()
    {
        $query = Review::with(['book', 'user']);

        // Search by book title, student name or review comment
        if (request()->filled('search')) {
            $search = request('search');

            $query->where(function ($q) use ($search) {
                $q->where('comment', 'like', "%{$search}%")
                    ->orWhereHas('book', function ($bookQuery) use ($search) {
                        $bookQuery->where('title', 'like', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by rating
        if (request()->filled('rating')) {
            $query->where('rating', request('rating'));
        }

        // Filter by review status
        if (request()->filled('status')) {
            $query->where('review_status', request('status'));
        }

        // Filter by date range
        if (request()->filled('date_from')) {
            $query->whereDate('created_at', '>=', request('date_from'));
        }

        if (request()->filled('date_to')) {
            $query->whereDate('created_at', '<=', request('date_to'));
        }

        $reviews = $query->latest()->get();

        return view('admin.reviews.adminreview', compact('reviews'));
    }

    public function adminDestroy($id)
    {
        $review = Review::findOrFail($id);

        // optional: restrict only admin/super_admin
        if (!in_array(auth()->user()->role, ['admin', 'super_admin'])) {
            return back()->with('error', 'Unauthorized');
        }

        $review->delete();

        return back()->with('success', 'Review deleted successfully!');
    }

    public function report(Request $request, $reviewId)
    {
        $review = Review::findOrFail($reviewId);

        // Only the student who received the review can report it.
        if ($review->reviewed_user_id != auth()->id()) {
            return back()->with('error', 'You are not authorized to report this review.');
        }

        // Prevent reporting reviews that are no longer published.
        if ($review->review_status !== 'published') {
            return back()->with('error', 'This review is no longer available for reporting.');
        }

        // Prevent duplicate pending reports from the same student.
        $existingReport = Report::where('type', 'review')
            ->where('review_id', $review->id)
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->whereNull('deleted_at')
            ->exists();

        if ($existingReport) {
            return back()->with('error', 'You have already reported this review.');
        }

        $validated = $request->validate([
            'reason' => [
                'required',
                'string',
                'in:Inappropriate or offensive language,Harassment or personal attacks,Discriminatory content,Spam or irrelevant content,False or misleading information,Other'
            ],
            'description' => 'nullable|string|max:1000',
        ]);

        $report = new Report();

        $report->type = 'review';
        $report->book_id = null;
        $report->review_id = $review->id;
        $report->user_id = auth()->id();
        $report->reason = $validated['reason'];
        $report->description = $validated['description'] ?? null;
        $report->status = 'pending';

        $report->save();

        return back()->with('success', 'Review reported successfully. Admin will review your report.');
    }

    // Admin: Remove a review
    public function removeReview($id)
    {
        $review = Review::findOrFail($id);

        $review->review_status = 'removed';
        $review->save();

        return back()->with('success', 'Review removed successfully.');
    }

    // Admin: Restore a review
    public function restoreReview($id)
    {
        $review = Review::findOrFail($id);

        $review->review_status = 'published';
        $review->save();

        return back()->with('success', 'Review restored successfully.');
    }
}