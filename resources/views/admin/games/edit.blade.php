@extends('layouts.admin')

@section('title', 'Edit Game')
@section('page-heading', 'Edit Game')

@section('content')

@php
    $categories = [
        'MOBA',
        'Battle Royale',
        'RPG',
        'FPS',
        'Sandbox',
        'Strategy',
        'Lainnya',
    ];

    $selectedCategory = old('category', $game->category ?? 'Lainnya');

    $accountFieldsJson = old(
        'account_fields',
        json_encode(
            $game->account_fields ?? [],
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        )
    );
@endphp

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

    /* INPUT */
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
        transition: border-color .2s ease, background .2s ease;
    }

    .form-control-custom:focus {
        border-color: #aaa;
        background: #151515;
    }

    .form-control-custom::placeholder {
        color: #777;
    }

    .form-control-custom option {
        background: #191919;
        color: #eee;
    }

    textarea.form-control-custom {
        min-height: 120px;
        resize: vertical;
        line-height: 1.7;
    }

    textarea.json-control {
        min-height: 190px;
        font-family: monospace;
        font-size: 13px;
        line-height: 1.7;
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

    /* CURRENT IMAGE */
    .current-image {
        display: inline-flex;
        flex-direction: column;
        align-items: flex-start;
        background: #141414;
        border: 1px solid #3d3d3d;
        border-radius: 6px;
        padding: 16px;
        margin-bottom: 18px;
    }

    .current-image .form-label {
        margin-bottom: 12px;
    }

    .image-preview {
        width: 145px;
        height: 145px;
        object-fit: cover;
        border-radius: 5px;
        border: 1px solid #555;
        background: #111;
    }

    #imagePreview {
        display: none;
        margin-top: 15px;
    }

    /* STATUS */
    .switch-group {
        display: flex;
        flex-direction: column;
        gap: 12px;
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
        transition: border-color .2s ease;
    }

    .switch-item:has(input[type="checkbox"]:checked) {
        border-color: #777;
    }

    .switch-item input[type="checkbox"] {
        accent-color: #c5c5c5;
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        cursor: pointer;
    }

    /* ACTIONS */
    .form-actions {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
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
        border-color: #fff;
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
        .btn-cancel {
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
        <h2>Edit Game</h2>
        <p>Perbarui informasi dan pengaturan game yang sudah tersedia.</p>
    </div>

    <div class="form-card">

        <p class="form-description">
            Lakukan perubahan pada informasi game di bawah ini.
        </p>

        <form
            action="{{ route('admin.games.update', $game->id) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            {{-- INFORMASI GAME --}}
            <h3 class="form-section-title">Informasi Game</h3>

            <div class="form-group">
                <label class="form-label" for="name">Nama Game</label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control-custom"
                    value="{{ old('name', $game->name) }}"
                    placeholder="Contoh: Mobile Legends"
                    required
                >

                @error('name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="category">Kategori Game</label>

                <select
                    name="category"
                    id="category"
                    class="form-control-custom"
                    required
                >
                    @foreach ($categories as $category)
                        <option
                            value="{{ $category }}"
                            {{ $selectedCategory === $category ? 'selected' : '' }}
                        >
                            {{ $category }}
                        </option>
                    @endforeach

                    @if (!in_array($selectedCategory, $categories))
                        <option value="{{ $selectedCategory }}" selected>
                            {{ $selectedCategory }}
                        </option>
                    @endif
                </select>

                @error('category')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="initial">Inisial Game</label>

                <input
                    type="text"
                    name="initial"
                    id="initial"
                    class="form-control-custom"
                    value="{{ old('initial', $game->initial) }}"
                    placeholder="Contoh: ML"
                    maxlength="10"
                >

                @error('initial')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="publisher">Publisher</label>

                <input
                    type="text"
                    name="publisher"
                    id="publisher"
                    class="form-control-custom"
                    value="{{ old('publisher', $game->publisher) }}"
                    placeholder="Contoh: Moonton"
                >

                @error('publisher')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Deskripsi Game</label>

                <textarea
                    name="description"
                    id="description"
                    class="form-control-custom"
                    rows="4"
                    placeholder="Masukkan deskripsi game..."
                >{{ old('description', $game->description) }}</textarea>

                @error('description')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- GAMBAR GAME --}}
            <h3 class="form-section-title">Gambar Game</h3>

            @if ($game->image)
                <div class="current-image">
                    <label class="form-label">Gambar Saat Ini</label>

                    <img
                        src="{{ asset('storage/' . $game->image) }}"
                        alt="{{ $game->name }}"
                        class="image-preview"
                    >
                </div>
            @endif

            <div class="form-group">
                <label class="form-label" for="image">Ganti Gambar Game</label>

                <input
                    type="file"
                    name="image"
                    id="image"
                    class="form-control-custom"
                    accept="image/jpeg,image/png,image/webp"
                >

                <div class="form-help">
                    Kosongkan jika tidak ingin mengganti gambar.
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </div>

                <img
                    id="imagePreview"
                    class="image-preview"
                    alt="Preview gambar baru"
                >

                @error('image')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- KONFIGURASI AKUN --}}
            <h3 class="form-section-title">Pengaturan Data Akun Game</h3>

            <div class="form-group">
                <label class="form-label" for="account_fields">
                    Account Fields (JSON)
                </label>

                <textarea
                    name="account_fields"
                    id="account_fields"
                    class="form-control-custom json-control"
                    rows="8"
                    placeholder='[{"name":"user_id","label":"User ID","type":"text"}]'
                >{{ $accountFieldsJson }}</textarea>

                <div class="form-help">
                    Gunakan format JSON berbentuk array. Nama field harus sesuai
                    dengan format yang digunakan oleh sistem checkout.
                </div>

                @error('account_fields')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- STATUS GAME --}}
            <h3 class="form-section-title">Status Game</h3>

            <div class="switch-group">

                <label class="switch-item">
                    <input
                        type="hidden"
                        name="is_active"
                        value="0"
                    >

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $game->is_active ? '1' : '0') == '1' ? 'checked' : '' }}
                    >

                    Game Aktif
                </label>

                <label class="switch-item">
                    <input
                        type="hidden"
                        name="is_hot"
                        value="0"
                    >

                    <input
                        type="checkbox"
                        name="is_hot"
                        value="1"
                        {{ old('is_hot', $game->is_hot ? '1' : '0') == '1' ? 'checked' : '' }}
                    >

                    Game Populer / Hot
                </label>

            </div>

            {{-- ACTIONS --}}
            <div class="form-actions">

                <a href="{{ route('admin.games.index') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-save">
                    Simpan Perubahan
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
