<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#102f53">
    <title>Student reviews | UniKL MIIT BookHub</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --navy:#102f53; --navy-dark:#0b2542; --navy-mid:#245586; --sky:#dceafb; --ink:#14263d; --muted:#63758a; --line:#dce5ef; --page:#f4f7fb; }
        * { box-sizing:border-box; }
        body { margin:0;min-height:100vh;color:var(--ink);background:var(--page);font-family:'Instrument Sans',Arial,sans-serif; }
        .site-header { position:relative;overflow:hidden;color:#fff;background:radial-gradient(ellipse at 85% 20%,#2b5d8b 0,transparent 36%),linear-gradient(130deg,#0b2542,#173f6b); }
        .site-header::after { position:absolute;content:"";width:380px;height:380px;right:-145px;top:-245px;border:1px solid #ffffff18;border-radius:50%;box-shadow:0 0 0 45px #ffffff08,0 0 0 90px #ffffff05; }
        .header-inner { position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;gap:20px;max-width:1100px;margin:auto;padding:18px 28px; }
        .brand { display:flex;align-items:center;gap:10px;color:#fff;font-weight:800;letter-spacing:-.02em;text-decoration:none; }
        .brand-mark { display:grid;place-items:center;width:38px;height:38px;border-radius:12px;background:#ffffff1d;color:#fff; }
        .back-link { display:inline-flex;align-items:center;gap:8px;padding:9px 13px;border:1px solid #ffffff70;border-radius:9px;color:#fff;font-size:.86rem;font-weight:700;text-decoration:none;transition:background .2s,color .2s; }
        .back-link:hover { color:var(--navy);background:#fff; }
        .page-intro { position:relative;z-index:1;max-width:1100px;margin:auto;padding:28px 28px 48px; }
        .eyebrow { margin:0 0 8px;color:#b8d5f5;font-size:.75rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase; }
        .page-intro h1 { margin:0;color:#fff;font-size:clamp(2rem,4vw,3rem);font-weight:800;letter-spacing:-.055em; }
        .page-intro p { max-width:620px;margin:9px 0 0;color:#d3e1f0;line-height:1.65; }
        .page-main { position:relative;z-index:2;max-width:1100px;margin:-20px auto 0;padding:0 28px 56px; }
        .review-list { display:grid;gap:14px; }
        .review-card { display:grid;grid-template-columns:52px minmax(0,1fr) auto;align-items:start;gap:16px;padding:20px;border:1px solid var(--line);border-radius:16px;background:#fff;box-shadow:0 10px 30px #173f6b08;transition:border-color .2s,box-shadow .2s; }
        .review-card:hover { border-color:#b7cbe0;box-shadow:0 14px 34px #173f6b11; }
        .review-icon { display:grid;place-items:center;width:52px;height:52px;border-radius:15px;color:var(--navy-mid);background:var(--sky);font-size:1.2rem; }
        .review-content { min-width:0; }
        .review-kicker { margin:0 0 4px;color:var(--navy-mid);font-size:.68rem;font-weight:800;letter-spacing:.1em;text-transform:uppercase; }
        .review-book { margin:0;color:var(--navy);font-size:1.05rem;font-weight:800;line-height:1.4;overflow-wrap:anywhere; }
        .review-student { display:flex;flex-wrap:wrap;gap:8px 15px;margin:7px 0 12px;color:var(--muted);font-size:.81rem; }
        .review-student span { display:inline-flex;align-items:center;gap:6px; }
        .review-student i { color:var(--navy-mid); }
        .rating { display:flex;align-items:center;gap:8px;margin-bottom:9px;color:#d18a18;font-size:1rem;letter-spacing:.08em; }
        .rating-value { color:#536a82;font-size:.78rem;font-weight:800;letter-spacing:0; }
        .review-comment { margin:0;color:#425a73;font-size:.9rem;line-height:1.65;overflow-wrap:anywhere; }
        .review-comment.is-empty { color:#8292a4;font-style:italic; }
        .delete-button { display:inline-flex;align-items:center;gap:7px;padding:8px 11px;border:1px solid #e8c3c7;border-radius:9px;color:#8b3038;background:#fff;font-size:.8rem;font-weight:700;transition:background .15s,border-color .15s; }
        .delete-button:hover { border-color:#ddaeb4;background:#fff0f1; }
        .review-status {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: .72rem;
            font-weight: 800;
            text-transform: capitalize;
        }

        .review-status.published {
            color: #176b43;
            background: #e5f5ec;
        }

        .review-status.removed {
            color: #9b3038;
            background: #fdebed;
        }

        .remove-button,
        .restore-button {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 11px;
            border: 1px solid;
            border-radius: 9px;
            background: #fff;
            font-size: .8rem;
            font-weight: 700;
            cursor: pointer;
        }

        .remove-button {
            color: #8b3038;
            border-color: #e8c3c7;
        }

        .remove-button:hover {
            background: #fff0f1;
        }

        .restore-button {
            color: #176b43;
            border-color: #b9dfc9;
        }

        .restore-button:hover {
            background: #eaf8f0;
        }
        .empty-state { padding:58px 24px;border:1px dashed #b9cadd;border-radius:18px;background:#fff;text-align:center; }
        .empty-icon { display:grid;place-items:center;width:60px;height:60px;margin:0 auto 17px;border-radius:18px;color:var(--navy-mid);background:var(--sky);font-size:1.55rem; }
        .empty-state h2 { margin:0 0 8px;color:var(--navy);font-size:1.2rem;font-weight:800; }
        .empty-state p { max-width:440px;margin:0 auto;color:var(--muted);line-height:1.6; }
        @media(max-width:600px) { .header-inner { padding:14px 18px; } .page-intro { padding:25px 20px 42px; } .page-main { padding:0 14px 36px; } .review-card { grid-template-columns:44px minmax(0,1fr);gap:12px;padding:16px; } .review-icon { width:44px;height:44px;border-radius:13px;font-size:1.1rem; } .review-book { font-size:.98rem; } .delete-button { grid-column:2;justify-self:start; } .back-link span { display:none; } }
        .search-panel {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            margin-bottom: 16px;
            padding: 16px;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 10px 30px #173f6b08;
        }

        .search-field {
            flex: 1;
            min-width: 180px;
        }

        .filter-field {
            flex: 0 0 155px;
            min-width: 0;
        }

        .form-label {
            margin-bottom: 6px;
            color: #29435f;
            font-size: .8rem;
            font-weight: 700;
        }

        .form-control,
        .form-select {
            min-height: 42px;
            border: 1px solid #d5dfeb;
            border-radius: 9px;
            color: var(--ink);
            font-size: .88rem;
            box-shadow: none;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #6e9bc9;
            box-shadow: 0 0 0 3px #dceafb;
        }

        .btn {
            border-radius: 9px;
            font-weight: 700;
        }

        .btn-primary {
            color: #fff;
            background: var(--navy);
            border-color: var(--navy);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            color: #fff;
            background: var(--navy-dark);
            border-color: var(--navy-dark);
        }

        .btn-outline-secondary {
            color: #526b86;
            border-color: #c9d5e2;
        }

        .btn-outline-secondary:hover {
            color: var(--navy);
            border-color: #a9bed4;
            background: #eaf1f9;
        }

        @media(max-width: 760px) {
            .search-panel {
                align-items: stretch;
                flex-direction: column;
            }

            .filter-field {
                flex: initial;
            }
        }

        @media(max-width: 600px) {
            .search-panel {
                padding: 14px;
            }

            .search-panel .btn {
                width: 100%;
            }
        }

        .search-actions {
            display: flex;
            align-items: flex-end;
            gap: 8px;
            flex: 0 0 auto;
            padding-bottom: 0;
        }

        .search-actions .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            height: 42px;
            padding: 7px 14px;
            font-size: .82rem;
            font-weight: 700;
            border-radius: 9px;
            white-space: nowrap;
        }

        .search-actions .btn i {
            font-size: .8rem;
        }

        @media(max-width: 760px) {
            .search-actions {
                width: 100%;
            }

            .search-actions .btn {
                flex: 1;
            }
        }

        .review-details {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 14px;
        }

        .review-detail-group {
            min-width: 0;
        }

        .review-detail-label {
            margin: 0 0 5px;
            color: #29435f;
            font-size: .8rem;
            font-weight: 800;
        }

        .review-details .rating {
            margin-bottom: 0;
        }

        .review-details .review-comment {
            margin: 0;
        }
    </style>
</head>
<body>
    @include('components.bookhub-sidebar')
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ url('/') }}">
                <span class="brand-mark" aria-hidden="true"><i class="bi bi-book-half"></i></span>
                <span>UniKL MIIT BookHub</span>
            </a>
            <a href="{{ route('dashboard') }}" class="back-link"><i class="bi bi-arrow-left" aria-hidden="true"></i><span>Back to dashboard</span></a>
        </div>
        <div class="page-intro">
            <p class="eyebrow">Community feedback</p>
            <h1>Student reviews</h1>
            <p>Review ratings and comments submitted by UniKL MIIT BookHub students.</p>
        </div>
    </header>

    <main class="page-main">
        <form action="{{ route('admin.reviews.adminreview') }}" method="GET" class="search-panel">

            <div class="search-field">
                <label for="search" class="form-label">Search Reviews</label>
                <input
                    type="text"
                    name="search"
                    id="search"
                    class="form-control"
                    placeholder="Search book, student or comment..."
                    value="{{ request('search') }}">
            </div>

            <div class="filter-field">
                <label for="rating" class="form-label">Rating</label>
                <select name="rating" id="rating" class="form-select">
                    <option value="">All Ratings</option>
                    @for($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>
                            {{ $i }} Stars
                        </option>
                    @endfor
                </select>
            </div>

            <div class="filter-field">
                <label for="status" class="form-label">Review Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>
                        Published
                    </option>
                    <option value="removed" {{ request('status') === 'removed' ? 'selected' : '' }}>
                        Removed
                    </option>
                </select>
            </div>

            <div class="search-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1" aria-hidden="true"></i>
                    Search
                </button>

                <a href="{{ route('admin.reviews.adminreview') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i>
                    Reset
                </a>
            </div>

        </form>
        @forelse($reviews as $review)
            <div class="review-list mb-3">
                <article class="review-card">
                    <div class="review-icon" aria-hidden="true"><i class="bi bi-chat-square-quote"></i></div>
                    <div class="review-content">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                            <p class="review-kicker mb-0">Student review</p>

                            <span class="review-status {{ $review->review_status ?? 'published' }}">
                                {{ str_replace('_', ' ', $review->review_status ?? 'published') }}
                            </span>
                        </div>
                        <h2 class="review-book">
                            {{ $review->book?->title ?? 'Book unavailable' }}
                        </h2>

                        <div class="review-student">
                            <span>
                                <i class="bi bi-person-circle" aria-hidden="true"></i>
                                Review written by: {{ $review->user?->name ?? 'N/A' }}
                            </span>

                            @if($review->created_at)
                                <span>
                                    <i class="bi bi-clock" aria-hidden="true"></i>
                                    Review posted: {{ $review->created_at->format('d M Y, h:i A') }}
                                </span>
                            @endif
                        </div>

                        <div class="review-details">
                            <div class="review-detail-group">
                                <p class="review-detail-label">Rating</p>
                                <div class="rating" aria-label="{{ $review->rating }} out of 5 stars">
                                    <span aria-hidden="true">
                                        {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', max(0, 5 - $review->rating)) }}
                                    </span>
                                    <span class="rating-value">{{ $review->rating }}/5</span>
                                </div>
                            </div>

                            <div class="review-detail-group">
                                <p class="review-detail-label">Review Comment</p>
                                <p class="review-comment {{ $review->comment ? '' : 'is-empty' }}">
                                    {{ $review->comment ?? 'No comment was added.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    @if(($review->review_status ?? 'published') === 'published')
                        <form action="{{ route('admin.reviews.remove', $review->id) }}"
                            method="POST"
                            onsubmit="return confirm('Remove this review? It will no longer be visible to students.')">
                            @csrf

                            <button type="submit" class="remove-button">
                                <i class="bi bi-eye-slash" aria-hidden="true"></i>
                                <span>Remove Review</span>
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.reviews.restore', $review->id) }}"
                            method="POST"
                            onsubmit="return confirm('Restore this review and make it visible to students again?')">
                            @csrf

                            <button type="submit" class="restore-button">
                                <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                                <span>Restore Review</span>
                            </button>
                        </form>
                    @endif
                </article>
            </div>
        @empty
            <section class="empty-state">
                <div class="empty-icon"><i class="bi bi-star" aria-hidden="true"></i></div>
                <h2>No student reviews yet</h2>
                <p>Reviews submitted by students will appear here.</p>
            </section>
        @endforelse
    </main>
</body>
</html>
