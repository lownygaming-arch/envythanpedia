@extends('layouts.admin')

@section('title', 'Tambah Artikel')

@section('page-heading')
    <div class="page-heading">
        <div>
            <span class="heading-eyebrow">MANAJEMEN KONTEN</span>
            <h1>Tambah Artikel</h1>
            <p>Buat artikel baru untuk ditampilkan di ENVYTHANPEDIA.</p>
        </div>

        <a href="{{ route('admin.articles.index') }}" class="btn-back">
            <span>←</span> Kembali
        </a>
    </div>
@endsection

@section('content')
<style>
    .article-create {
        width: 100%;
        padding: 5px 0 30px;
        color: #ededed;
    }

    .page-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 25px;
    }

    .heading-eyebrow {
        display: block;
        color: #999;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        margin-bottom: 7px;
    }

    .page-heading h1 {
        margin: 0;
        color: #f5f5f5;
        font-size: 22px;
        font-weight: 700;
    }

    .page-heading p {
        margin: 7px 0 0;
        color: #999;
        font-size: 13px;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border: 1px solid #414141;
        border-radius: 7px;
        color: #ddd;
        background: #191919;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-back:hover {
        background: #292929;
        color: #fff;
        border-color: #777;
    }

    .create-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 290px;
        gap: 20px;
        align-items: start;
    }

    .create-panel {
        background: #191919;
        border: 1px solid #353535;
        border-radius: 10px;
        overflow: hidden;
    }

    .panel-header {
        padding: 19px 22px;
        border-bottom: 1px solid #353535;
    }

    .panel-header h3 {
        margin: 0;
        color: #f0f0f0;
        font-size: 15px;
        font-weight: 700;
    }

    .panel-header p {
        margin: 6px 0 0;
        color: #999;
        font-size: 12px;
    }

    .panel-body {
        padding: 22px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        color: #ddd;
        font-size: 13px;
        font-weight: 600;
    }

    .required {
        color: #d2a0a0;
    }

    .form-control {
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #414141;
        border-radius: 6px;
        outline: none;
        background: #111;
        color: #eee;
        font-size: 13px;
        transition: border-color .2s, box-shadow .2s;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #aaa;
        box-shadow: 0 0 0 3px rgba(192, 192, 192, .08);
    }

    .form-control::placeholder {
        color: #696969;
    }

    textarea.form-control {
        min-height: auto;
        resize: vertical;
        line-height: 1.7;
    }

    select.form-control {
        cursor: pointer;
    }

    select.form-control option {
        background: #191919;
        color: #eee;
    }

    .form-hint {
        display: block;
        margin-top: 7px;
        color: #858585;
        font-size: 11px;
        line-height: 1.5;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .validation-alert {
        margin-bottom: 20px;
        padding: 14px 17px;
        border: 1px solid #704444;
        border-radius: 7px;
        background: #2b1d1d;
        color: #e5baba;
        font-size: 13px;
    }

    .validation-alert strong {
        display: block;
        margin-bottom: 7px;
    }

    .validation-alert ul {
        margin: 0;
        padding-left: 18px;
    }

    .validation-alert li {
        margin: 4px 0;
    }

    .publish-option {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px;
        border: 1px solid #3b3b3b;
        border-radius: 7px;
        background: #141414;
        cursor: pointer;
    }

    .publish-option input {
        width: 16px;
        height: 16px;
        margin-top: 2px;
        accent-color: #c0c0c0;
        cursor: pointer;
    }

    .publish-option strong {
        display: block;
        color: #e5e5e5;
        font-size: 13px;
    }

    .publish-option small {
        display: block;
        margin-top: 5px;
        color: #888;
        font-size: 11px;
        line-height: 1.5;
    }

    .image-preview {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        aspect-ratio: 16 / 9;
        margin-top: 12px;
        overflow: hidden;
        border: 1px dashed #484848;
        border-radius: 7px;
        background: #101010;
    }

    .image-preview img {
        display: none;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .preview-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 9px;
        color: #777;
        text-align: center;
        font-size: 12px;
    }

    .preview-placeholder span {
        font-size: 30px;
        opacity: .7;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid #353535;
    }

    .btn-cancel,
    .btn-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 10px 17px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-cancel {
        border: 1px solid #414141;
        background: #202020;
        color: #ccc;
    }

    .btn-cancel:hover {
        background: #303030;
        color: #fff;
    }

    .btn-submit {
        border: 1px solid #d0d0d0;
        background: #d0d0d0;
        color: #111;
    }

    .btn-submit:hover {
        background: #fff;
        border-color: #fff;
    }

    .sidebar-section {
        margin-bottom: 20px;
    }

    .sidebar-section:last-child {
        margin-bottom: 0;
    }

    .sidebar-section h4 {
        margin: 0 0 12px;
        color: #e5e5e5;
        font-size: 13px;
        font-weight: 700;
    }

    .sidebar-note {
        padding: 14px;
        border: 1px solid #383838;
        border-radius: 7px;
        background: #141414;
        color: #999;
        font-size: 12px;
        line-height: 1.7;
    }

    .sidebar-note strong {
        display: block;
        margin-bottom: 5px;
        color: #ddd;
        font-size: 12px;
    }

    .sidebar-list {
        margin: 0;
        padding-left: 17px;
        color: #999;
        font-size: 12px;
        line-height: 1.9;
    }

    @media (max-width: 1050px) {
        .create-layout {
            grid-template-columns: minmax(0, 1fr) 250px;
        }
    }

    @media (max-width: 850px) {
        .create-layout {
            grid-template-columns: 1fr;
        }

        .create-sidebar {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }
    }

    @media (max-width: 600px) {
        .page-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .panel-body {
            padding: 17px;
        }

        .create-sidebar {
            grid-template-columns: 1fr;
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

<div class="article-create">

    @if ($errors->any())
        <div class="validation-alert">
            <strong>Terjadi kesalahan saat menyimpan artikel:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.articles.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <div class="create-layout">

            <div class="create-main">

                <div class="create-panel">
                    <div class="panel-header">
                        <h3>Informasi Artikel</h3>
                        <p>Masukkan judul, alamat artikel, kategori, dan ringkasan.</p>
                    </div>

                    <div class="panel-body">

                        <div class="form-group">
                            <label class="form-label">
                                Judul Artikel <span class="required">*</span>
                            </label>
                            <input type="text"
                                   name="title"
                                   class="form-control"
                                   value="{{ old('title') }}"
                                   maxlength="200"
                                   placeholder="Masukkan judul artikel"
                                   required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Slug Artikel</label>
                            <input type="text"
                                   name="slug"
                                   class="form-control"
                                   value="{{ old('slug') }}"
                                   placeholder="contoh-judul-artikel">
                            <small class="form-hint">
                                Kosongkan jika ingin slug dibuat secara otomatis.
                            </small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Kategori <span class="required">*</span>
                            </label>
                            <select name="category" class="form-control" required>
                                <option value="">Pilih kategori artikel</option>

                                @php
                                    $categories = [
                                        'Mobile Legends',
                                        'Free Fire',
                                        'PUBG Mobile',
                                        'Genshin Impact',
                                        'Honor of Kings',
                                        'Call of Duty Mobile',
                                        'Arena of Valor',
                                        'Honkai Star Rail',
                                        'Valorant',
                                        'Roblox',
                                        'Wild Rift',
                                        'Clash of Clans',
                                        'Berita Game',
                                        'Update Game',
                                        'Tips & Tricks',
                                    ];
                                @endphp

                                @foreach ($categories as $category)
                                    <option value="{{ $category }}"
                                        {{ old('category') == $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Ringkasan Artikel</label>
                            <textarea name="excerpt"
                                      class="form-control"
                                      rows="3"
                                      maxlength="500"
                                      placeholder="Tuliskan ringkasan singkat artikel">{{ old('excerpt') }}</textarea>
                            <small class="form-hint">
                                Maksimal 500 karakter.
                            </small>
                        </div>

                    </div>
                </div>

                <div class="create-panel" style="margin-top: 20px;">
                    <div class="panel-header">
                        <h3>Konten Artikel</h3>
                        <p>Tuliskan isi artikel yang ingin dipublikasikan.</p>
                    </div>

                    <div class="panel-body">
                        <div class="form-group">
                            <label class="form-label">
                                Isi Artikel <span class="required">*</span>
                            </label>
                            <textarea name="content"
                                      class="form-control"
                                      rows="15"
                                      placeholder="Tuliskan isi artikel di sini..."
                                      required>{{ old('content') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="create-panel" style="margin-top: 20px;">
                    <div class="panel-header">
                        <h3>Sumber Referensi</h3>
                        <p>Tambahkan sumber informasi yang digunakan dalam artikel.</p>
                    </div>

                    <div class="panel-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Nama Sumber</label>
                                <input type="text"
                                       name="source_name"
                                       class="form-control"
                                       value="{{ old('source_name') }}"
                                       placeholder="Contoh: Website Resmi">
                            </div>

                            <div class="form-group">
                                <label class="form-label">URL Sumber</label>
                                <input type="url"
                                       name="source_url"
                                       class="form-control"
                                       value="{{ old('source_url') }}"
                                       placeholder="https://example.com">
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <aside class="create-sidebar">

                <div class="create-panel">
                    <div class="panel-header">
                        <h3>Publikasi</h3>
                        <p>Atur status dan jadwal penerbitan artikel.</p>
                    </div>

                    <div class="panel-body">

                        <div class="form-group">
                            <label class="form-label">Tanggal Publikasi</label>
                            <input type="datetime-local"
                                   name="published_at"
                                   class="form-control"
                                   value="{{ old('published_at') }}">
                            <small class="form-hint">
                                Isi jika ingin menentukan tanggal publikasi.
                            </small>
                        </div>

                        <div class="form-group">
                            <label class="publish-option">
                                <input type="checkbox"
                                       name="is_published"
                                       value="1"
                                       {{ old('is_published') ? 'checked' : '' }}>
                                <span>
                                    <strong>Terbitkan Artikel</strong>
                                    <small>
                                        Aktifkan agar artikel dapat ditampilkan kepada pengunjung.
                                    </small>
                                </span>
                            </label>
                        </div>

                    </div>
                </div>

                <div class="create-panel" style="margin-top: 18px;">
                    <div class="panel-header">
                        <h3>Gambar Artikel</h3>
                        <p>Tambahkan gambar utama untuk artikel.</p>
                    </div>

                    <div class="panel-body">
                        <div class="form-group">
                            <label class="form-label">Upload Gambar</label>
                            <input type="file"
                                   name="image"
                                   id="imageInput"
                                   class="form-control"
                                   accept=".jpeg,.jpg,.png,.webp">
                            <small class="form-hint">
                                Format JPEG, JPG, PNG, atau WEBP. Maksimal 2 MB.
                            </small>
                        </div>

                        <div class="image-preview">
                            <img id="imagePreview" src="" alt="Preview gambar artikel">

                            <div class="preview-placeholder" id="previewPlaceholder">
                                <span>▧</span>
                                <div>Preview gambar akan muncul di sini</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="create-panel" style="margin-top: 18px;">
                    <div class="panel-header">
                        <h3>Panduan Artikel</h3>
                    </div>

                    <div class="panel-body">
                        <div class="sidebar-section">
                            <div class="sidebar-note">
                                <strong>Judul Artikel</strong>
                                Gunakan judul yang jelas dan sesuai dengan isi artikel.
                            </div>
                        </div>

                        <div class="sidebar-section">
                            <div class="sidebar-note">
                                <strong>Gambar Artikel</strong>
                                Gunakan gambar yang relevan dengan topik dan memiliki kualitas baik.
                            </div>
                        </div>

                        <div class="sidebar-section">
                            <div class="sidebar-note">
                                <strong>Status Publikasi</strong>
                                Artikel dapat disimpan sebagai draft atau diterbitkan sesuai kebutuhan.
                            </div>
                        </div>
                    </div>
                </div>

            </aside>

        </div>

        <div class="form-actions">
            <a href="{{ route('admin.articles.index') }}" class="btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn-submit">
                Simpan Artikel
            </button>
        </div>

    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('imageInput');
        const imagePreview = document.getElementById('imagePreview');
        const previewPlaceholder = document.getElementById('previewPlaceholder');

        if (imageInput && imagePreview) {
            imageInput.addEventListener('change', function (event) {
                const file = event.target.files[0];

                if (file) {
                    const reader = new FileReader();

                    reader.onload = function (e) {
                        imagePreview.src = e.target.result;
                        imagePreview.style.display = 'block';

                        if (previewPlaceholder) {
                            previewPlaceholder.style.display = 'none';
                        }
                    };

                    reader.readAsDataURL(file);
                } else {
                    imagePreview.src = '';
                    imagePreview.style.display = 'none';

                    if (previewPlaceholder) {
                        previewPlaceholder.style.display = 'flex';
                    }
                }
            });
        }
    });
</script>
@endsection
