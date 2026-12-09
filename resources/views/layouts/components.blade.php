<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/png" href="{{ asset('img/logos/solgen/SOLGEN logo.png') }}" media="(prefers-color-scheme: dark)">
    <link rel="icon" type="image/png" href="{{ asset('img/logos/solgen/slges-logo-dark.png') }}" media="(prefers-color-scheme: light)">

    <title>@yield('title') - SLGE</title>

    <script src="https://kit.fontawesome.com/1bb5ad3a1b.js" crossorigin="anonymous" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=K2D:wght@400;600;700;800&display=swap" rel="stylesheet">

    @php
        $backgroundNumber = (int) now()->format('z') % 11 + 1;
        $backgroundPath = 'img/backgrounds/Background-img' . $backgroundNumber . '.jpg';
        $backgroundWebp = 'img/backgrounds/optimized/Background-img' . $backgroundNumber . '.webp';
    @endphp
    <style>
        @font-face {
            font-family: 'LINESeedSansTH_W_Rg';
            src: url('{{ asset("fonts/LINESeedSansTH_W_Rg.woff2") }}') format('woff2');
            font-display: swap;
        }

        :root {
            --brand: #006664;
            --brand-d: #004d4b;
            --brand-dd: #003836;
            --site-ink: #183331;
            --site-muted: #506966;
            --site-line: #dbe7e2;
            --site-tint: #dff3ee;
            --site-mobile-bar: calc(4.5rem + env(safe-area-inset-bottom, 0px));
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'LINESeedSansTH_W_Rg', 'K2D', sans-serif;
            isolation: isolate;
            background-color: #f8f7f4;
            margin: 0;
            padding: 0;
            color: #1e293b;
            -webkit-font-smoothing: antialiased;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background-image: url("{{ asset($backgroundPath) }}");
            @if (is_file(public_path($backgroundWebp)))
                background-image: image-set(
                    url("{{ asset($backgroundWebp) }}") type("image/webp"),
                    url("{{ asset($backgroundPath) }}") type("image/jpeg")
                );
            @endif
            background-size: cover;
            background-position: center;
            opacity: .07;
        }

        /* ── Toast ── */
        @keyframes slideInRight {
            from {
                transform: translateX(110%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .toast-enter {
            animation: slideInRight .4s cubic-bezier(.16, 1, .3, 1) forwards;
        }

        .site-frame { width: min(calc(100% - 3rem), 76rem); margin-inline: auto; }
        .site-header {
            position: sticky;
            top: 0;
            z-index: 40;
            border-bottom: 1px solid var(--site-line);
            background: #fff;
        }

        .site-header-row {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            min-height: 4.5rem;
        }

        .header-scrolled { box-shadow: 0 4px 16px #18333113; }
        .site-wordmark { display: grid; justify-items: start; color: var(--brand-d); text-decoration: none; }
        .site-wordmark-desktop { font-size: 1.25rem; line-height: 1.75rem; font-weight: 700; }
        .site-wordmark-mobile { display: none; }
        .site-university { color: var(--site-muted); font-size: .75rem; line-height: 1rem; }
        .site-primary-nav { display: flex; align-items: center; gap: .25rem; }
        .site-admin-bar { scrollbar-width: thin; }
        .site-banner { display: flex; justify-content: center; overflow: hidden; border-bottom: 1px solid var(--site-line); background: #e9edee; }
        .site-banner img { display: block; width: 100%; height: 40px; object-fit: cover; object-position: center; }

        @media (min-width: 640px) {
            .site-banner img { height: 80px; }
        }

        @media (min-width: 768px) {
            .site-banner img { object-fit: contain; }
        }

        .site-nav-button, .site-contact-row, .site-contact-action, .site-account-link, .site-logout-link {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            min-height: 2.75rem;
            padding: .5rem .75rem;
            border-radius: .5rem;
            color: var(--site-ink);
            font-size: .875rem;
            line-height: 1.25rem;
            font-weight: 600;
            text-align: start;
        }

        .site-nav-button:hover, .site-contact-row:hover, .site-contact-action:hover,
        .site-nav-button[aria-current="page"], .site-nav-button[aria-expanded="true"],
        .site-contact-row[aria-expanded="true"] {
            background: var(--site-tint);
            color: var(--brand-d);
        }

        .site-header :focus-visible, .site-more-sheet :focus-visible,
        #mobile-nav :focus-visible, #site-footer a:focus-visible {
            outline: 2px solid #0b817b;
            outline-offset: 1px;
        }

        .site-nav-button:active, .site-contact-row:active, .site-contact-action:active { transform: scale(.98); }
        .site-skip-link { position: fixed; left: 1rem; top: 1rem; z-index: 10001; padding: .5rem .75rem; border-radius: .5rem; background: #fff; color: var(--brand-d); }
        .site-skip-link:not(:focus) { clip-path: inset(50%); }
        #app { scroll-margin-top: 8rem; }

        .site-header [hidden], .site-more-sheet [hidden] { display: none !important; }
        .site-nav-panel {
            position: absolute;
            inset: calc(100% + .5rem) 0 auto auto;
            z-index: 1;
            max-height: min(66vh, 38rem);
            padding: 1rem;
            overflow: auto;
            overscroll-behavior: contain;
            border: 1px solid var(--site-line);
            border-radius: .75rem;
            background: #fff;
            box-shadow: 0 12px 32px #17383424;
            animation: site-menu-in .25s cubic-bezier(.22, 1, .36, 1) both;
        }

        @keyframes site-menu-in {
            from { opacity: 0; transform: translateY(.25rem); }
            to { opacity: 1; transform: translateY(0); }
        }

        .site-services-menu { width: min(35rem, 100%); }
        .site-contacts-menu { width: min(37rem, 100%); }
        .site-account-menu { width: min(19rem, 100%); }
        .site-panel-title { margin: 0 0 .75rem; color: var(--site-ink); font-size: 1.125rem; line-height: 1.75rem; font-weight: 600; }
        .site-account-profile { display: flex; align-items: center; gap: .75rem; margin-bottom: .75rem; padding: .75rem; border-radius: .75rem; background: var(--site-tint); }
        .site-account-avatar { display: grid; flex: 0 0 2.5rem; height: 2.5rem; place-items: center; border-radius: 50%; background: var(--brand); color: #fff; }
        .site-account-name { color: var(--site-ink); font-weight: 600; overflow-wrap: anywhere; }
        .site-account-role { color: var(--site-muted); font-size: .75rem; line-height: 1rem; }
        .site-account-links { display: grid; gap: .25rem; }
        .site-account-link i { width: 1rem; text-align: center; color: var(--brand); }
        .site-account-link:hover, .site-account-link[aria-current="page"] { background: var(--site-tint); color: var(--brand-d); }
        .site-account-logout { margin-top: .75rem; padding-top: .5rem; border-top: 1px solid var(--site-line); }
        .site-logout-link { width: 100%; color: #9c3039; }
        .site-logout-link:hover { background: #fdf0f1; }
        .site-contact-directory { display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr); gap: 1rem; }
        .site-contact-list { padding: 0; margin: 0; list-style: none; }
        .site-contact-list li + li { margin-top: .125rem; }
        .site-contact-row { width: 100%; font-weight: 500; }
        .site-contact-row i { flex: 0 0 1rem; color: var(--brand); text-align: center; }
        .site-contact-details { padding-inline-start: 1rem; border-inline-start: 1px solid var(--site-line); }
        .site-contact-card { padding: .75rem .25rem; color: var(--site-muted); font-size: .875rem; line-height: 1.25rem; text-align: center; }
        .site-contact-avatar { display: grid; place-items: center; width: 4rem; height: 4rem; margin: 0 auto .75rem; border-radius: 50%; background: var(--site-tint); color: var(--brand-d); }
        .site-contact-card h3 { color: var(--site-ink); font-size: 1rem; line-height: 1.5rem; font-weight: 600; }
        .site-contact-email { overflow-wrap: anywhere; user-select: text; }
        .site-contact-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: .5rem; margin-block: .75rem; }
        .site-contact-action { border: 1px solid var(--brand); color: var(--brand-d); }

        .site-footer { margin-top: auto; background: var(--brand-dd); color: #daeeea; }
        .site-footer-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 2rem; padding-block: 1.5rem; font-size: .875rem; line-height: 1.25rem; }
        .site-footer-grid > div + div { padding-inline-start: 1.5rem; border-inline-start: 1px solid #ffffff40; }
        .site-footer img { display: block; height: 1.5rem; width: auto; margin-bottom: .5rem; }
        .site-footer h2, .site-footer-name { margin-bottom: .25rem; color: #fff; font-weight: 600; }
        .site-footer address { font-style: normal; }
        .site-footer a { margin-inline-start: .5rem; color: #fff; text-decoration: underline; text-underline-offset: .125rem; }

        .site-more-sheet:not([open]) { display: none; }
        .site-more-sheet[open] {
            position: fixed;
            inset: auto 0 var(--site-mobile-bar);
            z-index: 60;
            width: min(100%, 35rem);
            max-width: 100%;
            max-height: min(40rem, calc(100dvh - var(--site-mobile-bar) - 1rem));
            margin: 0 auto;
            padding: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
            border: 1px solid var(--site-line);
            border-radius: 1rem 1rem 0 0;
            background: #fff;
            color: var(--site-ink);
            animation: site-menu-in .25s cubic-bezier(.22, 1, .36, 1) both;
        }

        .site-more-sheet::backdrop { background: #162e2e70; }
        .site-more-content { padding: 0 1rem 1rem; }
        .site-more-heading { position: sticky; top: 0; z-index: 1; display: flex; align-items: center; justify-content: space-between; padding-block: .5rem; background: #fff; }
        .site-more-heading .site-panel-title { margin: 0; }
        .site-more-contacts { margin-bottom: 1rem; }
        .site-more-contacts summary { display: flex; align-items: center; gap: .5rem; min-height: 2.75rem; padding: .5rem .75rem; border-radius: .5rem; background: var(--site-tint); color: var(--brand-d); font-size: .875rem; font-weight: 600; list-style: none; cursor: pointer; }
        .site-more-contacts summary::-webkit-details-marker { display: none; }
        .site-chevron { margin-inline-start: auto; }
        .site-more-contacts[open] .site-chevron { transform: rotate(180deg); }
        .site-section-title { margin: 0 0 .5rem; color: var(--site-muted); font-size: .875rem; font-weight: 600; }

        /* ── Mobile bottom nav (mobile only) ── */
        #mobile-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 50;
            height: var(--site-mobile-bar);
            background: #fff;
            border-top: 1px solid var(--site-line);
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            align-items: center;
            padding: .5rem .5rem calc(.5rem + env(safe-area-inset-bottom, 0px));
            box-shadow: 0 -4px 20px rgba(0, 0, 0, .06);
        }

        .mob-nav-item, .mob-nav-drag-indicator {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .2rem;
            text-decoration: none;
            justify-content: center;
            min-height: 3rem;
            color: var(--site-muted);
            font-size: .75rem;
            line-height: 1rem;
            font-weight: 600;
            padding: .25rem;
            border-radius: .5rem;
        }

        .mob-nav-item {
            touch-action: pinch-zoom;
            user-select: none;
            -webkit-user-drag: none;
            -webkit-touch-callout: none;
        }

        .mob-nav-item.active,
        .mob-nav-item[aria-expanded="true"],
        .mob-nav-item:hover {
            color: var(--brand-d);
            background: var(--site-tint);
        }

        #mobile-nav.is-dragging .mob-nav-item {
            color: var(--site-muted);
            background: transparent;
        }

        #mobile-nav.is-dragging .mob-nav-item.is-drag-target {
            color: var(--brand-d);
            background: var(--site-tint);
            box-shadow: inset 0 0 0 1px var(--brand);
        }

        .mob-nav-item i, .mob-nav-drag-indicator i {
            font-size: 1rem;
        }

        .mob-nav-drag-indicator {
            position: fixed;
            z-index: 1;
            left: clamp(2.5rem, var(--drag-x), calc(100vw - 2.5rem));
            top: max(3.75rem, var(--drag-y));
            width: 4.5rem;
            transform: translate(-50%, calc(-100% - .5rem));
            color: var(--brand-d);
            background: var(--site-tint);
            border: 1px solid var(--brand);
            box-shadow: 0 6px 16px rgba(0, 0, 0, .15);
            pointer-events: none;
        }

        /* Keep the footer above the fixed mobile nav. */
        @media (max-width: 767px) {
            .site-frame { width: calc(100% - 2rem); }
            .site-header-row { min-height: 3.5rem; }
            .site-desktop, .site-wordmark-desktop { display: none; }
            .site-wordmark-mobile { display: block; padding: .25rem .5rem; border-radius: .5rem; background: #fff; }
            .site-wordmark-mobile img { display: block; width: auto; height: 1.25rem; }
            .site-contact-directory { grid-template-columns: minmax(0, 1fr); gap: .5rem; padding-top: .5rem; }
            .site-contact-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .25rem; }
            .site-contact-list li { margin-top: 0 !important; }
            .site-contact-details { padding-inline-start: 0; border-inline-start: 0; border-top: 1px solid var(--site-line); }
            .site-footer-grid { grid-template-columns: minmax(0, 1fr); gap: .75rem; }
            .site-footer-grid > div + div { padding: 0; border: 0; }
            #site-footer {
                padding-bottom: var(--site-mobile-bar);
            }
        }

        /* Hide bottom nav on desktop */
        @media (min-width: 768px) {
            #mobile-nav {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .site-nav-panel, .site-more-sheet[open] { animation: none; }
            .site-nav-button:active, .site-contact-row:active, .site-contact-action:active { transform: none; }
        }
    </style>
</head>

<body class="flex flex-col min-h-screen">
    @php
    $websiteDeveloper = [
        'role' => 'Website Developer',
        'name' => 'Demo Developer',
        'email' => 'developer@example.com',
        'ext' => '103',
        'icon' => 'fa-code',
    ];
    @endphp

    <a href="#app" class="site-skip-link">Skip to content</a>

    <!-- ══════════════════════════════════
         ADMIN BAR  (admin only)
    ══════════════════════════════════ -->
    @auth
    @if(Auth::user()->is_admin)
    <div class="site-admin-bar bg-gray-900 text-gray-300 py-2 text-xs font-semibold border-b border-gray-800 overflow-x-auto">
        <div class="container mx-auto px-4 flex items-center gap-x-5 whitespace-nowrap">
            <span class="text-teal-400 font-bold mr-1"><i class="fas fa-shield-alt"></i> Admin</span>
            <a href="/admin/register" class="hover:text-teal-400 transition-colors"><i class="fas fa-user-shield mr-1"></i>Users</a>
            <a href="/admin/dashboard" class="hover:text-teal-400 transition-colors"><i class="fas fa-chart-line mr-1"></i>Dashboard</a>
            <a href="/admin/certificate" class="hover:text-teal-400 transition-colors"><i class="fas fa-award mr-1"></i>Certificate</a>
            <a href="/admin/activities" class="hover:text-teal-400 transition-colors"><i class="fas fa-clipboard-list mr-1"></i>Activities</a>
            <a href="/admin/checkin" class="hover:text-teal-400 transition-colors"><i class="fas fa-map-marker-alt mr-1"></i>Check-in</a>
            <a href="/admin/ot-user" class="hover:text-teal-400 transition-colors"><i class="fas fa-user-plus mr-1"></i>OT Users</a>
            <a href="/admin/ot-activities" class="hover:text-teal-400 transition-colors"><i class="fas fa-briefcase mr-1"></i>OT Activities</a>
            <a href="/admin/ot-checkin" class="hover:text-teal-400 transition-colors"><i class="fas fa-user-clock mr-1"></i>OT Check-in</a>
            <a href="/admin/form" class="hover:text-teal-400 transition-colors"><i class="fas fa-file-alt mr-1"></i>Form</a>
            <a href="/admin/evaluate" class="hover:text-teal-400 transition-colors"><i class="fas fa-star mr-1"></i>Evaluate</a>
            <a href="/admin/room" class="hover:text-teal-400 transition-colors"><i class="fas fa-door-open mr-1"></i>Room</a>
            <a href="/admin/booking" class="hover:text-teal-400 transition-colors"><i class="far fa-calendar-check mr-1"></i>Booking</a>
            {{-- AERIS admin shortcuts --}}
            <span class="text-gray-600 select-none">│</span>
            <span class="text-purple-400 font-bold"><i class="fas fa-star-of-life mr-1"></i>AERIS</span>
            <a href="{{ route('aeris.events.index') }}" class="hover:text-purple-400 transition-colors"><i class="far fa-calendar-alt mr-1"></i>Events</a>
            <a href="{{ route('aeris.library.index') }}" class="hover:text-purple-400 transition-colors"><i class="fas fa-book mr-1"></i>Library</a>
            <a href="{{ route('aeris.supplies.index') }}" class="hover:text-purple-400 transition-colors"><i class="fas fa-boxes mr-1"></i>Supplies</a>
            <a href="{{ route('aeris.emeetings.index') }}" class="hover:text-purple-400 transition-colors"><i class="fas fa-handshake mr-1"></i>E-Meeting</a>
            <a href="{{ route('aeris.eoffice.index') }}" class="hover:text-purple-400 transition-colors"><i class="fas fa-file-signature mr-1"></i>E-Office</a>
            <a href="{{ route('aeris.receipts.index') }}" class="hover:text-purple-400 transition-colors"><i class="fas fa-file-invoice-dollar mr-1"></i>Receipts</a>
            <a href="{{ route('aeris.exams.index') }}" class="hover:text-purple-400 transition-colors"><i class="fas fa-file-alt mr-1"></i>Exams</a>
            <a href="{{ route('aeris.shorturls.index') }}" class="hover:text-purple-400 transition-colors"><i class="fas fa-link mr-1"></i>ShortURLs</a>
        </div>
    </div>
    @endif
    @endauth

    <div class="site-banner">
        <img src="{{ asset('img/banners/Header WebSite-01.jpg') }}" alt="Walailak University Rankings"
            fetchpriority="high" decoding="async">
    </div>

    <!-- ══════════════════════════════════
         HEADER
    ══════════════════════════════════ -->
    <header id="site-header" class="site-header">
        <div class="site-frame site-header-row">
            <a href="/" class="site-wordmark">
                <span class="site-wordmark-desktop">SOLGEN e-Service</span>
                <span class="site-wordmark-mobile">
                    <img src="{{ asset('img/logos/solgen/SOLGEN-02.png') }}" alt="SOLGEN e-Service" loading="lazy" decoding="async">
                </span>
                <span class="site-university">Walailak University</span>
            </a>

            <nav aria-label="Main navigation" class="site-primary-nav">
                <a href="/" class="site-nav-button site-desktop" @if (Request::is('/')) aria-current="page" @endif>
                    <i class="fas fa-home" aria-hidden="true"></i> Home
                </a>
                <button id="user-menu-btn" type="button" class="site-nav-button site-desktop" data-nav-panel
                    aria-controls="user-menu" aria-expanded="false">
                    <i class="fas fa-layer-group" aria-hidden="true"></i> Services
                </button>
                <button id="contacts-btn" type="button" class="site-nav-button site-desktop" data-nav-panel
                    aria-controls="contacts-menu" aria-expanded="false">
                    <i class="far fa-address-book" aria-hidden="true"></i> Contacts
                </button>
                <button id="account-btn" type="button" class="site-nav-button" data-nav-panel
                    aria-controls="account-menu" aria-expanded="false">
                    <i class="far fa-user" aria-hidden="true"></i> Account
                </button>

                <div id="user-menu" class="site-nav-panel site-services-menu" hidden>
                    @php $isExecMenu = Auth::guard('executive')->check(); @endphp

                    {{-- ── WUSAC section ── --}}
                    <div class="px-4 py-1.5">
                        <p class="text-[.6rem] font-extrabold text-slate-400 uppercase tracking-widest mb-1">WUSAC</p>
                    </div>

                    @if($isExecMenu)
                    {{-- 2-column grid for exec --}}
                    <div class="grid grid-cols-2 gap-0 px-2 pb-1" style="min-width:360px">
                        <a href="/" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors"><i class="fas fa-home w-4 text-center text-slate-400 text-xs"></i> Home</a>
                        <a href="/checkin" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors"><i class="fas fa-map-marker-alt w-4 text-center text-slate-400 text-xs"></i> Check-in</a>
                        <a href="/certificate" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors"><i class="fas fa-award w-4 text-center text-slate-400 text-xs"></i> Certificate</a>
                        <a href="/booking" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors"><i class="far fa-calendar-check w-4 text-center text-slate-400 text-xs"></i> Booking</a>
                        <a href="https://abroad.wu.ac.th/extra-curricular/" target="_blank"
                            class="col-span-2 flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors">
                            <i class="fas fa-clipboard-list w-4 text-center text-slate-400 text-xs"></i> Activity Schedule
                        </a>
                    </div>
                    @else
                    {{-- 1-column for student --}}
                    <div class="px-2 pb-1" style="min-width:220px">
                        <a href="/" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors"><i class="fas fa-home w-4 text-center text-slate-400"></i> Home</a>
                        <a href="/checkin" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors"><i class="fas fa-map-marker-alt w-4 text-center text-slate-400"></i> Check-in</a>
                        @if (Auth::check() && Auth::user()->otuser)
                        <a href="/ot-checkin" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors"><i class="fas fa-clock w-4 text-center text-slate-400"></i> OT Check-in</a>
                        @endif
                        <a href="/certificate" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors"><i class="fas fa-award w-4 text-center text-slate-400"></i> Certificate</a>
                        <a href="/booking" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors"><i class="far fa-calendar-check w-4 text-center text-slate-400"></i> Booking</a>
                        <a href="https://abroad.wu.ac.th/extra-curricular/" target="_blank"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors">
                            <i class="fas fa-clipboard-list w-4 text-center text-slate-400"></i> Activity Schedule
                        </a>
                    </div>
                    @endif

                    {{-- ── AERIS Services (all users) ── --}}
                    <div class="border-t border-slate-100 mx-3 my-1"></div>
                    <div class="px-4 py-1.5">
                        <p class="text-[.6rem] font-extrabold text-slate-400 uppercase tracking-widest mb-1">AERIS Services</p>
                    </div>
                    <div class="grid grid-cols-2 gap-1 px-2 pb-1 min-w-[250px] lg:min-w-[300px]">
                        <a href="{{ route('aeris.appointments.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors whitespace-nowrap overflow-hidden">
                            <i class="fas fa-comments w-4 text-center text-slate-400 text-xs shrink-0"></i> <span class="truncate">Appointments</span>
                        </a>
                        <a href="{{ route('aeris.complaints.index') }}"   class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors whitespace-nowrap overflow-hidden">
                            <i class="fas fa-exclamation-triangle w-4 text-center text-slate-400 text-xs shrink-0"></i> <span class="truncate">Complaints</span>
                        </a>
                        <a href="{{ route('aeris.events.index') }}"       class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors whitespace-nowrap overflow-hidden">
                            <i class="far fa-calendar-alt w-4 text-center text-slate-400 text-xs shrink-0"></i> <span class="truncate">Events</span>
                        </a>
                        <a href="{{ route('aeris.library.index') }}"      class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors whitespace-nowrap overflow-hidden">
                            <i class="fas fa-book-reader w-4 text-center text-slate-400 text-xs shrink-0"></i> <span class="truncate">Library</span>
                        </a>
                        <a href="{{ route('aeris.supplies.index') }}"     class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors whitespace-nowrap overflow-hidden">
                            <i class="fas fa-boxes w-4 text-center text-slate-400 text-xs shrink-0"></i> <span class="truncate">Supplies</span>
                        </a>
                        <a href="{{ route('aeris.exams.index') }}"        class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors whitespace-nowrap overflow-hidden">
                            <i class="fas fa-file-alt w-4 text-center text-slate-400 text-xs shrink-0"></i> <span class="truncate">Exams</span>
                        </a>
                    </div>

                    {{-- ── Staff-only modules ── --}}
                    @if($isExecMenu)
                    <div class="border-t border-slate-100 mx-3 my-1"></div>
                    <div class="px-4 py-1.5">
                        <p class="text-[.6rem] font-extrabold text-slate-400 uppercase tracking-widest mb-1">Staff Only</p>
                    </div>
                    <div class="grid grid-cols-2 gap-1 px-2 pb-1">
                        <a href="{{ route('aeris.emeetings.index') }}"  class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors whitespace-nowrap overflow-hidden">
                            <i class="fas fa-handshake w-4 text-center text-slate-400 text-xs shrink-0"></i> <span class="truncate">E-Meeting</span>
                        </a>
                        <a href="{{ route('aeris.eoffice.index') }}"    class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors whitespace-nowrap overflow-hidden">
                            <i class="fas fa-file-signature w-4 text-center text-slate-400 text-xs shrink-0"></i> <span class="truncate">E-Office</span>
                        </a>
                        <a href="{{ route('aeris.receipts.index') }}"   class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors whitespace-nowrap overflow-hidden">
                            <i class="fas fa-file-invoice-dollar w-4 text-center text-slate-400 text-xs shrink-0"></i> <span class="truncate">Financial</span>
                        </a>
                        <a href="{{ route('aeris.workloads.index') }}"  class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors whitespace-nowrap overflow-hidden">
                            <i class="fas fa-tasks w-4 text-center text-slate-400 text-xs shrink-0"></i> <span class="truncate">Workloads</span>
                        </a>
                        <a href="{{ route('aeris.shorturls.index') }}"  class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors whitespace-nowrap overflow-hidden">
                            <i class="fas fa-link w-4 text-center text-slate-400 text-xs shrink-0"></i> <span class="truncate">Short URLs</span>
                        </a>
                        <a href="{{ route('aeris.signatures.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-slate-700 font-medium hover:bg-teal-50 hover:text-[#006664] transition-colors whitespace-nowrap overflow-hidden">
                            <i class="fas fa-signature w-4 text-center text-slate-400 text-xs shrink-0"></i> <span class="truncate">Signature</span>
                        </a>
                    </div>
                    @endif
                </div>

                <div id="contacts-menu" class="site-nav-panel site-contacts-menu" hidden>
                    <h2 class="site-panel-title">Contacts</h2>

                    @php
                    $contacts = [
                        ['role' => 'Administrative Officer', 'name' => 'Demo Administrator', 'email' => 'office@example.com', 'ext' => '101', 'icon' => 'fa-id-badge'],
                        ['role' => 'Academic Officer', 'name' => 'Demo Academic Officer', 'email' => 'academic@example.com', 'ext' => '102', 'icon' => 'fa-user-graduate'],
                        $websiteDeveloper,
                    ];
                    @endphp

                    <div id="contacts-directory" class="site-contact-directory">
                        <ul class="site-contact-list">
                            @foreach ($contacts as $c)
                                <li>
                                    <button type="button" class="site-contact-row" data-contact-row
                                        aria-controls="contact-card-{{ $loop->index }}"
                                        aria-expanded="{{ $loop->first ? 'true' : 'false' }}">
                                        <i class="fas {{ $c['icon'] }}" aria-hidden="true"></i>
                                        <span>{{ $c['role'] }}</span>
                                    </button>
                                </li>
                            @endforeach
                        </ul>

                        <div class="site-contact-details">
                            @foreach ($contacts as $c)
                                <article id="contact-card-{{ $loop->index }}" class="site-contact-card" data-contact-card tabindex="-1"
                                    @unless ($loop->first) hidden @endunless>
                                    <span class="site-contact-avatar" aria-hidden="true">
                                        <i class="fas {{ $c['icon'] }}"></i>
                                    </span>
                                    <h3>{{ $c['name'] }}</h3>
                                    <p>{{ $c['role'] }}</p>
                                    <div class="site-contact-actions">
                                        <a href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to={{ rawurlencode($c['email']) }}"
                                            class="site-contact-action" target="_blank" rel="noopener noreferrer">
                                            <i class="far fa-envelope" aria-hidden="true"></i> Open Gmail
                                        </a>
                                        <button type="button" class="site-contact-action" data-copy-contact-email>
                                            <i class="far fa-copy" aria-hidden="true"></i> Copy email
                                        </button>
                                        @isset ($c['phone'])
                                            <a href="tel:{{ $c['phone'] }}" class="site-contact-action">
                                                <i class="fas fa-phone" aria-hidden="true"></i> Call
                                            </a>
                                        @endisset
                                    </div>
                                    <p class="site-contact-email">{{ $c['email'] }}</p>
                                    <p class="text-xs" data-email-copy-status role="status"></p>
                                    <p>{{ isset($c['phone']) ? $c['phone'] : 'Ext. ' . $c['ext'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div id="account-menu" class="site-nav-panel site-account-menu" hidden>
                    <h2 class="site-panel-title">Account</h2>
                    @auth
                        @php
                            $accountUser = Auth::user();
                            $studentAccount = $accountUser instanceof \App\Models\Student;
                            $staffAccount = $accountUser instanceof \App\Models\Executive
                                && Auth::guard('executive')->check() && $accountUser->isAerisStaff();
                            $accountName = $studentAccount
                                ? trim($accountUser->firstname_en . ' ' . $accountUser->lastname_en)
                                : trim($accountUser->name . ' ' . $accountUser->lastname);
                            if ($studentAccount && $accountName === '') {
                                $accountName = trim($accountUser->firstname_th . ' ' . $accountUser->lastname_th);
                            }
                            $accountRole = match (true) {
                                (bool) $accountUser->is_admin || ($staffAccount && $accountUser->isAdmin()) => 'Administrator',
                                $studentAccount => 'Student',
                                $staffAccount && $accountUser->isLecturer() => 'Lecturer',
                                $staffAccount => 'Staff',
                                default => 'Member',
                            };
                            $accountLinks = [
                                'index' => ['My dashboard', 'fas fa-home'],
                                'aeris.library.history' => ['Library history', 'fas fa-book-reader'],
                            ];
                            if ($studentAccount) {
                                $accountLinks['certificate'] = ['Certificates', 'fas fa-award'];
                            }
                            if ($staffAccount) {
                                $accountLinks['aeris.signatures.index'] = ['Signature & PIN', 'fas fa-signature'];
                            }
                            if ($accountUser->is_admin) {
                                $accountLinks['admin.dashboard'] = ['Admin dashboard', 'fas fa-chart-line'];
                            }
                        @endphp

                        <div class="site-account-profile">
                            <span class="site-account-avatar"><i class="fas fa-user" aria-hidden="true"></i></span>
                            <div class="min-w-0">
                                <p class="site-account-name">{{ $accountName ?: $accountRole }}</p>
                                @if ($accountName !== '')
                                    <p class="site-account-role">{{ $accountRole }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="site-account-links">
                            @foreach ($accountLinks as $destination => [$label, $icon])
                                <a href="{{ route($destination) }}" class="site-account-link"
                                    @if (request()->routeIs($destination)) aria-current="page" @endif>
                                    <i class="{{ $icon }}" aria-hidden="true"></i> {{ $label }}
                                </a>
                            @endforeach
                        </div>

                        <form id="logout-form" class="site-account-logout" action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="site-logout-link">
                                <i class="fas fa-sign-out-alt" aria-hidden="true"></i> Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="site-account-link">
                            <i class="fas fa-sign-in-alt" aria-hidden="true"></i> Sign in
                        </a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <!-- ══════════════════════════════════
         TOAST NOTIFICATIONS
    ══════════════════════════════════ -->
    <div id="toast-container" class="fixed bottom-20 right-4 md:bottom-4 z-[9998] flex flex-col gap-2.5 w-[calc(100%-2rem)] max-w-sm">
        @if(session('success'))
        <div class="toast-message bg-white/95 backdrop-blur border-l-4 border-emerald-500 rounded-xl shadow-xl p-4 flex items-start gap-3 toast-enter">
            <i class="fas fa-check-circle text-emerald-500 text-lg mt-0.5 flex-shrink-0"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Success</p>
                <p class="text-xs text-slate-500 mt-0.5">{{ session('success') }}</p>
            </div>
        </div>
        @endif
        @if(session('error'))
        <div class="toast-message bg-white/95 backdrop-blur border-l-4 border-red-500 rounded-xl shadow-xl p-4 flex items-start gap-3 toast-enter">
            <i class="fas fa-exclamation-circle text-red-500 text-lg mt-0.5 flex-shrink-0"></i>
            <div>
                <p class="text-sm font-bold text-slate-800">Error</p>
                <p class="text-xs text-slate-500 mt-0.5">{{ session('error') }}</p>
            </div>
        </div>
        @endif
    </div>

    <!-- ══════════════════════════════════
         MAIN CONTENT
    ══════════════════════════════════ -->
    <main id="app" class="flex-grow" tabindex="-1">
        @yield('content')
    </main>

    <!-- ══════════════════════════════════
         MOBILE BOTTOM NAV
    ══════════════════════════════════ -->
    <nav id="mobile-nav" class="md:hidden" aria-label="Mobile navigation">
        <a href="/" class="mob-nav-item {{ Request::is('/') ? 'active' : '' }}">
            <i class="fas fa-home"></i> Home
        </a>
        <a href="/checkin" class="mob-nav-item {{ Request::is('checkin') ? 'active' : '' }}">
            <i class="fas fa-map-marker-alt"></i> Check-in
        </a>
        <a href="{{ route('aeris.library.index') }}" class="mob-nav-item {{ Request::is('library') ? 'active' : '' }}">
            <i class="fas fa-book-reader"></i> Library
        </a>
        <a href="{{ route('aeris.appointments.index') }}" class="mob-nav-item {{ Request::is('appointments') ? 'active' : '' }}">
            <i class="fas fa-comments"></i> Appt.
        </a>
        <button type="button" id="open-more-btn" aria-controls="mob-more-sheet" aria-expanded="false"
            class="mob-nav-item">
            <i class="fas fa-grip-horizontal"></i> More
        </button>
    </nav>

    <!-- Mobile "More" slide-up sheet -->
    <dialog id="mob-more-sheet" class="site-more-sheet" aria-labelledby="more-title">
        <div class="site-more-content">
            <div class="site-more-heading">
                <h2 id="more-title" class="site-panel-title">More</h2>
                <button type="button" id="close-more-btn" class="site-nav-button">
                    <i class="fas fa-times" aria-hidden="true"></i> Close
                </button>
            </div>

            <details class="site-more-contacts">
                <summary>
                    <i class="far fa-address-book" aria-hidden="true"></i> Contacts
                    <i class="fas fa-chevron-down site-chevron" aria-hidden="true"></i>
                </summary>
                <div id="mobile-contacts"></div>
            </details>

            <h3 class="site-section-title">All Services</h3>

            <div class="grid grid-cols-3 gap-3 mb-5">
                @foreach([
                    ['href'=>'/certificate',  'icon'=>'fas fa-award',           'label'=>'Certificate'],
                    ['href'=>'/booking',      'icon'=>'far fa-calendar-check',  'label'=>'Booking'],
                    ['href'=>'/','icon'=>'fas fa-clipboard-list','label'=>'Schedule','ext'=>'https://abroad.wu.ac.th/extra-curricular/'],
                    ['href'=>route('aeris.events.index'),    'icon'=>'far fa-calendar-alt',       'label'=>'Events'],
                    ['href'=>route('aeris.complaints.index'),'icon'=>'fas fa-exclamation-triangle','label'=>'Complaints'],
                    ['href'=>route('aeris.supplies.index'),  'icon'=>'fas fa-boxes',              'label'=>'Supplies'],
                    ['href'=>route('aeris.exams.index'),     'icon'=>'fas fa-file-alt',           'label'=>'Exams'],
                ] as $item)
                <a href="{{ $item['ext'] ?? $item['href'] }}"
                   class="flex flex-col items-center justify-center gap-2 p-2 rounded-xl border border-[#dbe7e2] hover:bg-teal-50 text-slate-700 hover:text-[#006664]">
                    <i class="{{ $item['icon'] }} text-base text-[#006664]" aria-hidden="true"></i>
                    <span class="text-xs font-semibold text-center">{{ $item['label'] }}</span>
                </a>
                @endforeach
                @if (!Auth::guard('executive')->check() && Auth::check() && Auth::user()->otuser)
                    <a href="/ot-checkin" class="flex flex-col items-center justify-center gap-2 p-2 rounded-xl border border-[#dbe7e2] hover:bg-teal-50 text-slate-700">
                        <i class="fas fa-clock text-base text-[#006664]" aria-hidden="true"></i>
                        <span class="text-xs font-semibold text-center">OT Check-in</span>
                    </a>
                @endif
            </div>

            @if(Auth::guard('executive')->check())
            <h3 class="site-section-title">Staff Only</h3>
            <div class="grid grid-cols-3 gap-3 mb-5">
                @foreach([
                    ['href'=>route('aeris.emeetings.index'), 'icon'=>'fas fa-handshake',          'label'=>'E-Meeting'],
                    ['href'=>route('aeris.eoffice.index'),   'icon'=>'fas fa-file-signature',     'label'=>'E-Office'],
                    ['href'=>route('aeris.receipts.index'),  'icon'=>'fas fa-file-invoice-dollar','label'=>'Financial'],
                    ['href'=>route('aeris.workloads.index'), 'icon'=>'fas fa-tasks',              'label'=>'Workloads'],
                    ['href'=>route('aeris.shorturls.index'), 'icon'=>'fas fa-link',               'label'=>'Short URLs'],
                    ['href'=>route('aeris.signatures.index'),'icon'=>'fas fa-signature',          'label'=>'Signature'],
                ] as $item)
                <a href="{{ $item['href'] }}"
                   class="flex flex-col items-center justify-center gap-2 p-2 rounded-xl border border-[#dbe7e2] hover:bg-teal-50 text-slate-700 hover:text-[#006664]">
                    <i class="{{ $item['icon'] }} text-base text-[#006664]" aria-hidden="true"></i>
                    <span class="text-xs font-semibold text-center">{{ $item['label'] }}</span>
                </a>
                @endforeach
            </div>
            @endif

            <div class="border-t border-slate-100 pt-4">
                <a href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form-mob').submit();"
                   class="flex items-center justify-center gap-2 w-full py-3 rounded-2xl bg-red-50 text-red-600 font-bold text-sm hover:bg-red-100 transition-colors">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                <form id="logout-form-mob" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
            </div>
        </div>
    </dialog>

    <!-- ══════════════════════════════════
         FOOTER
    ══════════════════════════════════ -->
    <footer id="site-footer" class="site-footer">
        <div class="site-frame site-footer-grid">
            <div class="site-footer-university">
                <img src="{{ asset('img/logos/solgen/slges logo white.png') }}" alt="SLGES" width="122" loading="lazy">
                <p>School of Languages and General Education</p>
                <p>Walailak University</p>
            </div>

            <div class="site-footer-support">
                <h2>Contact &amp; Support</h2>
                <address>222 Walailak University, Thasala, Nakhon Si Thammarat 80160</address>
                <p>0-7567-2401-6 <a href="mailto:support@example.com">Contact Admin</a></p>
            </div>

            <div class="site-footer-credit">
                <p class="site-footer-name">{{ $websiteDeveloper['name'] }} · {{ $websiteDeveloper['role'] }}</p>
                <p>Developed by SLGEs Team</p>
                <p>Copyright &copy; {{ date('Y') }}. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        /* Toasts auto-dismiss */
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.toast-message').forEach(t => {
                setTimeout(() => {
                    t.style.transition = 'opacity .4s, transform .4s';
                    t.style.opacity = '0';
                    t.style.transform = 'translateX(110%)';
                    setTimeout(() => t.remove(), 400);
                }, 4000);
            });
        });

        /* Update the header shadow only when crossing the top of the page. */
        if ('IntersectionObserver' in window) {
            const banner = document.querySelector('.site-banner');
            const header = document.getElementById('site-header');
            new IntersectionObserver(([entry]) => {
                header.classList.toggle('header-scrolled', !entry.isIntersecting);
            }).observe(banner);
        }

        /* Navigation panels and the mobile More sheet */
        (() => {
            const triggers = document.querySelectorAll('[data-nav-panel]');
            const directory = document.getElementById('contacts-directory');
            const desktopContacts = document.getElementById('contacts-menu');
            const mobileContacts = document.getElementById('mobile-contacts');
            const mobile = window.matchMedia('(max-width: 767px)');
            const moreButton = document.getElementById('open-more-btn');
            const moreSheet = document.getElementById('mob-more-sheet');
            let activeTrigger;
            let activePanel;

            function closePanel(restoreFocus = false) {
                if (!activePanel) return;
                const trigger = activeTrigger;
                activePanel.hidden = true;
                trigger.setAttribute('aria-expanded', 'false');
                activeTrigger = activePanel = null;
                if (restoreFocus) trigger.focus();
            }

            triggers.forEach(trigger => {
                trigger.addEventListener('click', () => {
                    const panel = document.getElementById(trigger.getAttribute('aria-controls'));
                    const wasOpen = panel === activePanel;
                    closePanel();
                    if (wasOpen) return;

                    activeTrigger = trigger;
                    activePanel = panel;
                    trigger.setAttribute('aria-expanded', 'true');
                    panel.hidden = false;
                    panel.querySelector('a, button')?.focus({ preventScroll: true });
                });
            });

            function closeWhenOutside(event) {
                if (activePanel && !activePanel.contains(event.target) && !activeTrigger.contains(event.target)) {
                    closePanel();
                }
            }

            document.addEventListener('pointerdown', closeWhenOutside);
            document.addEventListener('focusin', closeWhenOutside);
            document.addEventListener('keydown', event => {
                if (event.key === 'Escape' && activePanel) {
                    event.preventDefault();
                    closePanel(true);
                }
            });

            const rows = directory.querySelectorAll('[data-contact-row]');
            const cards = directory.querySelectorAll('[data-contact-card]');
            directory.querySelectorAll('[data-copy-contact-email]').forEach(button => {
                const card = button.closest('[data-contact-card]');
                const address = card.querySelector('.site-contact-email');
                const status = card.querySelector('[data-email-copy-status]');
                button.addEventListener('click', async () => {
                    try {
                        await navigator.clipboard.writeText(address.textContent.trim());
                        status.textContent = 'Email copied.';
                    } catch {
                        const selection = window.getSelection();
                        if (!selection) {
                            status.textContent = 'Copy the email address above.';
                            return;
                        }
                        const range = document.createRange();
                        range.selectNodeContents(address);
                        selection.removeAllRanges();
                        selection.addRange(range);
                        status.textContent = 'Email selected. Use your device’s copy command.';
                    }
                });
            });
            rows.forEach(row => {
                row.addEventListener('click', () => {
                    const selectedId = row.getAttribute('aria-controls');
                    rows.forEach(button => button.setAttribute('aria-expanded', String(button === row)));
                    cards.forEach(card => { card.hidden = card.id !== selectedId; });

                    const card = document.getElementById(selectedId);
                    card.focus({ preventScroll: true });
                    if (mobile.matches) card.scrollIntoView({ block: 'nearest' });
                });
            });

            moreButton.addEventListener('click', () => {
                closePanel();
                moreSheet.showModal();
                moreButton.setAttribute('aria-expanded', 'true');
            });
            document.getElementById('close-more-btn').addEventListener('click', () => moreSheet.close());
            moreSheet.addEventListener('click', event => {
                if (event.target === moreSheet) moreSheet.close();
            });
            moreSheet.addEventListener('close', () => {
                moreButton.setAttribute('aria-expanded', 'false');
                if (mobile.matches) moreButton.focus();
            });

            function placeContacts() {
                closePanel();
                if (moreSheet.open) moreSheet.close();
                (mobile.matches ? mobileContacts : desktopContacts).append(directory);
            }

            mobile.addEventListener('change', placeContacts);
            placeContacts();
        })();

        /* Follow the pointer during a drag and activate the menu under it on release. */
        (() => {
            const nav = document.getElementById('mobile-nav');
            const indicator = document.createElement('span');
            indicator.className = 'mob-nav-drag-indicator';
            indicator.setAttribute('aria-hidden', 'true');
            let gesture;
            let preview;
            let suppressClick = false;
            let clickTimer;

            function showPreview(item) {
                if (item === preview) return;
                preview?.classList.remove('is-drag-target');
                preview = item;
                preview?.classList.add('is-drag-target');
            }

            function itemAt(event) {
                const item = document.elementFromPoint(event.clientX, event.clientY)?.closest('.mob-nav-item');
                return item && nav.contains(item) ? item : null;
            }

            function clearGesture() {
                showPreview(null);
                indicator.remove();
                nav.classList.remove('is-dragging');
                gesture = null;
            }

            nav.addEventListener('pointerdown', event => {
                const item = event.target.closest('.mob-nav-item');
                if (!item || gesture || !event.isPrimary || event.button !== 0) return;
                if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;

                clearTimeout(clickTimer);
                suppressClick = false;
                gesture = { id: event.pointerId, item, startX: event.clientX, startY: event.clientY, dragging: false };
                item.setPointerCapture(event.pointerId);
            });

            nav.addEventListener('pointermove', event => {
                if (!gesture || event.pointerId !== gesture.id) return;
                if (!gesture.dragging) {
                    const distance = Math.hypot(event.clientX - gesture.startX, event.clientY - gesture.startY);
                    if (distance < 8) return;

                    gesture.dragging = true;
                    indicator.replaceChildren(...Array.from(gesture.item.childNodes, node => node.cloneNode(true)));
                    nav.append(indicator);
                    nav.classList.add('is-dragging');
                }

                indicator.style.setProperty('--drag-x', `${event.clientX}px`);
                indicator.style.setProperty('--drag-y', `${event.clientY}px`);
                showPreview(itemAt(event));
            });

            nav.addEventListener('pointerup', event => {
                if (!gesture || event.pointerId !== gesture.id) return;
                const wasDragging = gesture.dragging;
                const destination = wasDragging ? itemAt(event) : null;
                clearGesture();
                if (!wasDragging) return;

                event.preventDefault();
                suppressClick = true;
                clickTimer = setTimeout(() => { suppressClick = false; }, 400);
                destination?.click();
            });

            function cancelGesture(event) {
                if (gesture && event.pointerId === gesture.id) clearGesture();
            }

            nav.addEventListener('pointercancel', cancelGesture);
            nav.addEventListener('lostpointercapture', cancelGesture);
            nav.addEventListener('dragstart', event => event.preventDefault());
            nav.addEventListener('contextmenu', event => {
                if (event.pointerType === 'touch') event.preventDefault();
            });
            nav.addEventListener('click', event => {
                if (!suppressClick || !event.isTrusted || event.detail === 0) return;

                event.preventDefault();
                event.stopImmediatePropagation();
                suppressClick = false;
            }, true);
        })();

        /* Pop-up helper (used by other pages) */
        document.addEventListener('DOMContentLoaded', function() {
            const openBtn = document.getElementById('openPopup');
            const overlay = document.getElementById('overlay');
            const popup = document.getElementById('popupCard');
            const closeBtn = document.getElementById('closePopup');
            if (openBtn && overlay && popup && closeBtn) {
                openBtn.addEventListener('click', () => {
                    overlay.classList.remove('hidden');
                    popup.classList.replace('popup-exit', 'popup-enter');
                });
                const close = () => {
                    popup.classList.replace('popup-enter', 'popup-exit');
                    setTimeout(() => overlay.classList.add('hidden'), 200);
                };
                closeBtn.addEventListener('click', close);
                overlay.addEventListener('click', e => {
                    if (e.target === overlay) close();
                });
            }
        });
    </script>
</body>

</html>
