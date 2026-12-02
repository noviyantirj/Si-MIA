@extends('layouts.app')
@section('title', 'Si MIA')

@section('content')
{{-- HERO --}}
<section class="w-full" data-hero-parallax>
  <div class="nb overflow-hidden bg-gradient-to-br from-white via-[#f8fafc] to-[#e0f2fe] relative flex flex-col justify-center px-5 md:px-12 py-12 md:py-16 md:min-h-[calc(100svh-13rem)]" style="border-radius:28px;">
    <!-- decorative soft blobs -->
    <div class="absolute -top-1/6 -left-1/6 w-[480px] h-[480px] bg-[#a8d8ea]/20 rounded-full blur-[120px] pointer-events-none anim-drift" data-parallax="0.16"></div>
    <div class="absolute -bottom-1/6 -right-1/6 w-[440px] h-[440px] bg-[#0284c7]/10 rounded-full blur-[100px] pointer-events-none anim-drift-rev" data-parallax="-0.1"></div>
    <div class="absolute top-1/4 left-1/4 w-[300px] h-[300px] bg-[#a8d8ea]/10 rounded-full blur-[80px] pointer-events-none anim-drift-soft" data-parallax="0.08"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_80%_70%_at_50%_-20%,rgba(168,216,234,0.07),transparent)] pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-[1400px] mx-auto flex-1 flex items-center">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 xl:gap-20 items-center w-full">
            <!-- Left: copy -->
            <div class="min-w-0 space-y-6" data-parallax="-0.04">
                <div class="anim-hero flex flex-wrap items-center gap-2.5">
                    <span class="nb bg-[#e0f2fe] text-[#0284c7] text-[10px] font-extrabold uppercase px-3 py-1.5 shadow-nb rounded-lg tracking-wider">Sistem Inventaris</span>
                    <span class="nb bg-paper text-ink text-[10px] font-extrabold uppercase px-3 py-1.5 shadow-nb rounded-lg tracking-wider">Si MIA v1.0</span>
                </div>

                <div class="anim-hero anim-hero-1 relative mb-6">
                    <h1 class="text-[clamp(2.25rem,4.6vw,4.5rem)] uppercase mb-3 tracking-tight leading-[1.02] font-extrabold text-ink">Kelola Inventaris Otomatis</h1>
                    <span class="hero-underline absolute -bottom-1 left-0 w-24 h-[4px] bg-[#a8d8ea] rounded-full opacity-80"></span>
                </div>

                <p class="anim-hero anim-hero-2 text-lg md:text-xl text-[#475569] mb-8 leading-relaxed max-w-xl">
                    Sistem peminjaman inventaris laboratorium dan fasilitas RT/RW yang mengganti buku besar manual dengan pencatatan otomatis dan real-time.
                </p>

                <div class="anim-hero anim-hero-3 flex flex-col sm:flex-row flex-wrap gap-4">
                    <a href="{{ route('tools.index') }}" class="nb-btn bg-[#0284c7] text-paper py-4 px-8 font-semibold hover:bg-[#0369a1] hover:-translate-y-1 hover:shadow-xl transition-all duration-300 flex items-center justify-center gap-2">
                        <span class="iconify" data-icon="lucide:rocket"></span> Mulai Kelola Inventaris
                    </a>
                    <a href="{{ route('dashboard') }}" class="nb-btn bg-paper text-ink py-4 px-8 border border-[#e2e8f0] font-semibold hover:border-[#0284c7] hover:bg-[#f1f5f9] hover:-translate-y-1 hover:shadow-md transition-all duration-300 flex items-center justify-center gap-2">
                        <span class="iconify" data-icon="lucide:layout-dashboard"></span> Lihat Dashboard
                    </a>
                </div>

                <!-- trust row -->
                <div class="anim-hero anim-hero-4 mt-8 pt-6 border-t border-[#e2e8f0] flex flex-col sm:flex-row flex-wrap items-center justify-center sm:justify-start gap-5 sm:gap-8 text-center sm:text-left">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 nb bg-paper rounded-lg flex items-center justify-center shadow-nb">
                            <span class="iconify" data-icon="lucide:shield-check" style="font-size:0.9rem;"></span>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-ink uppercase tracking-tighter">Aman &amp; Terpercaya</div>
                            <div class="text-[10px] text-[#64748b]">Kontrol akses berbasis peran</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 nb bg-paper rounded-lg flex items-center justify-center shadow-nb">
                            <span class="iconify" data-icon="lucide:zap" style="font-size:0.9rem;"></span>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-ink uppercase tracking-tighter">Deploy Cepat</div>
                            <div class="text-[10px] text-[#64748b]">Siap pakai dengan CapRover</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 nb bg-paper rounded-lg flex items-center justify-center shadow-nb">
                            <span class="iconify" data-icon="lucide:activity" style="font-size:0.9rem;"></span>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-ink uppercase tracking-tighter">Real-time</div>
                            <div class="text-[10px] text-[#64748b]">Stok update otomatis tiap transaksi</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: dashboard preview panel -->
            <div class="anim-hero anim-hero-2 flex justify-center min-w-0" data-parallax="0.05">
                <div class="relative w-full max-w-md lg:max-w-lg xl:max-w-xl">
                    <div class="anim-drift absolute -top-4 -left-4 z-20 nb bg-paper px-3 py-2 rounded-xl shadow-nb hidden sm:flex items-center gap-2" data-parallax="0.12">
                        <span class="iconify text-[#0284c7]" data-icon="lucide:badge-check" style="font-size:0.9rem;"></span>
                        <div>
                            <div class="text-[10px] font-extrabold uppercase leading-tight">Stok Terkini</div>
                            <div class="text-[9px] text-[#64748b] leading-tight">Update otomatis</div>
                        </div>
                    </div>
                    <div class="nb bg-[#f8fafc] shadow-nb-lg p-0 border border-[#f1f5f9] rounded-3xl overflow-hidden relative group">
                        <div class="absolute top-0 right-0 w-28 h-28 bg-[#a8d8ea]/15 rounded-full blur-3xl pointer-events-none group-hover:bg-[#a8d8ea]/25 transition-colors"></div>
                        <div class="absolute -top-5 -left-5 w-14 h-14 bg-[#e0f2fe] rounded-full blur-lg pointer-events-none"></div>
                        <div class="relative z-10 p-6 md:p-8">
                            <div class="flex items-center justify-between mb-6">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 nb bg-paper rounded-lg flex items-center justify-center shadow-nb">
                                        <span class="iconify" data-icon="lucide:layout-grid" style="font-size:0.8rem;"></span>
                                    </div>
                                    <h3 class="text-base font-extrabold uppercase tracking-tight text-ink">Ringkasan</h3>
                                </div>
                                <div class="w-7 h-7 nb bg-[#0284c7]/10 text-[#0284c7] rounded-lg flex items-center justify-center">
                                    <span class="iconify animate-spin" data-icon="lucide:refresh-cw" style="font-size:0.7rem;"></span>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-3 bg-paper rounded-xl border border-[#e2e8f0]">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 nb bg-[#e0f2fe] text-[#0284c7] rounded-lg flex items-center justify-center">
                                            <span class="iconify" data-icon="lucide:package" style="font-size:0.85rem;"></span>
                                        </div>
                                        <div>
                                            <div class="text-xs font-extrabold uppercase text-ink">Katalog Alat</div>
                                            <div class="text-[10px] text-[#64748b]">Kelola stok &amp; kondisi</div>
                                        </div>
                                    </div>
                                    <div class="text-2xl font-extrabold text-ink">{{ $stats['tools'] }}</div>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-paper rounded-xl border border-[#e2e8f0]">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 nb bg-[#fef3c7] text-[#b45309] rounded-lg flex items-center justify-center">
                                            <span class="iconify" data-icon="lucide:arrow-left-right" style="font-size:0.85rem;"></span>
                                        </div>
                                        <div>
                                            <div class="text-xs font-extrabold uppercase text-ink">Peminjaman Aktif</div>
                                            <div class="text-[10px] text-[#64748b]">Menunggu persetujuan</div>
                                        </div>
                                    </div>
                                    <div class="text-2xl font-extrabold text-ink">{{ $stats['active'] }}</div>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-paper rounded-xl border border-[#e2e8f0]">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 nb bg-[#d1fae5] text-[#047857] rounded-lg flex items-center justify-center">
                                            <span class="iconify" data-icon="lucide:check-circle" style="font-size:0.85rem;"></span>
                                        </div>
                                        <div>
                                            <div class="text-xs font-extrabold uppercase text-ink">Dikembalikan</div>
                                            <div class="text-[10px] text-[#64748b]">Selesai bulan ini</div>
                                        </div>
                                    </div>
                                    <div class="text-2xl font-extrabold text-ink">{{ $stats['returned'] }}</div>
                                </div>
                            </div>
                            <div class="mt-6 pt-6 border-t border-[#e2e8f0] grid grid-cols-2 gap-4">
                                <div class="text-center">
                                    <div class="text-3xl font-extrabold text-ink leading-none">{{ $stats['categories'] }}</div>
                                    <div class="text-[10px] uppercase text-[#64748b] font-semibold mt-1">Kategori</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-3xl font-extrabold text-ink leading-none">{{ $stats['available'] }}</div>
                                    <div class="text-[10px] uppercase text-[#64748b] font-semibold mt-1">Alat Tersedia</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="anim-drift-rev absolute -bottom-5 -right-4 z-20 nb bg-[#0284c7] text-paper px-3 py-2 rounded-xl shadow-nb hidden sm:flex items-center gap-2" data-parallax="-0.12">
                        <span class="iconify" data-icon="lucide:activity" style="font-size:0.9rem;"></span>
                        <div>
                            <div class="text-[10px] font-extrabold uppercase leading-tight">Real-time</div>
                            <div class="text-[9px] text-white/75 leading-tight">Stok otomatis</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- strip statistik lebar penuh di bawah cover -->
    <div class="reveal-grid relative z-10 w-full max-w-[1400px] mx-auto mt-12 md:mt-16 pt-8 border-t border-[#dbe7f0] grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
        <div class="reveal text-center md:text-left">
            <div class="text-3xl md:text-4xl font-extrabold text-ink leading-none">{{ $stats['tools'] }}</div>
            <div class="text-[10px] uppercase text-[#64748b] font-semibold mt-1 tracking-wider">Alat Terdaftar</div>
        </div>
        <div class="reveal text-center md:text-left">
            <div class="text-3xl md:text-4xl font-extrabold text-ink leading-none">{{ $stats['categories'] }}</div>
            <div class="text-[10px] uppercase text-[#64748b] font-semibold mt-1 tracking-wider">Kategori</div>
        </div>
        <div class="reveal text-center md:text-left">
            <div class="text-3xl md:text-4xl font-extrabold text-ink leading-none">{{ $stats['available'] }}</div>
            <div class="text-[10px] uppercase text-[#64748b] font-semibold mt-1 tracking-wider">Unit Tersedia</div>
        </div>
        <div class="reveal text-center md:text-left">
            <div class="text-3xl md:text-4xl font-extrabold text-ink leading-none">{{ $stats['active'] }}</div>
            <div class="text-[10px] uppercase text-[#64748b] font-semibold mt-1 tracking-wider">Peminjaman Aktif</div>
        </div>
    </div>

  </div>
</section>

{{-- HOW IT WORKS --}}
<section class="reveal py-12 md:py-16 relative">
    <div class="max-w-7xl mx-auto px-4 md:px-8">
        <div class="text-center mb-8 md:mb-10">
            <h2 class="text-3xl md:text-5xl uppercase mb-4 tracking-tight font-extrabold text-ink">Cara Kerja Si MIA</h2>
            <p class="text-[#475569] text-lg max-w-2xl mx-auto">Dari pencatatan manual ke sistem terintegrasi dalam tiga langkah sederhana.</p>
        </div>
        <div class="reveal-grid grid md:grid-cols-3 gap-6">
            <div class="reveal nb bg-paper p-8 md:p-10 rounded-2xl shadow-nb border border-[#f1f5f9] press text-center">
                <div class="w-12 h-12 nb bg-[#e0f2fe] text-[#0284c7] rounded-xl flex items-center justify-center mx-auto mb-6 shadow-nb">
                    <span class="iconify" data-icon="lucide:plus-circle" style="font-size:1.1rem;"></span>
                </div>
                <h3 class="text-xl font-extrabold uppercase mb-3 text-ink">Katalog Alat</h3>
                <p class="text-[#64748b] text-sm leading-relaxed">Input nama, kode, kondisi, lokasi dan stok setiap alat laboratorium.</p>
            </div>
            <div class="reveal nb bg-paper p-8 md:p-10 rounded-2xl shadow-nb border border-[#f1f5f9] press text-center">
                <div class="w-12 h-12 nb bg-[#0284c7]/10 text-[#0284c7] rounded-xl flex items-center justify-center mx-auto mb-6 shadow-nb">
                    <span class="iconify" data-icon="lucide:arrow-left-right" style="font-size:1.1rem;"></span>
                </div>
                <h3 class="text-xl font-extrabold uppercase mb-3 text-ink">Ajukan Peminjaman</h3>
                <p class="text-[#64748b] text-sm leading-relaxed">Peminjam mengajukan alat, petugas menyetujui secara otomatis.</p>
            </div>
            <div class="reveal nb bg-paper p-8 md:p-10 rounded-2xl shadow-nb border border-[#f1f5f9] press text-center">
                <div class="w-12 h-12 nb bg-[#d1fae5] text-[#047857] rounded-xl flex items-center justify-center mx-auto mb-6 shadow-nb">
                    <span class="iconify" data-icon="lucide:check-circle" style="font-size:1.1rem;"></span>
                </div>
                <h3 class="text-xl font-extrabold uppercase mb-3 text-ink">Kembalikan &amp; Selesai</h3>
                <p class="text-[#64748b] text-sm leading-relaxed">Stok diperbarui otomatis saat barang dikembalikan tepat waktu.</p>
            </div>
        </div>
    </div>
</section>

{{-- FEATURES --}}
<section class="py-8 md:py-12">
    <h2 class="reveal text-3xl md:text-5xl uppercase mb-10 text-center">FITUR</h2>
    <div class="reveal-grid grid md:grid-cols-3 gap-6">
        <article class="reveal nb bg-paper shadow-nb-lg p-6 press"><span class="icon-box mb-4"><span class="iconify" data-icon="lucide:package"></span></span><h3 class="text-xl uppercase mb-2">KATALOG ALAT</h3><p class="text-sm">Catat nama, kode, kondisi, lokasi, stok.</p></article>
        <article class="reveal nb bg-paper shadow-nb-lg p-6 press"><span class="icon-box mb-4"><span class="iconify" data-icon="lucide:arrow-left-right"></span></span><h3 class="text-xl uppercase mb-2">PEMINJAMAN &amp; PENGEMBALIAN</h3><p class="text-sm">Ajukan, setujui, tenggat, kembalikan otomatis.</p></article>
        <article class="reveal nb bg-paper shadow-nb-lg p-6 press"><span class="icon-box mb-4"><span class="iconify" data-icon="lucide:gauge"></span></span><h3 class="text-xl uppercase mb-2">STOK REAL-TIME</h3><p class="text-sm">Stok update otomatis tiap transaksi.</p></article>
        <article class="reveal nb bg-paper shadow-nb-lg p-6 press"><span class="icon-box mb-4"><span class="iconify" data-icon="lucide:history"></span></span><h3 class="text-xl uppercase mb-2">RIWAYAT PEMINJAMAN</h3><p class="text-sm">Log lengkap siapa pinjam apa kapan.</p></article>
        <article class="reveal nb bg-paper shadow-nb-lg p-6 press"><span class="icon-box mb-4"><span class="iconify" data-icon="lucide:shield-check"></span></span><h3 class="text-xl uppercase mb-2">KONTROL AKSES ROLE</h3><p class="text-sm">Admin, petugas, peminjam.</p></article>
        <article class="reveal nb bg-paper shadow-nb-lg p-6 press"><span class="icon-box mb-4"><span class="iconify" data-icon="lucide:rocket"></span></span><h3 class="text-xl uppercase mb-2">DEPLOY OTOMATIS CAPROVER</h3><p class="text-sm">Push &amp; deploy lewat CapRover + MariaDB.</p></article>
    </div>
</section>

{{-- FINAL CTA --}}
<section class="full-bleed reveal bg-gradient-to-br from-[#e0f2fe] via-[#c9e9f6] to-[#a8d8ea] nb border-x-0 px-4 md:px-8 py-14 md:py-16 my-12 md:my-16 text-center">
    <h2 class="text-3xl md:text-5xl uppercase mb-5">Tinggalkan Buku Besar, Kelola Inventaris Lab dan RT-RW Otomatis</h2>
    <a href="{{ route('dashboard') }}" class="nb-btn bg-dark text-paper shadow-nb-lg"><span class="iconify" data-icon="lucide:rocket"></span> MULAI KELOLA INVENTARIS</a>
    <p class="text-sm font-extrabold uppercase mt-6">NO CREDIT CARD REQUIRED. CANCEL ANYTIME.</p>
</section>
@endsection
