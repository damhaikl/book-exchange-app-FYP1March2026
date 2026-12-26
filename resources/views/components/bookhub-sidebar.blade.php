@auth
@php
    $sidebarRole = auth()->user()->role;
    $sidebarGroups = [
        'Workspace' => [
            ['Dashboard', 'dashboard', 'dashboard', 'M3 10h7V3H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z'],
        ],
    ];
    if (in_array($sidebarRole, ['admin', 'super_admin'], true)) {
        $sidebarGroups['Moderation'] = [
            ['Manage book listings', 'admin.books.index', 'admin.books.*', 'M4 5h16v15H4z M8 9h8m-8 4h8'],
            ['Reviews', 'admin.reviews.adminreview', 'admin.reviews.*', 'M4 5h16v12H8l-4 4z'],
            ['Pending reports', 'admin.reports.pending', 'admin.reports.pending', 'M5 21V4m0 1c5-4 9 4 15 0v10c-6 4-10-4-15 0'],
            ['Resolved reports', 'admin.reports.resolved', 'admin.reports.resolved', 'M9 12l3 3 8-9 M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0'],
            ['Rejected reports', 'admin.reports.rejected', 'admin.reports.rejected', 'M8 8l8 8m0-8l-8 8 M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0'],
            ['Deleted reports', 'admin.reports.deleted', 'admin.reports.deleted', 'M4 7h16m-12 0V4h8v3m-10 0 1 14h10l1-14'],
        ];
        if ($sidebarRole === 'super_admin') {
            $sidebarGroups['Administration'] = [
                ['Admin list', 'admin.list', 'admin.list|admin.edit', 'M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m12-18a4 4 0 0 1 0 8 M14 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0'],
                ['Create admin', 'admin.create', 'admin.create', 'M15 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M14 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0 M19 8v6m-3-3h6'],
            ];
        }
    } else {
        $sidebarGroups['Books'] = [
            ['Browse books', 'homepage', 'homepage', 'M4 5h7a3 3 0 0 1 3 3v12a4 4 0 0 0-4-2H4z M14 8a3 3 0 0 1 3-3h4v13h-4a4 4 0 0 0-3 2'],
            ['Create listing', 'book.create', 'book.create', 'M12 5v14m-7-7h14'],
            ['My listings', 'book.myListings', 'book.myListings', 'M4 5h16v15H4z M8 9h8m-8 4h8'],
            ['Saved books', 'book.saved', 'book.saved', 'M12 21S3 15 3 9a5 5 0 0 1 9-3 5 5 0 0 1 9 3c0 6-9 12-9 12z'],
        ];
        $sidebarGroups['Activity'] = [
            ['Inbox', 'inbox', 'inbox', 'M3 5h18v14H3z M3 6l9 7 9-7'],
            ['Sent requests', 'sent.requests', 'sent.requests', 'M3 11l18-8-8 18-2-8z M11 13 21 3'],
            ['My reviews', 'reviews.my', 'reviews.my', 'M12 3l3 6 7 1-5 5 1 7-6-3-6 3 1-7-5-5 7-1z'],
            ['Received reviews', 'reviews.received', 'reviews.received', 'M4 5h16v12H8l-4 4z'],
            ['My reports', 'report.my', 'report.my', 'M5 21V4m0 1c5-4 9 4 15 0v10c-6 4-10-4-15 0'],
            ['AI assistant', 'ai.chat', 'ai.chat', 'M12 3l2 6 6 3-6 2-2 7-2-7-6-2 6-3z'],
        ];
    }
    $sidebarGroups['Account'] = [
        ['Profile', 'profile.edit', 'profile.edit', 'M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0 M4 21v-2a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v2'],
    ];
