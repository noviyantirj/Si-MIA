<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Si MIA') — Sistem Manajemen Inventaris Alat</title>

    {{-- Fonts: Cabinet Grotesk (Extrabold) + Satoshi (Medium) dari Fontshare --}}
    <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
    <link href="https://api.fontshare.com/v2/css?f[]=cabinet-grotesk@800&f[]=satoshi@500&display=swap" rel="stylesheet">

    {{-- Tailwind CSS (CDN) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Iconify + Lucide --}}
    <script src="https://code.iconify.design/3/3.1.1/iconify.min.js"></script>

    <style>
        :root {
            --pink: #A8D8EA; --dark: #171e19; --sage: #b7c6c2;
            --ink: #000000; --paper: #ffffff; --hover-yellow: #FFE600;
            --ease: cubic-bezier(0.2, 0.8, 0.2, 1);
        }
        body { font-family: 'Satoshi', sans-serif; font-weight: 500; color: var(--ink); background: linear-gradient(165deg, #ffffff 0%, #fbfdff 30%, #eef7fc 65%, #e3f2fa 100%); background-attachment: fixed; min-height: 100vh; display: flex; flex-direction: column; overflow-x: clip; }
        /* elemen yang harus selebar layar meski berada di dalam container */
        .full-bleed { margin-left: calc(50% - 50vw); margin-right: calc(50% - 50vw); border-radius: 0 !important; }
        header.nb { border-radius: 0 !important; }
        body > main { flex: 1 0 auto; width: 100%; }
        body > footer { flex-shrink: 0; }
        h1, h2, h3, h4, .heading { font-family: 'Cabinet Grotesk', sans-serif; font-weight: 800; letter-spacing: -0.04em; line-height: 0.98; }
        .nb { border: 2px solid var(--ink); border-radius: 14px; }
        .shadow-nb { box-shadow: 4px 4px 0 var(--ink); }
        .shadow-nb-lg { box-shadow: 8px 8px 0 var(--ink); }
        .press { transition: transform 0.15s var(--ease), box-shadow 0.15s var(--ease), background-color 0.15s var(--ease); }
        .press:hover { transform: translate(4px, 4px); }
        .press:hover.shadow-nb { box-shadow: 0 0 0 var(--ink); }
        .nb-btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; border: 2px solid var(--ink); border-radius: 10px; padding: .75rem 1.25rem; font-weight: 800; text-transform: uppercase; letter-spacing: -0.01em; cursor: pointer; text-decoration: none; box-shadow: 4px 4px 0 var(--ink); transition: transform .15s var(--ease), box-shadow .15s var(--ease), background-color .15s var(--ease); }
        .nb-btn:hover { transform: translate(4px,4px); box-shadow: 0 0 0 var(--ink); }
        .nav-btn { height: 2.5rem; width: 7.5rem; min-width: 7.5rem; padding: 0; line-height: 1; display: inline-flex; align-items: center; justify-content: center; }
        .nav-btn-ghost { background-color: #f8fafc !important; }
        .icon-box { display: inline-flex; align-items: center; justify-content: center; width: 3rem; height: 3rem; border: 2px solid var(--ink); border-radius: 12px; background: var(--sage); color: var(--ink); }
        .icon-box:hover { background: var(--pink); }
        .dot-pink { background-color: var(--pink); background-image: radial-gradient(rgba(0,0,0,0.1) 1px, transparent 1px); background-size: 32px 32px; }
        /* paksa kelas pewarna memakai palet proyek, bukan default Tailwind */
        .bg-pink { background-color: var(--pink) !important; }
        .bg-paper { background-color: var(--paper); }
        .bg-dark { background-color: var(--dark); }
        .bg-sage { background-color: var(--sage); }
        .text-paper { color: var(--paper); }
        .text-ink { color: var(--ink); }
        .border-paper { border-color: var(--paper); }
        .foot-link:hover { color: var(--hover-yellow); }
        /* form fields */
        .nb-input { border: 2px solid var(--ink); border-radius: 10px; padding: .6rem .75rem; width: 100%; background: var(--paper); }
        .nb-input:focus { outline: 3px solid var(--ink); outline-offset: 2px; }
        .field-error { color: #b00020; font-size: .8rem; font-weight: 800; }
        /* table */
        .nb-table { width: 100%; border-collapse: collapse; }
        .nb-table th, .nb-table td { border: 2px solid var(--ink); padding: .5rem .75rem; text-align: left; }
        .nb-table thead { background: var(--sage); }
        /* tampilan setelah login: lebih lembut, tidak kaku */
        .is-auth main .nb { border-width: 1px; border-color: #e2e8f0; border-radius: 14px; }
        .is-auth main .shadow-nb { box-shadow: 0 8px 20px -14px rgba(15, 23, 42, .35); }
        .is-auth main .shadow-nb-lg { box-shadow: 0 18px 40px -24px rgba(15, 23, 42, .4); }
        .is-auth .nb-btn { border-width: 1px; border-color: #e2e8f0; border-radius: 10px; box-shadow: 0 3px 10px -6px rgba(15, 23, 42, .35); }
        .is-auth .nav-btn { border-color: #c3d4e2; }
        .is-auth .nb-btn:hover { transform: translateY(-1px); box-shadow: 0 8px 18px -10px rgba(15, 23, 42, .35); }
        .is-auth main .nb-input { border-width: 1px; border-color: #dbe3ec; border-radius: 10px; background: #fff; }
        .is-auth main .nb-input:focus { outline: none; border-color: var(--pink); box-shadow: 0 0 0 3px rgba(168, 216, 234, .45); }
        .is-auth main .icon-box { border-width: 1px; border-color: #dbe3ec; border-radius: 12px; background: linear-gradient(135deg, #e0f2fe, #f8fbff); }
        .is-auth main .nb-table { border-collapse: separate; border-spacing: 0; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; }
        .is-auth main .nb-table th, .is-auth main .nb-table td { border: 0; border-bottom: 1px solid #eef2f7; }
        .is-auth main .nb-table thead th { background: #f8fafc; color: #475569; text-transform: uppercase; font-size: .72rem; letter-spacing: .04em; }
        .is-auth main .nb-table tbody tr:hover { background: #f8fbff; }
        .is-auth main .nb-table tbody tr:last-child td { border-bottom: 0; }
        .is-auth main .press:hover { transform: translateY(-2px); }
        /* animasi elegan, halus */
        @keyframes nb-fade-up { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
        .anim-fade-up { animation: nb-fade-up .7s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .anim-delay-1 { animation-delay: .12s; }
        .anim-delay-2 { animation-delay: .24s; }
        .anim-delay-3 { animation-delay: .36s; }
        .anim-delay-4 { animation-delay: .48s; }
        .reveal { opacity: 0; transform: translateY(14px); transition: opacity .7s cubic-bezier(0.22, 1, 0.36, 1), transform .7s cubic-bezier(0.22, 1, 0.36, 1); }
        .reveal.is-visible { opacity: 1; transform: none; }
        /* animasi masuk cover saat website dibuka */
        @keyframes nb-hero-in { 0% { opacity: 0; transform: translateY(24px) scale(.99); filter: blur(6px); } 100% { opacity: 1; transform: none; filter: blur(0); } }
        .anim-hero { animation: nb-hero-in .9s cubic-bezier(0.16, 1, 0.3, 1) both; }
        .anim-hero-1 { animation-delay: .08s; }
        .anim-hero-2 { animation-delay: .18s; }
        .anim-hero-3 { animation-delay: .3s; }
        .anim-hero-4 { animation-delay: .42s; }
        /* dekorasi mengambang pelan */
        @keyframes nb-drift { 0%, 100% { transform: translate3d(0, 0, 0) scale(1); } 50% { transform: translate3d(14px, -20px, 0) scale(1.05); } }
        .anim-drift { animation: nb-drift 14s ease-in-out infinite; }
        .anim-drift-rev { animation: nb-drift 18s ease-in-out infinite reverse; }
        @keyframes nb-drift-soft { 0%, 100% { transform: translate3d(0, 0, 0); } 50% { transform: translate3d(-12px, 16px, 0); } }
        .anim-drift-soft { animation: nb-drift-soft 22s ease-in-out infinite; }
        /* aksen cover tumbuh saat halaman dibuka */
        @keyframes nb-line-in { from { transform: scaleX(0); } to { transform: scaleX(1); } }
        .hero-underline { transform-origin: left center; animation: nb-line-in .9s .55s cubic-bezier(0.22, 1, 0.36, 1) both; }
        /* parallax halus cover saat scroll */
        [data-parallax] { will-change: translate; }
        /* kartu di dalam grid muncul bergantian */
        .reveal-grid > .reveal:nth-child(2) { transition-delay: .08s; }
        .reveal-grid > .reveal:nth-child(3) { transition-delay: .16s; }
        .reveal-grid > .reveal:nth-child(4) { transition-delay: .24s; }
        .reveal-grid > .reveal:nth-child(5) { transition-delay: .32s; }
        .reveal-grid > .reveal:nth-child(6) { transition-delay: .4s; }
        /* transisi antar halaman: tiap bagian halaman punya arah sendiri */
        @keyframes nb-page-up { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
        @keyframes nb-page-left { from { opacity: 0; transform: translateX(-16px); } to { opacity: 1; transform: none; } }
        @keyframes nb-page-right { from { opacity: 0; transform: translateX(16px); } to { opacity: 1; transform: none; } }
        @keyframes nb-page-zoom { from { opacity: 0; transform: scale(.985); } to { opacity: 1; transform: none; } }
        main.page-dashboard { animation: nb-page-up .4s cubic-bezier(0.22, 1, 0.36, 1) both; }
        main.page-tools { animation: nb-page-left .4s cubic-bezier(0.22, 1, 0.36, 1) both; }
        main.page-borrowings { animation: nb-page-right .4s cubic-bezier(0.22, 1, 0.36, 1) both; }
        main.page-home, main.page-auth { animation: nb-page-zoom .42s cubic-bezier(0.22, 1, 0.36, 1) both; }
        main.page-exit { opacity: 0; transform: translateY(-6px); transition: opacity .18s ease, transform .18s ease; }
        @media (prefers-reduced-motion: reduce) {
            .anim-fade-up, .anim-hero, .anim-drift, .anim-drift-rev, .anim-drift-soft, .hero-underline { animation: none; }
            .reveal { opacity: 1; transform: none; transition: none; }
            .reveal-grid > .reveal { transition-delay: 0s !important; }
            [data-parallax] { translate: none !important; }
            main[class*="page-"] { animation: none !important; transition: none !important; opacity: 1 !important; transform: none !important; }
        }
        /* navigasi bawah khusus HP */
        .mobile-tabbar { display: none; }
        @media (max-width: 767px) {
            body { padding-bottom: calc(4.75rem + env(safe-area-inset-bottom)); }
            .mobile-tabbar { display: block; position: fixed; left: 0; right: 0; bottom: 0; z-index: 50; background: #fff; border-top: 2px solid var(--ink); padding-bottom: env(safe-area-inset-bottom); box-shadow: 0 -8px 24px -18px rgba(15,23,42,.6); }
            .mobile-tabbar .tab-grid { display: grid; grid-template-columns: repeat(4, 1fr); }
            .mobile-tabbar a { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .25rem; padding: .5rem 0 .55rem; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: -0.01em; color: #64748b; text-decoration: none; }
            .mobile-tabbar a.is-active { color: var(--ink); }
            .mobile-tabbar .tab-icon { display: flex; align-items: center; justify-content: center; width: 2.25rem; height: 2.25rem; border-radius: 12px; border: 2px solid transparent; }
            .mobile-tabbar a.is-active .tab-icon { background: var(--pink); border-color: var(--ink); }
            .mobile-tabbar .iconify { font-size: 1.15rem; }
        }
    </style>
</head>
<body class="{{ auth()->check() ? 'is-auth' : 'is-guest' }}">
    {{-- NAV --}}
    <header class="sticky top-0 z-50 bg-white nb border-x-0 border-t-0">
        <nav class="max-w-[1560px] mx-auto px-4 md:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2 no-underline text-ink">
                <span class="icon-box !w-9 !h-9 shadow-nb"><span class="iconify" data-icon="lucide:zap"></span></span>
                <span class="heading text-xl">SI MIA</span>
            </a>
            @auth
                <div class="hidden md:flex items-center gap-5 text-sm font-extrabold uppercase">
                    <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
                    <a href="{{ route('tools.index') }}" class="hover:underline">Inventaris</a>
                    <a href="{{ route('borrowings.index') }}" class="hover:underline">Peminjaman</a>
                </div>
                <div class="flex items-center gap-3">
                    <div class="hidden xl:block text-right leading-tight mr-1">
                        <div class="text-xs font-extrabold uppercase">{{ auth()->user()->displayName() }}</div>
                        <div class="text-[10px] uppercase text-ink/60">{{ auth()->user()->canManage() ? 'Admin' : 'Pengguna' }}</div>
                    </div>
                    <a href="{{ route('notifications.index') }}" class="relative inline-flex items-center justify-center w-10 h-10 rounded-lg border border-[#c3d4e2] bg-[#f8fafc] text-ink hover:bg-pink transition-colors" aria-label="Notifikasi" title="Notifikasi">
                        <span class="iconify text-lg" data-icon="lucide:bell"></span>
                        @if($unreadNotificationCount > 0)
                            <span class="absolute -top-1.5 -right-1.5 min-w-[1.1rem] h-[1.1rem] px-1 rounded-full bg-pink border border-ink text-[10px] font-extrabold flex items-center justify-center">{{ $unreadNotificationCount > 9 ? '9+' : $unreadNotificationCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('borrowings.create') }}" class="nb-btn nav-btn bg-pink text-ink text-sm hidden sm:inline-flex">PINJAM</a>
                    <form method="POST" action="{{ route('logout') }}" class="flex m-0">
                        @csrf
                        <button type="submit" class="nb-btn nav-btn nav-btn-ghost text-ink text-sm">KELUAR</button>
                    </form>
                </div>
            @else
                @if (! request()->routeIs('login'))
                    <a href="{{ route('login') }}" class="nb-btn bg-pink text-ink text-sm !px-4 !py-2">MASUK</a>
                @endif
            @endauth
        </nav>
    </header>

    {{-- indikator scroll --}}
    <div id="scroll-progress" aria-hidden="true" class="fixed top-0 left-0 z-[60] h-[3px] w-0 bg-gradient-to-r from-[#a8d8ea] via-[#0284c7] to-[#a8d8ea]"></div>

    @php
        $pageAnim = request()->routeIs('dashboard')
            ? 'page-dashboard'
            : (request()->routeIs('tools.*')
                ? 'page-tools'
                : (request()->routeIs('borrowings.*')
                    ? 'page-borrowings'
                    : (request()->routeIs('login')
                        ? 'page-auth'
                        : 'page-home')));
    @endphp
    <main class="{{ $pageAnim }} max-w-[1560px] mx-auto px-4 md:px-8 pt-6 md:pt-10 pb-10 md:pb-14">
        @if (session('status'))
            <div class="nb bg-pink shadow-nb p-3 mb-6 font-extrabold" role="status">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="nb bg-[#fecaca] shadow-nb p-3 mb-6 font-extrabold" role="alert">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="w-full bg-[#f8fafc] border-t border-[#f1f5f9] mt-10 md:mt-12">
        <div class="max-w-[1560px] mx-auto px-4 md:px-8 py-8 text-xs sm:text-sm flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="font-semibold text-ink">Si MIA</span>
                <span class="text-[#94a3b8] uppercase tracking-tighter text-[10px]">v1.0</span>
            </div>
            <div class="flex items-center gap-6 sm:gap-8 border-l border-[#e2e8f0] pl-6">
                <div class="hidden sm:flex items-center gap-6 text-[#475569]">
                    <a href="{{ route('dashboard') }}" class="hover:text-[#0284c7] transition-colors">Dashboard</a>
                    <a href="{{ route('tools.index') }}" class="hover:text-[#0284c7] transition-colors">Inventaris</a>
                    <a href="{{ route('borrowings.index') }}" class="hover:text-[#0284c7] transition-colors">Peminjaman</a>
                </div>
                <div class="flex items-center gap-4 sm:gap-6">
                    <span class="text-[#94a3b8] uppercase tracking-tighter text-[10px]">Laravel &middot; MariaDB</span>
                    <span class="text-[#64748b]">© 2026 Si MIA. Hak cipta dilindungi.</span>
                </div>
            </div>
        </div>
    </footer>

    @auth
    {{-- NAVIGASI MOBILE: tab bar bawah (khusus HP) --}}
    <nav class="mobile-tabbar" aria-label="Navigasi utama">
        <div class="tab-grid">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                <span class="tab-icon"><span class="iconify" data-icon="lucide:layout-dashboard"></span></span>
                Dashboard
            </a>
            <a href="{{ route('tools.index') }}" class="{{ request()->routeIs('tools.*') ? 'is-active' : '' }}" @if(request()->routeIs('tools.*')) aria-current="page" @endif>
                <span class="tab-icon"><span class="iconify" data-icon="lucide:package"></span></span>
                Inventaris
            </a>
            <a href="{{ route('borrowings.index') }}" class="{{ request()->routeIs('borrowings.index') ? 'is-active' : '' }}" @if(request()->routeIs('borrowings.index')) aria-current="page" @endif>
                <span class="tab-icon"><span class="iconify" data-icon="lucide:clipboard-list"></span></span>
                Peminjaman
            </a>
            <a href="{{ route('borrowings.create') }}" class="{{ request()->routeIs('borrowings.create') ? 'is-active' : '' }}" @if(request()->routeIs('borrowings.create')) aria-current="page" @endif>
                <span class="tab-icon"><span class="iconify" data-icon="lucide:plus-circle"></span></span>
                Pinjam
            </a>
        </div>
    </nav>
    @endauth
<script>
    // reveal saat scroll, termasuk blok utama di tiap halaman
    (function () {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        var els = Array.prototype.slice.call(document.querySelectorAll('.reveal'));

        // beri animasi pada blok utama halaman yang belum punya reveal
        var blocks = document.querySelectorAll('main > section, main > form, main > aside, main > article, main > div');
        Array.prototype.forEach.call(blocks, function (el, i) {
            if (el.classList.contains('reveal') || el.querySelector('.reveal')) return;
            el.classList.add('reveal');
            el.style.transitionDelay = (Math.min(i, 4) * 70) + 'ms';
            els.push(el);
        });

        if (!('IntersectionObserver' in window) || !els.length) {
            els.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        els.forEach(function (el) { io.observe(el); });
    })();

    // parallax halus pada cover saat scroll
    (function () {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        var hero = document.querySelector('[data-hero-parallax]');
        if (!hero) return;
        var layers = Array.prototype.slice.call(hero.querySelectorAll('[data-parallax]'));
        if (!layers.length) return;
        var ticking = false;

        function update() {
            var doc = document.documentElement;
            var y = window.scrollY || doc.scrollTop || 0;
            var p = Math.min(y, hero.offsetHeight);
            layers.forEach(function (el) {
                var speed = parseFloat(el.getAttribute('data-parallax')) || 0;
                el.style.translate = '0 ' + (p * speed).toFixed(1) + 'px';
            });
            ticking = false;
        }

        window.addEventListener('scroll', function () {
            if (!ticking) { ticking = true; window.requestAnimationFrame(update); }
        }, { passive: true });
        window.addEventListener('resize', update, { passive: true });
        window.addEventListener('pageshow', update);
        update();
    })();

    // indikator progres scroll
    (function () {
        var bar = document.getElementById('scroll-progress');
        if (!bar) return;
        var pending = false;
        function update() {
            var doc = document.documentElement;
            var max = doc.scrollHeight - doc.clientHeight;
            var p = max > 0 ? (window.scrollY || doc.scrollTop) / max : 0;
            bar.style.width = Math.min(100, Math.max(0, p * 100)) + '%';
            pending = false;
        }
        window.addEventListener('scroll', function () {
            if (!pending) { pending = true; window.requestAnimationFrame(update); }
        }, { passive: true });
        window.addEventListener('resize', update, { passive: true });
        window.addEventListener('pageshow', update);
        update();
    })();

    // transisi halus saat pindah halaman (link internal)
    (function () {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        var main = document.querySelector('main');
        if (!main) return;

        window.addEventListener('pageshow', function () {
            main.classList.remove('page-exit');
        });

        document.addEventListener('click', function (e) {
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            var a = e.target.closest('a');
            if (!a || a.target === '_blank' || a.hasAttribute('download') || a.dataset.noTransition !== undefined) return;
            var href = a.getAttribute('href');
            if (!href || href.charAt(0) === '#') return;
            var url;
            try { url = new URL(href, window.location.href); } catch (err) { return; }
            if (url.origin !== window.location.origin) return;
            if (url.pathname === window.location.pathname && url.search === window.location.search) return;
            e.preventDefault();
            main.classList.remove('page-home', 'page-dashboard', 'page-tools', 'page-borrowings', 'page-auth');
            main.classList.add('page-exit');
            window.setTimeout(function () { window.location.href = url.href; }, 170);
        });
    })();
</script>
</body>
</html>
