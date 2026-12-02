@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<style>
    /* gaya daftar: mengikuti tampilan halaman login */
    .login-wrap { max-width: 26rem; margin: 2rem auto 0; }
    .login-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 2rem 1.75rem;
        box-shadow: 0 10px 30px -12px rgba(15, 23, 42, .12), 0 1px 2px rgba(15, 23, 42, .04);
    }
    .login-brand { width: 2.5rem; height: 2.5rem; border-radius: 10px; background: #e0f2fe; border: 1px solid #bae6fd; color: #0284c7; display: inline-flex; align-items: center; justify-content: center; }
    .login-kicker { font-size: .78rem; color: #64748b; margin: 0 0 .15rem; }
    .login-title { font-size: 1.4rem; margin: 0; letter-spacing: -0.02em; }
    .login-desc { font-size: .875rem; color: #64748b; margin: 1.1rem 0 1.4rem; }
    .login-field label { display: block; font-size: .8rem; font-weight: 500; color: #334155; margin-bottom: .35rem; }
    .login-input {
        width: 100%; border: 1px solid #d1d5db; border-radius: 9px;
        padding: .6rem .75rem; font-size: .9rem; background: #fff; color: #0f172a;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .login-input::placeholder { color: #94a3b8; }
    .login-input:focus { outline: none; border-color: var(--pink); box-shadow: 0 0 0 3px rgba(168, 216, 234, .45); }
    .login-input.is-invalid { border-color: #dc2626; }
    .login-help { font-size: .72rem; color: #94a3b8; margin-top: .35rem; }
    .login-btn {
        width: 100%; display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
        border: 1px solid #0284c7; border-radius: 9px; padding: .65rem 1rem;
        background: var(--pink); color: #0f172a; font-weight: 600; font-size: .9rem; cursor: pointer;
        transition: background-color .15s ease, box-shadow .15s ease, transform .1s ease;
    }
    .login-btn:hover { box-shadow: 0 4px 14px -4px rgba(2, 132, 199, .35); }
    .login-btn:active { transform: translateY(1px); }
    .login-note { font-size: .78rem; color: #64748b; margin-top: 1.1rem; }
    .login-foot { text-align: center; font-size: .78rem; color: #94a3b8; margin-top: .9rem; }
</style>

<section class="login-wrap anim-fade-up">
    <div class="login-card">
        <div style="display:flex; align-items:center; gap:.75rem;">
            <span class="login-brand"><span class="iconify" data-icon="lucide:user-plus"></span></span>
            <div>
                <p class="login-kicker">Akun pengguna</p>
                <h1 class="login-title">Buat Akun Si MIA</h1>
            </div>
        </div>

        <p class="login-desc">Daftar dengan username dan password sendiri untuk mengajukan peminjaman alat.</p>

        <form method="POST" action="{{ route('register.store') }}" style="display:grid; gap:1rem;">
            @csrf

            <div class="login-field">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus
                       autocomplete="username" minlength="3" maxlength="30"
                       class="login-input @error('username') is-invalid @enderror" placeholder="mis. budi.siswa">
                <p class="login-help">3&ndash;30 karakter: huruf, angka, titik, garis bawah, atau minus.</p>
                @error('username')
                    <p class="field-error" style="margin-top:.35rem;">{{ $message }}</p>
                @enderror
            </div>

            <div class="login-field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required minlength="6"
                       autocomplete="new-password" class="login-input @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter">
                @error('password')
                    <p class="field-error" style="margin-top:.35rem;">{{ $message }}</p>
                @enderror
            </div>

            <div class="login-field">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="6"
                       autocomplete="new-password" class="login-input" placeholder="Ulangi password">
            </div>

            <button type="submit" class="login-btn">
                <span class="iconify" data-icon="lucide:user-plus"></span> DAFTAR
            </button>
        </form>

        <p class="login-note">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-extrabold underline text-[#0284c7]">Masuk di sini</a>.
        </p>
    </div>

    <p class="login-foot">Si MIA &mdash; Sistem Manajemen Inventaris Alat</p>
</section>
@endsection
