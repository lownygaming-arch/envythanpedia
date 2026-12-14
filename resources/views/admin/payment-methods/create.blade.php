@extends('layouts.admin')

@section('title', 'Tambah Metode Pembayaran')
@section('page-heading', 'Tambah Metode Pembayaran')

@section('content')

<style>
    .payment-form-container {
        width: 100%;
        max-width: 1050px;
        color: #eee;
        padding: 5px 0 25px;
    }

    .payment-form-card {
        background: #191919;
        border: 1px solid #383838;
        border-radius: 7px;
        padding: 25px;
    }

    .payment-form-title {
        margin-bottom: 25px;
        padding-bottom: 18px;
        border-bottom: 1px solid #333;
    }

    .payment-form-title h1 {
        font-size: 19px;
        font-weight: 600;
        margin-bottom: 7px;
        color: #f2f2f2;
    }

    .payment-form-title p {
        color: #999;
        font-size: 13px;
        margin: 0;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        color: #ddd;
    }

    .form-control {
        display: block;
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #414141;
        border-radius: 5px;
        background: #111;
        color: #eee;
        outline: none;
        font-size: 14px;
        box-sizing: border-box;
        transition: border-color .2s;
    }

    .form-control:focus {
        border-color: #c0c0c0;
    }

    .form-control option {
        background: #191919;
        color: #eee;
    }

    .form-error {
        display: block;
        color: #ed9999;
        font-size: 12px;
        margin-top: 6px;
    }

    .form-hint {
        display: block;
        color: #888;
        font-size: 12px;
        margin-top: 6px;
    }

    .form-checkbox {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 14px;
        color: #ddd;
        cursor: pointer;
    }

    .form-checkbox input {
        width: 16px;
        height: 16px;
        accent-color: #c0c0c0;
        cursor: pointer;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 27px;
        padding-top: 20px;
        border-top: 1px solid #333;
    }

    .btn-cancel,
    .btn-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 17px;
        border-radius: 5px;
        font-size: 13px;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-cancel {
        background: #252525;
        border: 1px solid #484848;
        color: #ddd;
    }

    .btn-cancel:hover {
        background: #333;
        color: #fff;
    }

    .btn-submit {
        background: #d0d0d0;
        border: 1px solid #d0d0d0;
        color: #111;
        font-weight: 600;
    }

    .btn-submit:hover {
        background: #fff;
    }

    @media (max-width: 600px) {
        .payment-form-card {
            padding: 18px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-cancel,
        .btn-submit {
            width: 100%;
        }
    }
</style>

<div class="payment-form-container">
    <div class="payment-form-card">

        <div class="payment-form-title">
            <h1>Tambah Metode Pembayaran</h1>
            <p>Masukkan informasi metode pembayaran yang akan digunakan di toko.</p>
        </div>

        <form action="{{ route('admin.payment-methods.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama Metode Pembayaran</label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    placeholder="Contoh: QRIS"
                    required
                >

                @error('name')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="provider_code">Kode Provider</label>

                <input
                    type="text"
                    name="provider_code"
                    id="provider_code"
                    class="form-control"
                    value="{{ old('provider_code') }}"
                    placeholder="Contoh: QRIS"
                    required
                >

                @error('provider_code')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="type">Tipe Pembayaran</label>

                <select name="type" id="type" class="form-control" required>
                    <option value="">-- Pilih Tipe --</option>

                    @foreach(['QRIS', 'Bank Transfer', 'E-Wallet', 'Virtual Account'] as $type)
                        <option value="{{ $type }}"
                            {{ old('type') == $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>

                @error('type')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="logo">Logo (Opsional)</label>

                <input
                    type="text"
                    name="logo"
                    id="logo"
                    class="form-control"
                    value="{{ old('logo') }}"
                    placeholder="Contoh: images/payment/qris.png"
                >

                <span class="form-hint">
                    Isi dengan lokasi file logo jika sudah tersedia.
                </span>

                @error('logo')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <input type="hidden" name="is_active" value="0">

                <label class="form-checkbox">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                    >
                    Aktifkan metode pembayaran
                </label>

                @error('is_active')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.payment-methods.index') }}" class="btn-cancel">
                    Kembali
                </a>

                <button type="submit" class="btn-submit">
                    Simpan Metode
                </button>
            </div>
        </form>

    </div>
</div>

@endsection
