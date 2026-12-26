<!DOCTYPE html>
<html>
<head>
    <title>Report Notification</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px; color: #333;">

@if($report->type === 'review')

    {{-- RATING & REVIEW REPORT EMAIL --}}

    @if($status == 'pending')

        @if($audience == 'student')
            <h2>Rating & Review Report Submitted</h2>
            <p>Thank you for letting us know. Your rating and review report has been received and is pending review by the UniKL MIIT BookHub team.</p>
        @else
            <h2>New Rating & Review Report Submitted</h2>
            <p>A new rating and review report has been submitted and requires your review.</p>
        @endif

    @elseif($status == 'resolved')

        <h2>Rating & Review Report Resolved</h2>

        @if($audience == 'admin')
            <p>
                Admin {{ $reviewerName }} has reviewed Rating & Review Report #{{ $report->id }}
                and marked it as resolved.
            </p>
        @else
            <p>Your submitted rating and review report has been reviewed and resolved by an administrator.</p>
        @endif

    @elseif($status == 'rejected')

        <h2>Rating & Review Report Rejected</h2>

        @if($audience == 'admin')
            <p>
                Admin {{ $reviewerName }} has reviewed Rating & Review Report #{{ $report->id }}
                and marked it as rejected.
            </p>
        @else
            <p>Your submitted rating and review report has been reviewed and rejected by an administrator.</p>
        @endif

    @endif

    <hr>

    <h3>Report Details</h3>

    <p><strong>Report ID:</strong> {{ $report->id }}</p>
    <p><strong>Report Type:</strong> Rating & Review Report</p>
    <p><strong>Report Status:</strong> {{ strtoupper($status) }}</p>
    <p><strong>Reporting Student:</strong> {{ optional($report->user)->name }}</p>
    <p><strong>Report Reason:</strong> {{ $report->reason }}</p>

    @if($report->description)
        <p><strong>Additional Description:</strong></p>
        <p>{{ $report->description }}</p>
    @endif

    <hr>

    <h3>Reported Review Details</h3>

    @if($report->review)

        <p><strong>Review Status:</strong> {{ ucfirst($report->review->review_status) }}</p>

        <p><strong>Book Title:</strong>
            {{ optional($report->review->book)->title ?? 'Book information unavailable' }}
        </p>

        <p><strong>Review Written By:</strong>
            {{ optional($report->review->user)->name ?? 'Unknown' }}
        </p>

        <p><strong>Review Posted:</strong>
            {{ $report->review->created_at
                ? $report->review->created_at->format('d M Y, h:i A')
                : 'Unavailable' }}
        </p>

        <p><strong>Rating:</strong>
            {{ $report->review->rating }}/5
        </p>

        <p><strong>Review Comment:</strong></p>
        <p>{{ $report->review->comment }}</p>

    @else
        <p>The reported review is no longer available.</p>
    @endif

    @if($status == 'resolved' || $status == 'rejected')
        <hr>
        <h3>Admin Review</h3>
        <p>{{ $report->admin_review ?: 'No additional comments provided.' }}</p>
    @endif

    @if($status == 'pending')
        @if($audience == 'student')
            <p>You can check for updates to your report in the My Reports section.</p>
        @else
            <p>Please review the report in the admin panel.</p>
        @endif
    @elseif($audience == 'student')
        <p>You can view your report status in the student panel.</p>
    @else
        <p>Please review the report in the admin panel.</p>
    @endif

@else

    {{-- EXISTING BOOK LISTING REPORT EMAIL - PRESERVED --}}

    @if($status == 'pending')

        @if($audience == 'student')
            <h2>We received your report</h2>
            <p>Thank you for letting us know. Your report has been received and is pending review by the UniKL MIIT BookHub team.</p>
        @else
            <h2>New Report Submitted</h2>
            <p>A new report has been submitted and requires your review.</p>
        @endif

    @elseif($status == 'resolved')

        <h2>Report Resolved</h2>

        @if($audience == 'admin')
            <p>
                Admin {{ $reviewerName }} has reviewed Report #{{ $report->id }}
                and marked it as resolved.
            </p>
        @else
            <p>Your submitted report has been reviewed and resolved by an administrator.</p>
        @endif

    @elseif($status == 'rejected')

        <h2>Report Rejected</h2>

        @if($audience == 'admin')
            <p>
                Admin {{ $reviewerName }} has reviewed Report #{{ $report->id }}
                and marked it as rejected.
            </p>
        @else
            <p>Your submitted report has been reviewed and rejected by an administrator.</p>
        @endif

    @endif

    <hr>

    <p><strong>Report ID:</strong> {{ $report->id }}</p>
    <p><strong>Status:</strong> {{ strtoupper($status) }}</p>
    <p><strong>Reporting Student:</strong> {{ $report->user->name }}</p>
    <p><strong>Book:</strong> {{ $report->book->title }}</p>
    <p><strong>Reason:</strong> {{ $report->reason }}</p>

    @if($status == 'resolved' || $status == 'rejected')
        <p><strong>Admin Review:</strong></p>
        <p>{{ $report->admin_review ?: 'No additional comments provided.' }}</p>
    @endif

    @if($status == 'pending')
        @if($audience == 'student')
            <p>You can check for updates to your report in the My Reports section.</p>
        @else
            <p>Please review the report in the admin panel.</p>
        @endif
    @elseif($audience == 'student')
        <p>You can view your report status in the student panel.</p>
    @else
        <p>Please review the report in the admin panel.</p>
    @endif

@endif

    <hr>

    <p>Regards,<br>UniKL MIIT BookHub Team</p>

</body>
</html>
