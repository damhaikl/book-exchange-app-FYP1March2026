<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#102f53">
    <title>Manage Book Listings | UniKL MIIT BookHub</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --navy:#102f53;
            --navy-dark:#0b2542;
            --navy-mid:#245586;
            --sky:#dceafb;
            --ink:#14263d;
            --muted:#63758a;
            --line:#dce5ef;
            --page:#f4f7fb;
        }

        * { box-sizing:border-box; }

        body {
            margin:0;
            min-height:100vh;
            color:var(--ink);
            background:var(--page);
            font-family:'Instrument Sans',Arial,sans-serif;
        }

        .site-header {
            position:relative;
            overflow:hidden;
            color:#fff;
            background:radial-gradient(ellipse at 85% 20%,#2b5d8b 0,transparent 36%),linear-gradient(130deg,#0b2542,#173f6b);
        }

        .site-header::after {
            position:absolute;
            content:"";
            width:380px;
            height:380px;
            right:-145px;
            top:-245px;
            border:1px solid #ffffff18;
            border-radius:50%;
            box-shadow:0 0 0 45px #ffffff08,0 0 0 90px #ffffff05;
        }

        .header-inner {
            position:relative;
            z-index:1;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:20px;
            max-width:1100px;
            margin:auto;
            padding:18px 28px;
        }

        .brand {
            display:flex;
            align-items:center;
            gap:10px;
            color:#fff;
            font-weight:800;
            letter-spacing:-.02em;
            text-decoration:none;
        }

        .brand-mark {
            display:grid;
            place-items:center;
            width:38px;
            height:38px;
            border-radius:12px;
            background:#ffffff1d;
            color:#fff;
        }

        .back-link {
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:9px 13px;
            border:1px solid #ffffff70;
            border-radius:9px;
            color:#fff;
            font-size:.86rem;
            font-weight:700;
            text-decoration:none;
            transition:background .2s,color .2s;
        }

        .back-link:hover {
            color:var(--navy);
            background:#fff;
        }

        .page-intro {
            position:relative;
            z-index:1;
            max-width:1100px;
            margin:auto;
            padding:28px 28px 48px;
        }

        .eyebrow {
            margin:0 0 8px;
            color:#b8d5f5;
            font-size:.75rem;
            font-weight:800;
            letter-spacing:.12em;
            text-transform:uppercase;
        }

        .page-intro h1 {
            margin:0;
            color:#fff;
            font-size:clamp(2rem,4vw,3rem);
            font-weight:800;
            letter-spacing:-.055em;
        }

        .page-intro p {
            max-width:620px;
            margin:9px 0 0;
            color:#d3e1f0;
            line-height:1.65;
        }

        .page-main {
            position:relative;
            z-index:2;
            max-width:1100px;
            margin:-20px auto 0;
            padding:0 28px 56px;
        }

        .search-panel {
            display:flex;
            align-items:flex-end;
            gap:12px;
            margin-bottom:18px;
            padding:16px;
            border:1px solid var(--line);
            border-radius:14px;
            background:#fff;
            box-shadow:0 10px 30px #173f6b08;
        }

        .search-field {
            flex:1;
            min-width:180px;
        }

        .filter-field {
            flex:0 0 155px;
            min-width:0;
        }

        .form-label {
            margin-bottom:6px;
            color:#29435f;
            font-size:.8rem;
            font-weight:700;
        }

        .form-control,
        .form-select {
            min-height:42px;
            border:1px solid #d5dfeb;
            border-radius:9px;
            color:var(--ink);
            font-size:.88rem;
            box-shadow:none;
        }

        .form-control:focus,
        .form-select:focus {
            border-color:#6e9bc9;
            box-shadow:0 0 0 3px #dceafb;
        }

        .btn {
            border-radius:9px;
            font-weight:700;
        }

        .btn-primary {
            color:#fff;
            background:var(--navy);
            border-color:var(--navy);
        }

        .btn-primary:hover {
            color:#fff;
            background:var(--navy-dark);
            border-color:var(--navy-dark);
        }

        .btn-outline-secondary {
            color:#526b86;
            border-color:#c9d5e2;
        }

        .btn-outline-secondary:hover {
            color:var(--navy);
            border-color:#a9bed4;
            background:#eaf1f9;
        }

        .search-actions {
            display:flex;
            align-items:flex-end;
            gap:8px;
            flex:0 0 auto;
        }

        .search-actions .btn {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:5px;
            height:42px;
            padding:7px 14px;
            font-size:.82rem;
            white-space:nowrap;
        }

        .listing-list {
            display:grid;
            gap:14px;
        }

        .listing-card {
            display:grid;
            grid-template-columns:52px minmax(0,1fr) auto;
            align-items:start;
            gap:16px;
            padding:20px;
            border:1px solid var(--line);
            border-radius:16px;
            background:#fff;
            box-shadow:0 10px 30px #173f6b08;
            transition:border-color .2s,box-shadow .2s;
        }

        .listing-card:hover {
            border-color:#b7cbe0;
            box-shadow:0 14px 34px #173f6b11;
        }

        .listing-icon {
            display:grid;
            place-items:center;
            width:52px;
            height:52px;
            border-radius:15px;
            color:var(--navy-mid);
            background:var(--sky);
            font-size:1.2rem;
        }

        .listing-content {
            min-width:0;
        }

        .listing-kicker {
            margin:0 0 4px;
            color:var(--navy-mid);
            font-size:.68rem;
            font-weight:800;
            letter-spacing:.1em;
            text-transform:uppercase;
        }

        .listing-title {
            margin:0;
            color:var(--navy);
            font-size:1.05rem;
            font-weight:800;
            line-height:1.4;
            overflow-wrap:anywhere;
        }

        .listing-meta {
            display:flex;
            flex-wrap:wrap;
            gap:8px 15px;
            margin:8px 0 13px;
            color:var(--muted);
            font-size:.81rem;
        }

        .listing-meta span {
            display:inline-flex;
            align-items:center;
            gap:6px;
        }

        .listing-meta i {
            color:var(--navy-mid);
        }

        .listing-details {
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:12px;
        }

        .detail-label {
            margin:0 0 4px;
            color:#29435f;
            font-size:.78rem;
            font-weight:800;
        }

        .detail-value {
            margin:0;
            color:#425a73;
            font-size:.87rem;
            overflow-wrap:anywhere;
        }

        .listing-status {
            display:inline-flex;
            align-items:center;
            padding:5px 9px;
            border-radius:20px;
            font-size:.72rem;
            font-weight:800;
            text-transform:capitalize;
        }

        .listing-status.active {
            color:#176b43;
            background:#e5f5ec;
        }

        .listing-status.removed {
            color:#9b3038;
            background:#fdebed;
        }

        .listing-actions {
            display:flex;
            flex-direction:column;
            gap:8px;
        }

        .view-button {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:7px;
            padding:8px 11px;
            border:1px solid #c9d5e2;
            border-radius:9px;
            color:var(--navy);
            background:#fff;
            font-size:.8rem;
            font-weight:700;
            text-decoration:none;
            cursor:pointer;
            white-space:nowrap;
        }

        .view-button:hover {
            background:#eaf1f9;
            border-color:#a9bed4;
            color:var(--navy-dark);
        }

        .remove-button,
        .restore-button {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:7px;
            padding:8px 11px;
            border:1px solid;
            border-radius:9px;
            background:#fff;
            font-size:.8rem;
            font-weight:700;
            cursor:pointer;
            white-space:nowrap;
        }

        .remove-button {
            color:#8b3038;
            border-color:#e8c3c7;
        }

        .remove-button:hover {
            background:#fff0f1;
        }

        .restore-button {
            color:#176b43;
            border-color:#b9dfc9;
        }

        .restore-button:hover {
            background:#eaf8f0;
        }

        .empty-state {
            padding:58px 24px;
            border:1px dashed #b9cadd;
            border-radius:18px;
            background:#fff;
            text-align:center;
        }

        .empty-icon {
            display:grid;
            place-items:center;
            width:60px;
            height:60px;
            margin:0 auto 17px;
            border-radius:18px;
            color:var(--navy-mid);
            background:var(--sky);
            font-size:1.55rem;
        }

        .empty-state h2 {
            margin:0 0 8px;
            color:var(--navy);
            font-size:1.2rem;
            font-weight:800;
        }

        .empty-state p {
            max-width:440px;
            margin:0 auto;
            color:var(--muted);
            line-height:1.6;
        }

        .alert {
            border-radius:12px;
            font-size:.9rem;
        }

        .pagination {
            margin-top:22px;
        }

        .page-link {
            color:var(--navy);
        }

        .active > .page-link {
            background:var(--navy);
            border-color:var(--navy);
        }

        @media(max-width:760px) {
            .search-panel {
                align-items:stretch;
                flex-direction:column;
            }

            .filter-field {
                flex:initial;
            }

            .search-actions {
                width:100%;
            }

            .search-actions .btn {
                flex:1;
            }

            .listing-card {
                grid-template-columns:44px minmax(0,1fr);
                gap:12px;
                padding:16px;
            }

            .listing-icon {
                width:44px;
                height:44px;
            }

            .listing-actions {
                grid-column:2;
                flex-direction:row;
                flex-wrap:wrap;
            }
        }

        @media(max-width:600px) {
            .header-inner { padding:14px 18px; }
            .page-intro { padding:25px 20px 42px; }
            .page-main { padding:0 14px 36px; }
            .listing-details { grid-template-columns:1fr; }
            .back-link span { display:none; }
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
        <p class="eyebrow">Content management</p>
        <h1>Manage Book Listings</h1>
        <p>View and manage book listings submitted by UniKL MIIT BookHub students.</p>
    </div>
</header>

<main class="page-main">

    @if(session('success'))
        <div class="alert alert-success mb-3">
            <i class="bi bi-check-circle me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mb-3">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.books.index') }}" method="GET" class="search-panel">

        <div class="search-field">
            <label for="search" class="form-label">Search Book Listings</label>
            <input
                type="text"
                name="search"
                id="search"
                class="form-control"
                placeholder="Search book title or student name..."
                value="{{ request('search') }}">
        </div>

        <div class="filter-field">
            <label for="listing_type" class="form-label">Listing Type</label>
            <select name="listing_type" id="listing_type" class="form-select">
                <option value="">All Types</option>
                <option value="sell" {{ request('listing_type') === 'sell' ? 'selected' : '' }}>
                    Sell
                </option>
                <option value="exchange" {{ request('listing_type') === 'exchange' ? 'selected' : '' }}>
                    Exchange
                </option>
            </select>
        </div>

        <div class="filter-field">
            <label for="listing_status" class="form-label">Listing Status</label>
            <select name="listing_status" id="listing_status" class="form-select">
                <option value="">All Statuses</option>
                <option value="active" {{ request('listing_status') === 'active' ? 'selected' : '' }}>
                    Active
                </option>
                <option value="removed" {{ request('listing_status') === 'removed' ? 'selected' : '' }}>
                    Removed
                </option>
            </select>
        </div>

        <div class="search-actions">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i>
                Search
            </button>

            <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-counterclockwise"></i>
                Reset
            </a>
        </div>

    </form>

    @forelse($books as $book)

        <div class="listing-list mb-3">
            <article class="listing-card">

                <div class="listing-icon" aria-hidden="true">
                    <i class="bi bi-book"></i>
                </div>

                <div class="listing-content">

                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">

                        <p class="listing-kicker mb-0">
                            {{ ucfirst($book->listing_type ?? 'Book') }} Listing
                        </p>

                        <span class="listing-status {{ $book->trashed() ? 'removed' : 'active' }}">
                            {{ $book->trashed() ? 'Removed' : 'Active' }}
                        </span>

                    </div>

                    <h2 class="listing-title">
                        {{ $book->title }}
                    </h2>

                    <div class="listing-meta">

                        <span>
                            <i class="bi bi-person-circle"></i>
                            Student: {{ $book->user?->name ?? 'N/A' }}
                        </span>

                        @if($book->created_at)
                            <span>
                                <i class="bi bi-clock"></i>
                                Listed: {{ $book->created_at->format('d M Y, h:i A') }}
                            </span>
                        @endif

                    </div>

                    <div class="listing-details">

                        <div>
                            <p class="detail-label">Subject Category</p>
                            <p class="detail-value">
                                {{ $book->subject_category ?? 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <p class="detail-label">Condition</p>
                            <p class="detail-value">
                                {{ $book->condition ?? 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <p class="detail-label">Listing Type</p>
                            <p class="detail-value">
                                {{ ucfirst($book->listing_type ?? 'N/A') }}
                            </p>
                        </div>

                        @if(($book->listing_type ?? '') === 'sell')
                            <div>
                                <p class="detail-label">Price</p>
                                <p class="detail-value">
                                    RM {{ number_format((float) $book->price, 2) }}
                                </p>
                            </div>
                        @endif

                        <div>
                            <p class="detail-label">Book Status</p>
                            <p class="detail-value">
                                {{ ucfirst(str_replace('_', ' ', $book->status ?? 'N/A')) }}
                            </p>
                        </div>

                    </div>

                </div>

                <div class="listing-actions">

                    <a href="{{ url('/book/' . $book->id) }}" class="view-button">
                        <i class="bi bi-eye"></i>
                        <span>View Book</span>
                    </a>

                    @if(!$book->trashed())

                        <form action="{{ route('admin.books.remove', $book->id) }}"
                              method="POST"
                              onsubmit="return confirm('Remove this book listing? It will no longer be visible to students.')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="remove-button">
                                <i class="bi bi-eye-slash"></i>
                                <span>Remove Listing</span>
                            </button>

                        </form>

                    @else

                        <form action="{{ route('admin.books.restore', $book->id) }}"
                              method="POST"
                              onsubmit="return confirm('Restore this book listing and make it visible to students again?')">

                            @csrf

                            <button type="submit" class="restore-button">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                <span>Restore Listing</span>
                            </button>

                        </form>

                    @endif

                </div>

            </article>
        </div>

    @empty

        <section class="empty-state">
            <div class="empty-icon">
                <i class="bi bi-book"></i>
            </div>

            <h2>No book listings found</h2>

            <p>
                Student book listings matching your search or selected filters will appear here.
            </p>
        </section>

    @endforelse

    <div class="d-flex justify-content-center">
        {{ $books->links('pagination::bootstrap-5') }}
    </div>

</main>

</body>
</html>
