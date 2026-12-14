@extends('layouts.admin')

@section('title', 'Kelola Artikel')
@section('page-heading', 'Kelola Artikel')

@section('content')

<div class="article-admin-page">

    <div class="page-header">
        <div class="header-info">
            <span class="page-label">CONTENT MANAGEMENT</span>
            <h1>Artikel Game</h1>
            <p>Kelola berita dan informasi game ENVYTHANPEDIA.</p>
        </div>

        <a href="{{ route('admin.articles.create') }}" class="btn-add">
            <span>+</span>
            Tambah Artikel
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="article-summary">
        <div>
            <span class="summary-label">TOTAL ARTIKEL</span>
            <strong>{{ $articles->total() }}</strong>
        </div>

        <div class="summary-icon">
            <i class="fas fa-newspaper"></i>
        </div>
    </div>

    <div class="article-table-wrapper">

        <div class="table-heading">
            <div>
                <h2>Daftar Artikel</h2>
                <p>Seluruh artikel yang tersimpan di sistem.</p>
            </div>
        </div>

        <div class="table-scroll">
            <table class="article-table">

                <thead>
                    <tr>
                        <th>ARTIKEL</th>
                        <th>KATEGORI</th>
                        <th>STATUS</th>
                        <th>PUBLIKASI</th>
                        <th class="text-right">AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($articles as $article)
                        <tr>
                            <td>
                                <div class="article-identity">

                                    <div class="article-thumb">
                                        @if($article->image)
                                            <img
                                                src="{{ asset('storage/' . $article->image) }}"
                                                alt="{{ $article->title }}"
                                            >
                                        @else
                                            <i class="fas fa-image"></i>
                                        @endif
                                    </div>

                                    <div class="article-title">
                                        <strong>{{ $article->title }}</strong>
                                        <span>{{ $article->slug }}</span>
                                    </div>

                                </div>
                            </td>

                            <td>
                                <span class="category-label">
                                    {{ $article->category }}
                                </span>
                            </td>

                            <td>
                                @if($article->is_published &&
                                    $article->published_at &&
                                    $article->published_at->lte(now()))

                                    <span class="status published">
                                        <span></span>
                                        Terbit
                                    </span>

                                @elseif($article->is_published)

                                    <span class="status scheduled">
                                        <span></span>
                                        Terjadwal
                                    </span>

                                @else

                                    <span class="status draft">
                                        <span></span>
                                        Draft
                                    </span>

                                @endif
                            </td>

                            <td>
                                <span class="publish-date">
                                    {{ $article->published_at
                                        ? $article->published_at->format('d M Y')
                                        : '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="article-actions">

                                    <a
                                        href="{{ route('admin.articles.edit', $article->id) }}"
                                        class="action-edit"
                                        title="Edit artikel"
                                    >
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    @if($article->is_published &&
                                        $article->published_at &&
                                        $article->published_at->lte(now()))

                                        <a
                                            href="{{ route('articles.show', $article->slug) }}"
                                            target="_blank"
                                            class="action-view"
                                            title="Lihat artikel"
                                        >
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>

                                    @endif

                                    <form
                                        action="{{ route('admin.articles.destroy', $article->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus artikel ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-delete"
                                            title="Hapus artikel"
                                        >
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-articles">
                                    <i class="fas fa-newspaper"></i>
                                    <h3>Belum Ada Artikel</h3>
                                    <p>Mulai tambahkan berita atau artikel game pertama kamu.</p>

                                    <a href="{{ route('admin.articles.create') }}">
                                        Tambah Artikel Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if($articles->hasPages())
            <div class="pagination-wrapper">
                {{ $articles->links('vendor.pagination.simple-admin') }}
            </div>
        @endif

    </div>

</div>

<style>
.article-admin-page {
    width: 100%;
    color: #f5f5f5;
    padding: 5px 0 25px;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.page-label {
    color: #999;
    font-size: 11px;
    letter-spacing: 2px;
}

.header-info h1 {
    margin: 8px 0;
    font-size: 21px;
    font-weight: 600;
    color: #f2f2f2;
}

.header-info p {
    margin: 0;
    color: #999;
    font-size: 13px;
}

.btn-add {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 10px 16px;
    border: 1px solid #d0d0d0;
    border-radius: 5px;
    background: #d0d0d0;
    color: #111;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: .2s;
}

.btn-add:hover {
    background: #fff;
    border-color: #fff;
    color: #111;
}

.btn-add span {
    font-size: 19px;
    line-height: 12px;
}

.article-summary {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 250px;
    max-width: 100%;
    box-sizing: border-box;
    padding: 18px 20px;
    margin-bottom: 22px;
    background: #191919;
    border: 1px solid #383838;
    border-radius: 7px;
}

.summary-label {
    display: block;
    color: #999;
    font-size: 11px;
    letter-spacing: 1.3px;
    margin-bottom: 9px;
}

.article-summary strong {
    display: block;
    color: #f2f2f2;
    font-size: 25px;
    font-weight: 600;
}

.summary-icon {
    width: 42px;
    height: 42px;
    display: grid;
    place-items: center;
    color: #ccc;
    background: #252525;
    border: 1px solid #383838;
    border-radius: 6px;
    font-size: 17px;
}

.article-table-wrapper {
    width: 100%;
    background: #191919;
    border: 1px solid #383838;
    border-radius: 7px;
    overflow: hidden;
}

.table-heading {
    padding: 20px;
    border-bottom: 1px solid #333;
}

.table-heading h2 {
    margin: 0 0 6px;
    color: #eee;
    font-size: 16px;
    font-weight: 600;
}

.table-heading p {
    margin: 0;
    color: #999;
    font-size: 12px;
}

.table-scroll {
    width: 100%;
    overflow-x: auto;
}

.article-table {
    width: 100%;
    min-width: 760px;
    border-collapse: collapse;
}

.article-table th {
    padding: 14px 17px;
    background: #222;
    color: #c9c9c9;
    font-size: 12px;
    font-weight: 600;
    text-align: left;
    white-space: nowrap;
}

.article-table td {
    padding: 15px 17px;
    border-top: 1px solid #333;
    color: #ddd;
    font-size: 13px;
    vertical-align: middle;
}

.article-table tbody tr {
    transition: background .2s;
}

.article-table tbody tr:hover {
    background: #222;
}

.article-identity {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 240px;
}

.article-thumb {
    width: 62px;
    height: 48px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    overflow: hidden;
    background: #252525;
    border: 1px solid #383838;
    border-radius: 5px;
    color: #888;
    font-size: 17px;
}

.article-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.article-title {
    min-width: 0;
}

.article-title strong {
    display: block;
    max-width: 270px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    color: #eee;
    font-size: 13px;
    font-weight: 600;
}

.article-title span {
    display: block;
    max-width: 270px;
    margin-top: 5px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    color: #888;
    font-size: 11px;
}

.category-label {
    display: inline-block;
    color: #ccc;
    font-size: 12px;
}

.status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 9px;
    border-radius: 4px;
    font-size: 12px;
    white-space: nowrap;
}

.status > span {
    width: 6px;
    height: 6px;
    flex-shrink: 0;
    border-radius: 50%;
    background: currentColor;
}

.published {
    background: #25342b;
    color: #a8d4b5;
}

.draft {
    background: #302b22;
    color: #d6bd88;
}

.scheduled {
    background: #252d32;
    color: #a9c2ce;
}

.publish-date {
    color: #bbb;
    font-size: 12px;
    white-space: nowrap;
}

.article-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 7px;
}

.article-actions form {
    margin: 0;
}

.article-actions a,
.article-actions button {
    width: 33px;
    height: 33px;
    display: grid;
    place-items: center;
    border: 1px solid #414141;
    border-radius: 5px;
    background: #252525;
    color: #ccc;
    font-size: 12px;
    text-decoration: none;
    cursor: pointer;
    transition: .2s;
}

.article-actions .action-edit:hover,
.article-actions .action-view:hover {
    background: #383838;
    border-color: #777;
    color: #fff;
}

.article-actions .action-delete:hover {
    background: #422626;
    border-color: #814545;
    color: #e9a0a0;
}

.text-right {
    text-align: right !important;
}

.empty-articles {
    padding: 50px 20px;
    text-align: center;
}

.empty-articles > i {
    color: #888;
    font-size: 30px;
}

.empty-articles h3 {
    margin: 15px 0 7px;
    color: #eee;
    font-size: 16px;
}

.empty-articles p {
    margin: 0;
    color: #999;
    font-size: 13px;
}

.empty-articles a {
    display: inline-block;
    margin-top: 15px;
    color: #ddd;
    font-size: 13px;
    text-decoration: none;
}

.empty-articles a:hover {
    color: #fff;
    text-decoration: underline;
}

.pagination-wrapper {
    padding: 17px 20px;
    border-top: 1px solid #333;
}

.alert-success,
.alert-error {
    padding: 12px 15px;
    margin-bottom: 17px;
    border-radius: 5px;
    font-size: 13px;
}

.alert-success {
    background: #202d25;
    border: 1px solid #3d5945;
    color: #b4d9bd;
}

.alert-error {
    background: #302020;
    border: 1px solid #704040;
    color: #e5aaaa;
}

@media(max-width: 650px) {
    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .article-summary {
        width: 100%;
    }

    .table-heading {
        padding: 17px;
    }
}
</style>

@endsection
