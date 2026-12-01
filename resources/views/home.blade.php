@extends('layouts.app')
@section('title', 'NeoBolt — Sistem Peminjaman Inventaris Laboratorium / RT-RW')

@section('content')
{{-- HERO --}}
<section class="dot-pink nb border-x-0 border-t-0 -mx-4 md:-mx-8 px-4 md:px-8 py-16 md:py-24">
    <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-10 items-center">
        <div>
            <div class="flex flex-wrap items-center gap-3 mb-5">
                <span class="nb bg-dark text-paper text-xs font-extrabold uppercase px-3 py-1 shadow-nb">KELOMPOK 3</span>
                <span class="nb bg-paper text-ink text-xs font-extrabold uppercase px-3 py-1 shadow-nb">NEW: AUTO-DEPLOY CAPROVER v1.0</span>
            </div>
            <p class="text-xs font-extrabold uppercase text-ink/70 mb-3">Sistem Peminjaman Inventaris Laboratorium / RT-RW</p>
            <h1 class="text-4xl md:text-6xl uppercase mb-5">KELOLA INVENTARIS LAB &amp; RT-RW OTOMATIS</h1>
            <p class="text-base md:text-lg mb-3">Sistem peminjaman inventaris laboratorium dan fasilitas RT/RW yang mengganti buku besar manual dengan pencatatan otomatis.</p>
            <p class="text-sm mb-8"><strong class="uppercase">Otomatisasi Deployment Sistem Manajemen Inventaris Alat Menggunakan CapRover.</strong> CapRover + PHP (Laravel) + MariaDB.</p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('tools.index') }}" class="nb-btn bg-pink text-ink"><span class="iconify" data-icon="lucide:rocket"></span> MULAI KELOLA INVENTARIS</a>
                <a href="{{ route('dashboard') }}" class="nb-btn bg-paper text-ink"><span class="iconify" data-icon="lucide:layout-dashboard"></span> LIHAT DASHBOARD</a>
            </div>
            <p class="mt-6 text-xs font-extrabold uppercase">TANPA KARTU KREDIT · SELF-HOSTED · OPEN SOURCE</p>
        </div>
        <div class="nb bg-paper shadow-nb-lg p-6">
            <div class="flex items-center justify-between mb-4"><span class="text-xs font-extrabold uppercase">DASHBOARD INVENTARIS</span><span class="nb bg-sage text-xs font-extrabold uppercase px-2 py-1">REAL-TIME</span></div>
            <div class="nb bg-sage p-3 shadow-nb text-sm"><div class="font-extrabold uppercase text-xs">PEMINJAMAN TERBARU</div><div>Ajukan → Setujui → Dipinjam → Kembalikan</div></div>
        </div>
    </div>
</section>

{{-- TECH STACK --}}
<section class="bg-dark text-paper nb border-x-0 -mx-4 md:-mx-8 px-4 md:px-8 py-8 my-12">
    <div class="max-w-5xl mx-auto">
        <p class="text-center text-xs font-extrabold uppercase mb-5 text-paper/70">TECH STACK KELOMPOK 3</p>
        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-4 gap-3 text-center text-sm font-extrabold uppercase">
            <div class="nb border-paper/40 py-3 px-2">CAPROVER</div>
            <div class="nb border-paper/40 py-3 px-2">PHP / LARAVEL</div>
            <div class="nb border-paper/40 py-3 px-2">MARIADB</div>
            <div class="nb border-paper/40 py-3 px-2">DOCKER</div>
        </div>
    </div>
</section>

{{-- FEATURES (3 per baris) --}}
<section class="py-8">
    <h2 class="text-3xl md:text-5xl uppercase mb-10 text-center">FITUR</h2>
    <div class="grid md:grid-cols-3 gap-6">
        <article class="nb bg-paper shadow-nb-lg p-6 press"><span class="icon-box mb-4"><span class="iconify" data-icon="lucide:package"></span></span><h3 class="text-xl uppercase mb-2">KATALOG ALAT</h3><p class="text-sm">Catat nama, kode, kondisi, lokasi, stok.</p></article>
        <article class="nb bg-paper shadow-nb-lg p-6 press"><span class="icon-box mb-4"><span class="iconify" data-icon="lucide:arrow-left-right"></span></span><h3 class="text-xl uppercase mb-2">PEMINJAMAN &amp; PENGEMBALIAN</h3><p class="text-sm">Ajukan, setujui, tenggat, kembalikan otomatis.</p></article>
        <article class="nb bg-paper shadow-nb-lg p-6 press"><span class="icon-box mb-4"><span class="iconify" data-icon="lucide:gauge"></span></span><h3 class="text-xl uppercase mb-2">STOK REAL-TIME</h3><p class="text-sm">Stok update otomatis tiap transaksi.</p></article>
        <article class="nb bg-paper shadow-nb-lg p-6 press"><span class="icon-box mb-4"><span class="iconify" data-icon="lucide:history"></span></span><h3 class="text-xl uppercase mb-2">RIWAYAT PEMINJAMAN</h3><p class="text-sm">Log lengkap siapa pinjam apa kapan.</p></article>
        <article class="nb bg-paper shadow-nb-lg p-6 press"><span class="icon-box mb-4"><span class="iconify" data-icon="lucide:shield-check"></span></span><h3 class="text-xl uppercase mb-2">KONTROL AKSES ROLE</h3><p class="text-sm">Admin, petugas, peminjam.</p></article>
        <article class="nb bg-paper shadow-nb-lg p-6 press"><span class="icon-box mb-4"><span class="iconify" data-icon="lucide:rocket"></span></span><h3 class="text-xl uppercase mb-2">DEPLOY OTOMATIS CAPROVER</h3><p class="text-sm">Push &amp; deploy lewat CapRover + MariaDB.</p></article>
    </div>
</section>

{{-- FINAL CTA --}}
<section class="dot-pink nb border-x-0 -mx-4 md:-mx-8 px-4 md:px-8 py-16 my-12 text-center">
    <h2 class="text-3xl md:text-5xl uppercase mb-5">Tinggalkan Buku Besar, Kelola Inventaris Lab dan RT-RW Otomatis</h2>
    <a href="{{ route('tools.create') }}" class="nb-btn bg-dark text-paper shadow-nb-lg"><span class="iconify" data-icon="lucide:rocket"></span> MULAI KELOLA INVENTARIS</a>
    <p class="text-sm font-extrabold uppercase mt-6">NO CREDIT CARD REQUIRED. CANCEL ANYTIME.</p>
</section>
@endsection