@endphp
<script>
try {
    document.documentElement.classList.toggle('bh-collapsed', localStorage.getItem('bookhub-sidebar-collapsed') === 'true');
} catch (_) {}
</script>
<style>
    body:has(.bh-sidebar) { --bh-sidebar-width:244px; padding-left:var(--bh-sidebar-width) !important; }
    html.bh-collapsed body:has(.bh-sidebar) { --bh-sidebar-width:72px; }
    .bh-sidebar, .bh-sidebar * { box-sizing: border-box; }
    .bh-sidebar { position:fixed; inset:0 auto 0 0; width:var(--bh-sidebar-width, 244px); z-index:1050; background:#102f53; color:#e4eefb; display:flex; flex-direction:column; font: 500 14px/1.4 system-ui, sans-serif; box-shadow: 2px 0 12px #102f5320; }
    .bh-sidebar a { text-decoration:none; }
    .bh-brand { display:flex; align-items:center; gap:10px; padding:22px 18px; color:#fff !important; border-bottom:1px solid #ffffff25; font-size:18px; font-weight:750; }
    .bh-brand-mark { display:grid; place-items:center; width:34px; height:34px; border-radius:9px; background:#ffffff20; }
    .bh-collapse { display:grid; place-items:center; flex:none; width:30px; height:30px; margin-left:auto; padding:0; border:1px solid #ffffff35; border-radius:7px; background:transparent; color:white; cursor:pointer; }
    .bh-collapse:hover, .bh-collapse:focus-visible { background:#ffffff20; }
    .bh-collapse svg { width:16px; height:16px; }
    .bh-brand-name { white-space:nowrap; }
    .bh-sidebar svg { width:20px; height:20px; flex:none; fill:none; stroke:currentColor; stroke-width:1.7; stroke-linecap:round; stroke-linejoin:round; }
    .bh-nav-scroll { overflow-y:auto; padding:10px 12px 18px; flex:1; }
    .bh-group { margin:15px 0 5px; padding:0 10px; color:#a9c4e1; font-size:10px; font-weight:750; letter-spacing:.12em; text-transform:uppercase; }
    .bh-link { display:flex; align-items:center; gap:11px; padding:10px 11px; margin:2px 0; color:#e4eefb !important; border-radius:8px; min-height:40px; }
    .bh-link:hover, .bh-link:focus-visible { background:#ffffff18; }
    .bh-link[aria-current=page] { background:#dceafb; color:#102f53 !important; font-weight:700; }
    .bh-logout { margin:0; padding:10px 12px 14px; border-top:1px solid #ffffff25; }
    .bh-logout button { width:100%; border:0; background:transparent; text-align:left; font:inherit; cursor:pointer; }
    .bh-menu-toggle, .bh-close, .bh-backdrop { display:none; }
    @media(min-width: 961px) {
        html.bh-collapsed .bh-brand { flex-direction:column; padding:15px 8px; gap:9px; }
        html.bh-collapsed .bh-brand-name, html.bh-collapsed .bh-link-label { display:none; }
        html.bh-collapsed .bh-collapse { margin:0; }
        html.bh-collapsed .bh-collapse svg { transform:rotate(180deg); }
        html.bh-collapsed .bh-nav-scroll { padding:8px 10px; }
        html.bh-collapsed .bh-group { height:1px; margin:12px 4px 6px; padding:0; overflow:hidden; font-size:0; background:#ffffff30; }
        html.bh-collapsed .bh-link { justify-content:center; padding:10px 0; gap:0; }
        html.bh-collapsed .bh-logout { padding:10px; }
    }
    @media(max-width: 960px) {
        body:has(.bh-sidebar) { padding-left:0 !important; }
        .bh-sidebar { transform:translateX(-100%); visibility:hidden; transition:transform .2s, visibility .2s; width:min(280px, 85vw); }
        .bh-collapse { display:none; }
        .bh-sidebar.bh-open { transform:translateX(0); visibility:visible; }
        .bh-menu-toggle { display:flex; position:fixed; bottom:18px; left:16px; z-index:1048; border:0; border-radius:24px; background:#102f53; color:white; padding:10px 17px; font:600 14px system-ui,sans-serif; box-shadow:0 3px 12px #0003; cursor:pointer; }
        .bh-close { display:block; margin-left:auto; border:0; color:white; background:transparent; font-size:24px; cursor:pointer; }
        .bh-backdrop.bh-open { display:block; position:fixed; inset:0; background:#071a3080; border:0; z-index:1049; }
    }
    @media(prefers-reduced-motion:reduce) { .bh-sidebar { transition:none; } }
</style>
<button type="button" class="bh-menu-toggle" aria-controls="bookhub-sidebar" aria-expanded="false">☰ &nbsp; Menu</button>
<button type="button" class="bh-backdrop" aria-label="Close navigation" tabindex="-1"></button>
<aside id="bookhub-sidebar" class="bh-sidebar" aria-label="BookHub navigation">
    <div class="bh-brand">
        <span class="bh-brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5h7a3 3 0 0 1 3 3v12a4 4 0 0 0-4-2H4z M14 8a3 3 0 0 1 3-3h4v13h-4a4 4 0 0 0-3 2"/></svg></span>
        <span class="bh-brand-name">UniKL BookHub</span>
        <button type="button" class="bh-collapse" aria-controls="bookhub-sidebar" aria-label="Collapse sidebar" title="Collapse sidebar"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h18v14H3z M9 5v14m8-11-4 4 4 4"/></svg></button>
        <button type="button" class="bh-close" aria-label="Close navigation">×</button>
    </div>
    <nav class="bh-nav-scroll">
        @foreach($sidebarGroups as $groupName => $links)
            <div class="bh-group">{{ $groupName }}</div>
            @foreach($links as [$label, $route, $patterns, $icon])
                @php $active = request()->routeIs(...explode('|', $patterns)); @endphp
                <a class="bh-link" href="{{ route($route) }}" aria-label="{{ $label }}" title="{{ $label }}" @if($active) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icon }}"/></svg><span class="bh-link-label">{{ $label }}</span>
                </a>
            @endforeach
        @endforeach
    </nav>
    <form class="bh-logout" method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="bh-link" type="submit" aria-label="Log out" title="Log out"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 4H4v16h6m4-12 4 4-4 4m-6-4h10"/></svg><span class="bh-link-label">Log out</span></button>
    </form>
</aside>
<script>
(() => {
    const sidebar = document.getElementById('bookhub-sidebar');
    const toggle = document.querySelector('.bh-menu-toggle');
    const backdrop = document.querySelector('.bh-backdrop');
    const close = sidebar.querySelector('.bh-close');
    const collapse = sidebar.querySelector('.bh-collapse');
    const updateCollapseLabel = () => {
        const label = document.documentElement.classList.contains('bh-collapsed') ? 'Expand sidebar' : 'Collapse sidebar';
        collapse.setAttribute('aria-label', label);
        collapse.title = label;
    };
    updateCollapseLabel();
    collapse.addEventListener('click', () => {
        const collapsed = document.documentElement.classList.toggle('bh-collapsed');
        try { localStorage.setItem('bookhub-sidebar-collapsed', String(collapsed)); } catch (_) {}
        updateCollapseLabel();
    });
    const setOpen = (open) => {
        sidebar.classList.toggle('bh-open', open);
        backdrop.classList.toggle('bh-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        if (open) close.focus();
        else if (window.matchMedia('(max-width: 960px)').matches) toggle.focus();
    };
    toggle.addEventListener('click', () => setOpen(true));
    close.addEventListener('click', () => setOpen(false));
    backdrop.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && sidebar.classList.contains('bh-open')) setOpen(false); });
    window.matchMedia('(min-width: 961px)').addEventListener('change', e => { if (e.matches) setOpen(false); });
})();
</script>
@endauth
