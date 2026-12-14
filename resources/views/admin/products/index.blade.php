@extends('layouts.admin')

@section('title', 'Kelola Produk')
@section('page-heading', 'Kelola Produk Top-Up')

@section('content')

<style>
    .product-container {
        width: 100%;
        color: #e8e8e8;
    }

    .product-heading {
        margin-bottom: 25px;
    }

    .product-eyebrow {
        color: #999;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 1.5px;
        margin-bottom: 9px;
    }

    .product-heading h2 {
        color: #f5f5f5;
        font-size: 26px;
        margin: 0 0 8px;
    }

    .product-heading p {
        color: #aaa;
        font-size: 14px;
        margin: 0;
        line-height: 1.6;
    }

    .product-card {
        background: #191919;
        border: 1px solid #383838;
        border-radius: 8px;
        padding: 25px;
    }

    .product-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 25px;
    }

    .product-header h5 {
        color: #f5f5f5;
        font-size: 18px;
        font-weight: 600;
        margin: 0 0 7px;
    }

    .product-header p {
        color: #999;
        font-size: 14px;
        margin: 0;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #dedede;
        color: #171717;
        border: 1px solid #dedede;
        border-radius: 5px;
        padding: 12px 17px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s ease;
    }

    .btn-add:hover {
        background: #fff;
        color: #111;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .product-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .product-table th {
        background: #242424;
        color: #c8c8c8;
        padding: 15px 14px;
        font-size: 13px;
        font-weight: 600;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #414141;
    }

    .product-table td {
        padding: 17px 14px;
        color: #d0d0d0;
        font-size: 14px;
        border-bottom: 1px solid #333;
        vertical-align: middle;
    }

    .product-table tbody tr {
        transition: background .2s ease;
    }

    .product-table tbody tr:hover {
        background: #202020;
    }

    .product-name {
        color: #f2f2f2;
        font-weight: 600;
        font-size: 14px;
    }

    .product-game {
        color: #999;
        font-size: 13px;
        margin-top: 5px;
    }

    .product-price {
        color: #e0e0e0;
        font-weight: 600;
        white-space: nowrap;
    }

    .badge-category {
        display: inline-block;
        background: #303030;
        color: #ddd;
        border: 1px solid #454545;
        padding: 6px 10px;
        border-radius: 4px;
        font-size: 12px;
        white-space: nowrap;
    }

    .status-active,
    .status-inactive {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-active {
        color: #b8d7c3;
        background: #26352b;
        border: 1px solid #3d5945;
    }

    .status-inactive {
        color: #e2b6b6;
        background: #3b2929;
        border: 1px solid #614040;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    .action-group form {
        margin: 0;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid transparent;
        border-radius: 4px;
        padding: 8px 11px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
        white-space: nowrap;
    }

    .btn-edit {
        background: #303030;
        color: #e0e0e0;
        border-color: #555;
    }

    .btn-toggle {
        background: #39352c;
        color: #e4d3a9;
        border-color: #665b42;
    }

    .btn-delete {
        background: #3b2929;
        color: #e7b1b1;
        border-color: #654040;
    }

    .btn-action:hover {
        filter: brightness(1.25);
        color: #fff;
    }

    .alert-success-custom,
    .alert-error-custom {
        border-radius: 5px;
        padding: 14px 17px;
        margin-bottom: 20px;
        font-size: 14px;
        line-height: 1.6;
    }

    .alert-success-custom {
        background: #26352b;
        border: 1px solid #3d5945;
        color: #c1dfca;
    }

    .alert-error-custom {
        background: #3b2929;
        border: 1px solid #654040;
        color: #e8baba;
    }

    .empty-state {
        text-align: center;
        padding: 55px 15px;
    }

    .empty-state h6 {
        color: #eee;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .empty-state p {
        color: #999;
        font-size: 14px;
        margin: 0;
    }

    .pagination {
        margin-top: 25px;
    }

    @media(max-width: 650px) {
        .product-card {
            padding: 17px;
        }

        .product-heading h2 {
            font-size: 23px;
        }

        .product-header {
            align-items: flex-start;
        }

        .btn-add {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="product-container">

    <div class="product-heading">
        <div class="product-eyebrow">ENVYTHANPEDIA / MANAJEMEN PRODUK</div>
        <h2>Kelola Produk</h2>
        <p>Kelola nominal, harga, dan ketersediaan produk top-up setiap game.</p>
    </div>

    {{-- NOTIFIKASI --}}

    @if (session('success'))
        <div class="alert-success-custom">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert-error-custom">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error-custom">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="product-card">

        <div class="product-header">
            <div>
                <h5>Daftar Produk Top-Up</h5>
                <p>Informasi seluruh produk yang tersedia di katalog.</p>
            </div>

            <a href="{{ route('admin.products.create') }}" class="btn-add">
                <span>+</span> Tambah Produk
            </a>
        </div>

        <div class="table-responsive">

            <table class="product-table">

                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Produk</th>
                        <th>Game</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th width="22%">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($products as $product)

                        <tr>
                            <td>
                                {{ $products->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="product-name">
                                    {{ $product->name }}
                                </div>

                                <div class="product-game">
                                    SKU: {{ $product->sku }}
                                </div>
                            </td>

                            <td>
                                {{ $product->game->name ?? 'Game tidak tersedia' }}
                            </td>

                            <td>
                                <span class="badge-category">
                                    {{ $product->category ?: 'Umum' }}
                                </span>
                            </td>

                            <td>
                                <span class="product-price">
                                    Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                @if ($product->is_active)
                                    <span class="status-active">Aktif</span>
                                @else
                                    <span class="status-inactive">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="action-group">

                                    <a
                                        href="{{ route('admin.products.edit', $product->id) }}"
                                        class="btn-action btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.products.toggle-status', $product->id) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn-action btn-toggle">
                                            {{ $product->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form
                                        action="{{ route('admin.products.destroy', $product->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-action btn-delete">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <h6>Belum Ada Produk</h6>
                                    <p>Silakan tambahkan produk top-up pertama.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $products->links('vendor.pagination.simple-admin') }}

    </div>

</div>

@endsection
