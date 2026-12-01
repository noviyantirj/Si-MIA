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
            --pink: #E89EB8; --dark: #171e19; --sage: #b7c6c2;
            --ink: #000000; --paper: #ffffff; --hover-yellow: #FFE600;
            --ease: cubic-bezier(0.2, 0.8, 0.2, 1);
        }
        body { font-family: 'Satoshi', sans-serif; font-weight: 500; color: var(--ink); background: var(--paper); }
        h1, h2, h3, h4, .heading { font-family: 'Cabinet Grotesk', sans-serif; font-weight: 800; letter-spacing: -0.04em; line-height: 0.98; }
        .nb { border: 2px solid var(--ink); }
        .shadow-nb { box-shadow: 4px 4px 0 var(--ink); }
        .shadow-nb-lg { box-shadow: 8px 8px 0 var(--ink); }
        .press { transition: transform 0.15s var(--ease), box-shadow 0.15s var(--ease), background-color 0.15s var(--ease); }
        .press:hover { transform: translate(4px, 4px); }
        .press:hover.shadow-nb { box-shadow: 0 0 0 var(--ink); }
        .nb-btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; border: 2px solid var(--ink); border-radius: 0; padding: .75rem 1.25rem; font-weight: 800; text-transform: uppercase; letter-spacing: -0.01em; cursor: pointer; text-decoration: none; box-shadow: 4px 4px 0 var(--ink); transition: transform .15s var(--ease), box-shadow .15s var(--ease), background-color .15s var(--ease); }
        .nb-btn:hover { transform: translate(4px,4px); box-shadow: 0 0 0 var(--ink); }
        .icon-box { display: inline-flex; align-items: center; justify-content: center; width: 3rem; height: 3rem; border: 2px solid var(--ink); background: var(--sage); color: var(--ink); }
        .icon-box:hover { background: var(--pink); }
        .dot-pink { background-color: var(--pink); background-image: radial-gradient(rgba(0,0,0,0.1) 1px, transparent 1px); background-size: 32px 32px; }
        .foot-link:hover { color: var(--hover-yellow); }
        /* form fields */
        .nb-input { border: 2px solid var(--ink); padding: .6rem .75rem; width: 100%; background: var(--paper); }
        .nb-input:focus { outline: 3px solid var(--ink); outline-offset: 2px; }
        .field-error { color: #b00020; font-size: .8rem; font-weight: 800; }
        /* table */
        .nb-table { width: 100%; border-collapse: collapse; }
        .nb-table th, .nb-table td { border: 2px solid var(--ink); padding: .5rem .75rem; text-align: left; }
        .nb-table thead { background: var(--sage); }
    </style>
</head>
<body>
    {{-- NAV --}}
    <header class="sticky top-0 z-50 bg-paper nb border-x-0 border-t-0">
        <nav class="max-w-7xl mx-auto px-4 md:px-8 h-16 flex items-center justify-between gap-4">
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
                <div class="flex items-center gap-2">
                    <div class="hidden xl:block text-right leading-tight">
                        <div class="text-xs font-extrabold uppercase">{{ auth()->user()->name }}</div>
                        <div class="text-[10px] uppercase text-ink/60">{{ auth()->user()->role ?? 'peminjam' }}</div>
                    </div>
                    <a href="{{ route('borrowings.create') }}" class="nb-btn bg-pink text-ink text-sm !px-4 !py-2 hidden sm:inline-flex">PINJAM</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nb-btn bg-paper text-ink text-xs !px-3 !py-2">KELUAR</button>
                    </form>
                </div>
            @else
                @if (! request()->routeIs('login'))
                    <a href="{{ route('login') }}" class="nb-btn bg-pink text-ink text-sm !px-4 !py-2">MASUK</a>
                @endif
            @endauth
        </nav>
    </header>

    <main class="max-w-7xl mx-auto px-4 md:px-8 py-8">
        @if (session('status'))
            <div class="nb bg-pink shadow-nb p-3 mb-6 font-extrabold" role="status">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="bg-dark text-paper nb border-x-0 border-b-0 mt-12">
        <div class="max-w-7xl mx-auto px-4 md:px-8 py-8 text-sm">
            <strong class="uppercase">Si MIA</strong> — Sistem Manajemen Inventaris Alat (Laboratorium / RT-RW) · Kelompok 3.
            Otomatisasi Deployment Menggunakan CapRover.
            CapRover + PHP (Laravel) + MariaDB.
        </div>
    </footer>
</body>
</html>
