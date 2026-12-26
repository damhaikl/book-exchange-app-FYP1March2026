<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#102f53">
    <title>Deleted reports | UniKL MIIT BookHub</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --navy: #102f53;
            --navy-dark: #0b2542;
            --navy-mid: #245586;
            --sky: #dceafb;
            --ink: #14263d;
            --muted: #63758a;
            --line: #dce5ef;
            --page: #f4f7fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--ink);
            background: var(--page);
            font-family: 'Instrument Sans', Arial, sans-serif;
        }

        .site-header {
            position: relative;
            overflow: hidden;
            color: #fff;
            background:
                radial-gradient(ellipse at 85% 20%, #2b5d8b 0, transparent 36%),
                linear-gradient(130deg, #0b2542, #173f6b);
        }

        .site-header::after {
            position: absolute;
            content: "";
            width: 380px;
            height: 380px;
            right: -145px;
            top: -245px;
            border: 1px solid #ffffff18;
            border-radius: 50%;
            box-shadow: 0 0 0 45px #ffffff08, 0 0 0 90px #ffffff05;
        }

        .header-inner {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            max-width: 1160px;
            margin: auto;
            padding: 18px 28px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            font-weight: 800;
            letter-spacing: -.02em;
            text-decoration: none;
        }

        .brand:hover {
            color: #fff;
        }

        .brand-mark {
            display: grid;
            place-items: center;
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: #ffffff1d;
            color: #fff;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 13px;
            border: 1px solid #ffffff70;
            border-radius: 9px;
            color: #fff;
            font-size: .86rem;
            font-weight: 700;
            text-decoration: none;
            transition: background .2s, color .2s;
        }

        .back-link:hover {
            color: var(--navy);
            background: #fff;
        }

        .page-intro {
            position: relative;
            z-index: 1;
            max-width: 1160px;
            margin: auto;
            padding: 28px 28px 48px;
        }

        .eyebrow {
            margin: 0 0 8px;
            color: #b8d5f5;
            font-size: .75rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .page-intro h1 {
            margin: 0;
            color: #fff;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            letter-spacing: -.055em;
        }

        .page-intro p {
            max-width: 650px;
            margin: 9px 0 0;
            color: #d3e1f0;
            line-height: 1.65;
        }

        .page-main {
            position: relative;
            z-index: 2;
            max-width: 1160px;
            margin: -20px auto 0;
            padding: 0 28px 56px;
        }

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
        }

        .filter-type-field {
            flex: 0 0 205px;
            min-width: 0;
        }

        .filter-conditional-field {
            flex: 0 1 220px;
            min-width: 180px;
        }

        .filter-date-range {
            display: grid;
            flex: 1 1 350px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .filter-conditional-field[hidden] {
            display: none !important;
        }

        .filter-type-field .form-select,
        .filter-conditional-field .form-select {
            width: 100%;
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

        .report-list {
            display: grid;
            gap: 15px;
        }

        .report-card {
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 10px 30px #173f6b08;
        }

        .report-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding: 19px 21px 15px;
            border-bottom: 1px solid #e8edf3;
        }

        .report-kicker {
            margin: 0 0 5px;
            color: var(--navy-mid);
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .report-header h2 {
            margin: 0;
            color: var(--navy);
            font-size: 1.12rem;
            font-weight: 800;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .report-subtitle {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 15px;
            margin: 7px 0 0;
            color: var(--muted);
            font-size: .8rem;
        }

        .report-subtitle span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .report-subtitle i {
            color: var(--navy-mid);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 8px;
            font-size: .74rem;
            font-weight: 800;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .status-badge.pending {
            color: #825711;
            background: #fff2d7;
        }

        .status-badge.resolved {
            color: #23744a;
            background: #e4f4eb;
        }

        .status-badge.rejected {
            color: #a7333d;
            background: #fdebed;
        }

        .status-badge.unknown {
            color: #526b86;
            background: #eaf1f9;
        }

        .report-body {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 24px;
            padding: 19px 21px 21px;
        }

        .report-details {
            min-width: 0;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .detail-group {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .detail-label {
            margin: 0 0 4px;
            color: #29435f;
            font-size: .8rem;
            font-weight: 800;
            letter-spacing: normal;
            text-transform: none;
        }

        .detail-value {
            margin: 0;
            color: #63758a;
            font-size: .88rem;
            line-height: 1.65;
            overflow-wrap: anywhere;
        }

        .rating-line {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 3px;
        }

        .reviewed-by {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            width: fit-content;
            max-width: 100%;
            margin-top: 14px;
            padding: 10px 14px;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #f5f8fc;
        }

        .reviewer-avatar {
            display: grid;
            place-items: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 10px;
            color: #245586;
            background: #dceafb;
            font-size: 1.1rem;
        }

        .reviewer-label {
            margin: 0 0 3px;
            color: #71849a;
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .reviewer-name {
            margin: 0;
            color: #102f53;
            font-size: .88rem;
            font-weight: 800;
        }

        .report-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            gap: 8px;
            flex: 0 0 auto;
        }

        .report-actions .btn {
            min-height: 38px;
            font-size: .8rem;
        }

        .restore-button {
            color: #1d6848;
            border-color: #b7ddc9;
            background: #eff9f3;
        }

        .restore-button:hover {
            color: #155638;
            border-color: #8ec6a7;
            background: #e2f3e9;
        }

        .alert {
            border: 0;
            border-radius: 12px;
        }

        .empty-state {
            padding: 58px 24px;
            border: 1px dashed #b9cadd;
            border-radius: 18px;
            background: #fff;
            text-align: center;
        }

        .empty-icon {
            display: grid;
            place-items: center;
            width: 60px;
            height: 60px;
            margin: 0 auto 17px;
            border-radius: 18px;
            color: var(--navy-mid);
            background: var(--sky);
            font-size: 1.55rem;
        }

        .empty-state h2 {
            margin: 0 0 8px;
            color: var(--navy);
            font-size: 1.2rem;
            font-weight: 800;
        }

        .empty-state p {
            max-width: 440px;
            margin: 0 auto;
            color: var(--muted);
            line-height: 1.6;
        }

        @media (max-width: 760px) {
            .report-body {
                flex-direction: column;
            }

            .report-actions {
                width: 100%;
            }
        }

        @media (max-width: 600px) {
            .header-inner {
                padding: 14px 18px;
            }

            .page-intro {
                padding: 25px 20px 42px;
            }

            .page-main {
                padding: 0 14px 36px;
            }

            .search-panel {
                align-items: stretch;
                flex-direction: column;
                padding: 14px;
            }

            .search-panel .filter-type-field,
            .search-panel .filter-conditional-field {
                flex: initial;
                min-width: 0;
            }

            .filter-date-range {
                grid-template-columns: 1fr;
            }

            .search-panel .btn {
                width: 100%;
            }

            .report-header {
                padding: 16px;
            }

            .report-body {
                gap: 14px;
                padding: 16px;
            }

            .report-actions .btn {
                flex: 1;
            }

            .back-link span {
                display: none;
            }
        }
    </style>
</head>

<body>
    @include('components.bookhub-sidebar')
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ url('/') }}">
                <span class="brand-mark" aria-hidden="true">
                    <i class="bi bi-book-half"></i>
                </span>
                <span>UniKL MIIT BookHub</span>
            </a>

            <a href="{{ route('dashboard') }}" class="back-link">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                <span>Back to dashboard</span>
            </a>
        </div>

        <div class="page-intro">
            <p class="eyebrow">Admin report archive</p>
            <h1>Deleted reports</h1>
            <p>Review deleted reports and recover them to their previous status when necessary.</p>
        </div>
    </header>

    <main class="page-main">
        @if(session('success'))
            <div class="alert alert-success mb-3" role="status">
                <i class="bi bi-check-circle me-2" aria-hidden="true"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger mb-3" role="alert">
                <i class="bi bi-exclamation-circle me-2" aria-hidden="true"></i>
                {{ session('error') }}
            </div>
        @endif

        @include('admin.partials.report-filters')

        <div class="report-list">
            @forelse($reports as $report)
                <article class="report-card">
                    <header class="report-header">
                        <div>
                            <p class="report-kicker">
                                Submitted by {{ $report->user?->name ?? 'N/A' }}
                            </p>

                            @if($report->type === 'review')
                                <h2>Reported Review</h2>
                            @else
                                <h2>{{ $report->book?->title ?? 'Book unavailable' }}</h2>
                            @endif

                            <div class="report-subtitle">
                                <span>
                                    <i class="bi bi-calendar3" aria-hidden="true"></i>
                                    Report submitted {{ $report->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                                </span>

                                <span>
                                    <i class="bi bi-trash3" aria-hidden="true"></i>
                                    Deleted {{ $report->deleted_at?->format('d M Y, h:i A') ?? 'N/A' }}
                                </span>

                                @if($report->type === 'review' && $report->review)
                                    <span>
                                        <i class="bi bi-person" aria-hidden="true"></i>
                                        Review author: {{ $report->review->user?->name ?? 'N/A' }}
                                    </span>

                                    <span>
                                        <i class="bi bi-calendar-check" aria-hidden="true"></i>
                                        Review posted {{ $report->review->created_at?->format('d M Y') ?? 'N/A' }}
                                    </span>
                                @elseif($report->type !== 'review' && $report->book)
                                    <span>
                                        <i class="bi bi-person" aria-hidden="true"></i>
                                        Book owner: {{ $report->book->user?->name ?? 'N/A' }}
                                    </span>

                                    <span>
                                        <i class="bi bi-calendar-check" aria-hidden="true"></i>
                                        Listing posted {{ $report->book->created_at?->format('d M Y') ?? 'N/A' }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        @php
                            $previousStatus = $report->status ?? 'unknown';
                        @endphp

                        <span class="status-badge {{ in_array($previousStatus, ['pending', 'resolved', 'rejected']) ? $previousStatus : 'unknown' }}">
                            <i class="bi bi-circle-fill" style="font-size:.42rem" aria-hidden="true"></i>
                            {{ ucfirst($previousStatus) }} before deletion
                        </span>
                    </header>

                    <div class="report-body">
                        <div class="report-details">

                            @if($report->type === 'review')
                                {{-- REPORTED REVIEW --}}

                                @if($report->review)
                                    <div class="detail-group">
                                        <p class="detail-label">Rating</p>

                                        <p class="detail-value">
                                            <span class="rating-line">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $report->review->rating)
                                                        <i class="bi bi-star-fill text-warning"></i>
                                                    @else
                                                        <i class="bi bi-star text-warning"></i>
                                                    @endif
                                                @endfor

                                                {{ $report->review->rating }}/5
                                            </span>
                                        </p>
                                    </div>

                                    <div class="detail-group">
                                        <p class="detail-label">Review Comment</p>
                                        <p class="detail-value">
                                            {{ $report->review->comment ?? 'No comment available' }}
                                        </p>
                                    </div>
                                @else
                                    <div class="detail-group">
                                        <p class="detail-label">Reported Review</p>
                                        <p class="detail-value">Review unavailable</p>
                                    </div>
                                @endif

                            @else
                                {{-- BOOK LISTING REPORT --}}

                                @if($report->book)
                                    <div class="detail-group">
                                        <p class="detail-label">Book Description</p>
                                        <p class="detail-value">
                                            {{ $report->book->description ?? 'No description available' }}
                                        </p>
                                    </div>
                                @else
                                    <div class="detail-group">
                                        <p class="detail-label">Book Description</p>
                                        <p class="detail-value">Book unavailable</p>
                                    </div>
                                @endif
                            @endif

                            <div class="detail-group">
                                <p class="detail-label">Report Reason</p>
                                <p class="detail-value">
                                    <strong>{{ $report->reason }}</strong>
                                </p>
                            </div>

                            @if($report->description)
                                <div class="detail-group">
                                    <p class="detail-label">Report Description</p>
                                    <p class="detail-value">{{ $report->description }}</p>
                                </div>
                            @endif

                            @if($report->admin_review)
                                <div class="detail-group">
                                    <p class="detail-label">Admin Review</p>
                                    <p class="detail-value">{{ $report->admin_review }}</p>
                                </div>
                            @endif

                            @if($report->reviewer)
                                <div class="reviewed-by">
                                    <div class="reviewer-avatar">
                                        <i class="bi bi-person-fill" aria-hidden="true"></i>
                                    </div>

                                    <div>
                                        <p class="reviewer-label">Reviewed By</p>
                                        <p class="reviewer-name">{{ $report->reviewer->name }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="report-actions">
                            @if($report->type === 'review')
                                <a href="{{ route('admin.reviews.adminreview') }}"
                                   class="btn btn-outline-secondary"
                                   target="_blank"
                                   rel="noopener">
                                    <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i>
                                    View Review
                                </a>
                            @else
                                @if($report->book_id)
                                    <a href="{{ url('/book/' . $report->book_id) }}"
                                       class="btn btn-outline-secondary"
                                       target="_blank"
                                       rel="noopener">
                                        <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i>
                                        View Listing
                                    </a>
                                @endif
                            @endif

                            <form method="POST"
                                  action="{{ route('admin.reports.restore', $report->id) }}"
                                  onsubmit="return confirm('Recover this report and return it to its previous status?')">
                                @csrf

                                <button type="submit" class="btn restore-button">
                                    <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i>
                                    Recover Report
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <section class="empty-state">
                    <div class="empty-icon">
                        <i class="bi bi-clipboard-x" aria-hidden="true"></i>
                    </div>

                    <h2>No deleted reports found</h2>
                    <p>There are no deleted reports matching this search.</p>
                </section>
            @endforelse
        </div>
    </main>
</body>
</html>
