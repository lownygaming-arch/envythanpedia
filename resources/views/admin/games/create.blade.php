@extends('layouts.admin')

@section('title', 'Tambah Game')
@section('page-heading', 'Tambah Game')

@section('content')

<style>
    .game-form-container {
        width: 100%;
        max-width: 1050px;
        color: #e8e8e8;
        padding: 15px 25px 30px;
        box-sizing: border-box;
    }

    /* HEADER */
    .form-page-heading {
        margin-bottom: 25px;
    }

    .form-eyebrow {
        color: #aaa;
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

    /* FORM CARD */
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

    /* SECTION */
    .section-title {
        color: #eee;
        font-size: 17px;
        font-weight: 600;
        margin: 30px 0 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid #383838;
    }

    .section-title:first-of-type {
        margin-top: 0;
    }

    /* INPUT */
    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        color: #ddd;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .form-control {
        display: block;
        width: 100%;
        padding: 13px 15px;
        background: #111;
        border: 1px solid #454545;
        border-radius: 5px;
        color: #f1f1f1;
        outline: none;
        font-size: 14px;
        font-family: inherit;
        box-sizing: border-box;
        transition: border-color .2s ease, background .2s ease;
    }

    .form-control:focus {
        border-color: #aaa;
        background: #151515;
    }

    .form-control::placeholder {
        color: #777;
    }

    .form-control option {
        background: #191919;
        color: #eee;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 120px;
        line-height: 1.7;
    }

    textarea.json-control {
        min-height: 190px;
        font-family: monospace;
        line-height: 1.7;
        font-size: 13px;
    }

    .form-help {
        display: block;
        color: #999;
        font-size: 13px;
        line-height: 1.6;
        margin-top: 8px;
    }

    /* STATUS */
    .form-status {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px 16px;
        background: #141414;
        border: 1px solid #3d3d3d;
        border-radius: 5px;
        transition: border-color .2s ease;
    }

    .form-status:has(input:checked) {
        border-color: #777;
    }

    .form-status input {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        accent-color: #c5c5c5;
        cursor: pointer;
    }

    .form-status label {
        margin: 0;
        color: #ddd;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
    }

    /* IMAGE PREVIEW */
    .image-preview {
        display: none;
        width: 145px;
        height: 145px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #555;
        margin-top: 15px;
        background: #111;
    }

    /* ALERT */
    .form-error {
        background: #3b2525;
        color: #e9a2a2;
        border: 1px solid #633737;
        padding: 15px 18px;
        border-radius: 5px;
        margin-bottom: 22px;
        font-size: 14px;
        line-height: 1.7;
    }

    .form-error strong {
        display: block;
        margin-bottom: 5px;
    }

    .form-error ul {
        margin: 5px 0 0;
        padding-left: 20px;
    }

    /* ACTIONS */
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
        border: 1px solid #dedede;
        background: #dedede;
        color: #171717;
        padding: 12px 23px;
        border-radius: 5px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
    }

    .btn-save:hover {
        background: #fff;
        border-color: #fff;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #292929;
        color: #ddd;
        padding: 12px 22px;
        border-radius: 5px;
        border: 1px solid #505050;
        font-size: 14px;
        text-decoration: none;
        transition: .2s ease;
    }

    .btn-back:hover {
        background: #414141;
        color: #fff;
        border-color: #888;
    }

    /* RESPONSIVE */
    @media(max-width: 650px) {
        .game-form-container {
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
        .btn-back {
            width: 100%;
            box-sizing: border-box;
            text-align: center;
        }
    }
</style>

<div class="game-form-container">

    {{-- HEADER --}}
    <div class="form-page-heading">
        <div class="form-eyebrow">ENVYTHANPEDIA / KATALOG GAME</div>
        <h2>Tambah Game Baru</h2>
        <p>Masukkan informasi game yang akan ditampilkan di ENVYTHANPEDIA.</p>
    </div>

    <div class="form-card">

        <p class="form-description">
            Lengkapi informasi berikut untuk menambahkan game ke dalam katalog.
        </p>

        {{-- VALIDATION ERROR --}}
        @if($errors->any())
            <div class="form-error">
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('admin.games.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            {{-- INFORMASI GAME --}}
            <h3 class="section-title">Informasi Game</h3>

            <div class="form-group">
                <label for="name">Nama Game *</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Mobile Legends"
                    maxlength="100"
                    required
                >
            </div>

            <div class="form-group">
                <label for="category">Kategori Game *</label>
                <select name="category" id="category" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>

                    @foreach(['MOBA', 'Battle Royale', 'RPG', 'FPS', 'Sandbox', 'Strategy', 'Lainnya'] as $category)
                        <option
                            value="{{ $category }}"
                            {{ old('category') == $category ? 'selected' : '' }}
                        >
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="initial">Inisial Game</label>
                <input
                    type="text"
                    name="initial"
                    id="initial"
                    class="form-control"
                    value="{{ old('initial') }}"
                    placeholder="Contoh: ML"
                    maxlength="10"
                >
                <small class="form-help">
                    Inisial singkat untuk identitas game.
                </small>
            </div>

            <div class="form-group">
                <label for="publisher">Publisher</label>
                <input
                    type="text"
                    name="publisher"
                    id="publisher"
                    class="form-control"
                    value="{{ old('publisher') }}"
                    placeholder="Contoh: Moonton"
                    maxlength="100"
                >
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Game</label>
                <textarea
                    name="description"
                    id="description"
                    class="form-control"
                    placeholder="Masukkan deskripsi singkat game..."
                >{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="image">Gambar Game</label>
                <input
                    type="file"
                    name="image"
                    id="image"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.webp"
                >
                <small class="form-help">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>

                <img
                    id="imagePreview"
                    class="image-preview"
                    alt="Preview gambar game"
                >
            </div>

            {{-- KONFIGURASI AKUN --}}
            <h3 class="section-title">Konfigurasi Akun Game</h3>

            <div class="form-group">
                <label for="account_fields">Format Input Akun (JSON)</label>
                <textarea
                    name="account_fields"
                    id="account_fields"
                    class="form-control json-control"
                    placeholder='[{"name":"user_id","label":"User ID","type":"text","required":true}]'
                >{{ old('account_fields', '[]') }}</textarea>

                <small class="form-help">
                    Masukkan konfigurasi JSON untuk data akun pelanggan.
                    Gunakan [] jika belum menentukan kolom akun.
                </small>
            </div>

            {{-- PENGATURAN TAMPILAN --}}
            <h3 class="section-title">Pengaturan Tampilan</h3>

            <div class="form-group">
                <label>Status Game</label>

                <div class="form-status">
                    <input type="hidden" name="is_active" value="0">

                    <input
                        type="checkbox"
                        name="is_active"
                        id="is_active"
                        value="1"
                        {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                    >

                    <label for="is_active">
                        Aktifkan game setelah disimpan
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label>Game Populer</label>

                <div class="form-status">
                    <input type="hidden" name="is_hot" value="0">

                    <input
                        type="checkbox"
                        name="is_hot"
                        id="is_hot"
                        value="1"
                        {{ old('is_hot') == '1' ? 'checked' : '' }}
                    >

                    <label for="is_hot">
                        Tandai sebagai game populer
                    </label>
                </div>
            </div>

            {{-- ACTIONS --}}
            <div class="form-actions">

                <a href="{{ route('admin.games.index') }}" class="btn-back">
                    Kembali
                </a>

                <button type="submit" class="btn-save">
                    Simpan Game
                </button>

            </div>

        </form>

    </div>

</div>

{{-- IMAGE PREVIEW --}}
<script>
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');

    let currentImageUrl = null;

    imageInput.addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (currentImageUrl) {
            URL.revokeObjectURL(currentImageUrl);
            currentImageUrl = null;
        }

        if (file) {
            currentImageUrl = URL.createObjectURL(file);
            imagePreview.src = currentImageUrl;
            imagePreview.style.display = 'block';
        } else {
            imagePreview.removeAttribute('src');
            imagePreview.style.display = 'none';
        }
    });
</script>

@endsection
