@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<section class="max-w-md mx-auto py-8 md:py-14">
    <div class="nb bg-paper shadow-nb-lg p-6 md:p-8">
        <div class="flex items-center gap-3 mb-5">
            <span class="icon-box !w-10 !h-10"><span class="iconify" data-icon="lucide:lock-keyhole"></span></span>
            <div>
                <p class="text-xs font-extrabold uppercase text-ink/60">Selamat datang</p>
                <h1 class="text-2xl md:text-3xl uppercase">Masuk ke Si MIA</h1>
            </div>
        </div>

        <p class="text-sm mb-6">Masuk untuk mengelola inventaris dan peminjaman alat.</p>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="text-xs font-extrabold uppercase">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       autocomplete="username" class="nb-input mt-1" placeholder="nama@email.com">
                @error('email')
                    <p class="field-error mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="text-xs font-extrabold uppercase">Password</label>
                <input id="password" type="password" name="password" required
                       autocomplete="current-password" class="nb-input mt-1" placeholder="••••••••">
                @error('password')
                    <p class="field-error mt-1">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm font-extrabold uppercase">
                <input type="checkbox" name="remember" value="1" class="nb h-4 w-4" @checked(old('remember'))>
                Ingat saya
            </label>

            <button type="submit" class="nb-btn bg-pink text-ink w-full !py-3">
                <span class="iconify" data-icon="lucide:log-in"></span> MASUK
            </button>
        </form>

        <p class="text-xs mt-5">Belum punya akun? Hubungi admin atau petugas.</p>
    </div>

    <p class="text-center text-xs font-extrabold uppercase mt-4 text-ink/60">
        Si MIA · Sistem Manajemen Inventaris Alat
    </p>
</section>
@endsection
