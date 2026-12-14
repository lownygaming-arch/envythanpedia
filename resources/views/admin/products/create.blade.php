@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('page-heading', 'Tambah Produk Top-Up')

@section('content')

<style>
    .product-form-container {
        width: 100%;
        max-width: 1050px;
        color: #e8e8e8;
        padding: 15px 25px 30px;
        box-sizing: border-box;
    }

    .form-page-heading {
        margin-bottom: 25px;
    }

    .form-eyebrow {
        color: #999;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 1.5px;
        margin-bottom: 9px;
    }

    .form-page-heading h2 {
        color: #f5f5f5;
        font-size: 26px;
        margin: 0 0 8px;
    }

    .form-page-heading p {
        color: #aaa;
        font-size: 14px;
        line-height: 1.6;
        margin: 0;
    }

    .form-card {
        background: #191919;
        border: 1px solid #383838;
        border-radius: 8px;
        padding: 27px;
    }

    .form-description {
        color: #aaa;
        font-size: 14px;
        line-height: 1.6;
        margin: 8px 0 25px;
    }

    .form-section-title {
        color: #eee;
        font-size: 17px;
        font-weight: 600;
        margin: 30px 0 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid #383838;
    }

    .form-section-title:first-of-type {
        margin-top: 0;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-label {
        display: block;
        color: #ddd;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .form-control-custom {
        display: block;
        width: 100%;
        background: #111;
        color: #f1f1f1;
        border: 1px solid #454545;
        border-radius: 5px;
        padding: 13px 15px;
        outline: none;
        font-size: 14px;
        font-family: inherit;
        box-sizing: border-box;
        transition: border-color .2s ease;
    }

    .form-control-custom:focus {
        border-color: #aaa;
    }

    .form-control-custom::placeholder {
        color: #777;
    }

    .form-control-custom option {
        background: #191919;
        color: #eee;
    }

    .form-help {
        display: block;
        color: #999;
        font-size: 13px;
        line-height: 1.6;
        margin-top: 8px;
    }

    .form-error {
        color: #e9a2a2;
        font-size: 13px;
        margin-top: 8px;
        line-height: 1.5;
    }

    .switch-item {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #141414;
        border: 1px solid #3d3d3d;
        border-radius: 5px;
        padding: 15px 16px;
        color: #ddd;
        font-size: 14px;
        cursor: pointer;
    }

    .switch-item input {
        accent-color: #ccc;
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }

    .alert-error-custom {
        background: #3b2929;
        border: 1px solid #654040;
        color: #e8baba;
        border-radius: 5px;
        padding: 14px 17px;
        margin-bottom: 20px;
        font-size: 14px;
        line-height: 1.6;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 32px;
        padding-top: 22px;
        border-top: 1px solid #383838;
        flex-wrap: wrap;
    }

    .btn-save {
        background: #dedede;
        color: #171717;
        border: 1px solid #dedede;
        border-radius: 5px;
        padding: 12px 23px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
    }

    .btn-save:hover {
        background: #fff;
    }

    .btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #292929;
        color: #ddd;
        border: 1px solid #505050;
        border-radius: 5px;
        padding: 12px 22px;
        font-size: 14px;
        text-decoration: none;
        transition: .2s ease;
    }

    .btn-cancel:hover {
        color: #fff;
        background: #414141;
    }

    @media(max-width: 650px) {
        .product-form-container {
            padding: 8px 0 20px;
        }

        .form-page-heading h2 {
            font-size: 23px;
        }

        .form-card {
            padding: 19px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-save,
        .btn-cancel {
            width: 100%;
            box-sizing: border-box;
            text-align: center;
        }
    }
</style>

<div class="product-form-container">

    <div class="form-page-heading">
        <div class="form-eyebrow">ENVYTHANPEDIA / MANAJEMEN PRODUK</div>
        <h2>Tambah Produk</h2>
        <p>Tambahkan nominal atau paket top-up baru ke dalam katalog game.</p>
    </div>

    <div class="form-card">

        <p class="form-description">
            Lengkapi informasi produk berikut untuk menambahkannya ke katalog.
        </p>

        @if ($errors->any())
            <div class="alert-error-custom">
                <strong>Periksa kembali data berikut:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('admin.products.store') }}"
            method="POST"
        >
            @csrf

            <h3 class="form-section-title">Informasi Produk</h3>

            <div class="form-group">
                <label class="form-label" for="game_id">Pilih Game</label>

                <select
                    name="game_id"
                    id="game_id"
                    class="form-control-custom"
                    required
                >
                    <option value="">-- Pilih Game --</option>

                    @foreach ($games as $game)
                        <option
                            value="{{ $game->id }}"
                            {{ old('game_id') == $game->id ? 'selected' : '' }}
                        >
                            {{ $game->name }}
                        </option>
                    @endforeach
                </select>

                @error('game_id')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="name">Nama Produk</label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control-custom"
                    value="{{ old('name') }}"
                    placeholder="Contoh: 86 Diamonds"
                    maxlength="150"
                    required
                >

                <div class="form-help">
                    Masukkan nama nominal atau paket top-up.
                </div>

                @error('name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="category">Kategori Produk</label>

                <input
                    type="text"
                    name="category"
                    id="category"
                    class="form-control-custom"
                    value="{{ old('category') }}"
                    placeholder="Contoh: Diamond, Weekly Pass, UC, Robux"
                    maxlength="100"
                >

                <div class="form-help">
                    Kategori digunakan untuk mengelompokkan produk pada halaman game.
                </div>

                @error('category')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <h3 class="form-section-title">Harga dan Kode Provider</h3>

            <div class="form-group">
                <label class="form-label" for="price">
                    Harga Produk (Rupiah)
                </label>

                <input
                    type="number"
                    name="price"
                    id="price"
                    class="form-control-custom"
                    value="{{ old('price') }}"
                    placeholder="Contoh: 15000"
                    min="1"
                    max="9999999999.99"
                    step="0.01"
                    required
                >

                <div class="form-help">
                    Masukkan harga jual produk dalam Rupiah.
                </div>

                @error('price')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="provider_product_code">
                    Kode Produk Provider
                </label>

                <input
                    type="text"
                    name="provider_product_code"
                    id="provider_product_code"
                    class="form-control-custom"
                    value="{{ old('provider_product_code') }}"
                    placeholder="Opsional, isi jika sudah memiliki kode provider"
                    maxlength="100"
                >

                <div class="form-help">
                    Kode ini digunakan untuk integrasi provider top-up apabila
                    nantinya sistem sudah terhubung dengan penyedia layanan.
                </div>

                @error('provider_product_code')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <h3 class="form-section-title">Status Produk</h3>

            <div class="form-group">

                <input
                    type="hidden"
                    name="is_active"
                    value="0"
                >

                <label class="switch-item">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                    >

                    Aktifkan produk setelah disimpan
                </label>

                @error('is_active')
                    <div class="form-error">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-actions">

                <a href="{{ route('admin.products.index') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-save">
                    Simpan Produk
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
