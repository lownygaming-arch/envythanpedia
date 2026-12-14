@extends('layouts.app')

@section('title', 'Daftar Akun - ENVYTHANPEDIA')

@push('styles')
<style>
    .auth-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 45px 20px;
        background:
            radial-gradient(ellipse at top, rgba(192, 192, 192, .09), transparent 45%),
            linear-gradient(135deg, #050505, #151515 55%, #242424);
        color: #f5f5f5;
        font-family: 'Poppins', sans-serif;
    }

    .auth-wrapper {
        width: 100%;
        max-width: 480px;
    }

    .auth-brand {
        text-align: center;
        margin-bottom: 28px;
    }

    .auth-brand a {
        color: #f5f5f5;
        text-decoration: none;
        font-size: 25px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    .auth-brand span {
        display: block;
        color: #999;
        font-size: 11px;
        letter-spacing: 3px;
        margin-top: 5px;
    }

    .auth-card {
        background: rgba(17, 17, 17, .94);
        border: 1px solid #383838;
        border-radius: 18px;
        padding: 38px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, .35);
    }

    .auth-heading {
        margin-bottom: 28px;
    }

    .auth-heading h1 {
        font-size: 25px;
        margin: 0 0 8px;
        font-weight: 700;
    }

    .auth-heading p {
        color: #999;
        font-size: 13px;
        margin: 0;
    }

    .auth-field {
        margin-bottom: 19px;
    }

    .auth-field label {
        display: block;
        color: #d0d0d0;
        font-size: 12px;
        font-weight: 500;
        margin-bottom: 9px;
    }

    .auth-field input {
        width: 100%;
        box-sizing: border-box;
        padding: 14px 15px;
        color: #f5f5f5;
        background: #0b0b0b;
        border: 1px solid #343434;
        border-radius: 9px;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        transition: .2s ease;
    }

    .auth-field input:focus {
        border-color: #c0c0c0;
        box-shadow: 0 0 0 3px rgba(192, 192, 192, .08);
    }

    .auth-field input::placeholder {
        color: #666;
    }

    .auth-error {
        color: #ff7777;
        font-size: 11px;
        margin-top: 7px;
    }

    .auth-submit {
        width: 100%;
        border: 0;
        border-radius: 9px;
        padding: 14px;
        margin-top: 5px;
        background: linear-gradient(135deg, #e0e0e0, #999);
        color: #101010;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
    }

    .auth-submit:hover {
        background: #fff;
        transform: translateY(-2px);
    }

    .auth-switch {
        text-align: center;
        margin-top: 24px;
        color: #999;
        font-size: 12px;
    }

    .auth-switch a,
    .auth-back {
        color: #e0e0e0;
        text-decoration: none;
        font-weight: 600;
    }

    .auth-switch a:hover,
    .auth-back:hover {
        color: #fff;
    }

    .auth-back {
        display: block;
        text-align: center;
        margin-top: 20px;
        font-size: 12px;
    }

    .auth-alert {
        background: rgba(150, 45, 45, .12);
        border: 1px solid rgba(255, 100, 100, .25);
        color: #ff9999;
        border-radius: 8px;
        padding: 12px 14px;
        margin-bottom: 20px;
        font-size: 12px;
    }

    @media (max-width: 520px) {
        .auth-card {
            padding: 28px 22px;
        }
    }
</style>
@endpush

@section('content')
<div class="auth-page">
    <div class="auth-wrapper">

        <div class="auth-brand">
            <a href="{{ route('home') }}">ENVYTHANPEDIA</a>
            <span>YOUR DIGITAL GAMING DESTINATION</span>
        </div>

        <div class="auth-card">
            <div class="auth-heading">
                <h1>Buat Akun</h1>
                <p>Daftar untuk menikmati pengalaman gaming yang lebih mudah.</p>
            </div>

            @if ($errors->any())
                <div class="auth-alert">
                    Terdapat kesalahan pada data yang kamu masukkan. Silakan periksa kembali.
                </div>
            @endif

            <form action="{{ route('customer.register.process') }}" method="POST">
                @csrf

                <div class="auth-field">
                    <label for="name">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        maxlength="255"
                        required
                        autocomplete="name"
                    >
                    @error('name')
                        <div class="auth-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="email">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        required
                        autocomplete="email"
                    >
                    @error('email')
                        <div class="auth-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="phone">Nomor HP <span style="color:#777;">(Opsional)</span></label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="Masukkan nomor HP"
                        maxlength="20"
                        autocomplete="tel"
                    >
                    @error('phone')
                        <div class="auth-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        required
                        autocomplete="new-password"
                    >
                    @error('password')
                        <div class="auth-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Masukkan ulang password"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="auth-submit">
                    DAFTAR SEKARANG
                </button>
            </form>

            <div class="auth-switch">
                Sudah punya akun?
                <a href="{{ route('customer.login') }}">Masuk di sini</a>
            </div>
        </div>

        <a href="{{ route('home') }}" class="auth-back">
            ← Kembali ke halaman utama
        </a>

    </div>
</div>
@endsection
