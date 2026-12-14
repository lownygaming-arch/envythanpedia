@extends('layouts.admin')

@section('title', 'Kelola Metode Pembayaran')
@section('page-heading', 'Kelola Metode Pembayaran')

@section('content')

<style>
    .payment-container {
        width: 100%;
        color: #eee;
        padding: 5px 0 25px;
    }

    .payment-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .payment-header h1 {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 6px;
        color: #f2f2f2;
    }

    .payment-header p {
        color: #999;
        font-size: 13px;
        margin: 0;
    }

    .payment-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        background: #d0d0d0;
        color: #111;
        text-decoration: none;
        border: 1px solid #d0d0d0;
        border-radius: 5px;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .payment-button:hover {
        background: #fff;
        color: #111;
    }

    .payment-card {
        background: #191919;
        border: 1px solid #383838;
        border-radius: 7px;
        overflow: hidden;
    }

    .payment-table {
        width: 100%;
        border-collapse: collapse;
    }

    .payment-table th {
        background: #242424;
        color: #cfcfcf;
        text-align: left;
        padding: 15px 14px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .payment-table td {
        padding: 14px;
        border-top: 1px solid #333;
        font-size: 13px;
        color: #ddd;
        vertical-align: middle;
    }

    .payment-table tbody tr {
        transition: background .2s;
    }

    .payment-table tbody tr:hover {
        background: #222;
    }

    .payment-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
    }

    .status-active {
        background: #20372b;
        color: #a4d7b5;
    }

    .status-inactive {
        background: #3a2626;
        color: #e5aaaa;
    }

    .payment-action {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    .payment-action form {
        margin: 0;
    }

    .payment-action a,
    .payment-action button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 10px;
        border-radius: 4px;
        border: 1px solid #484848;
        background: #292929;
        color: #eee;
        text-decoration: none;
        font-size: 12px;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
    }

    .payment-action a:hover,
    .payment-action button:hover {
        background: #3a3a3a;
        border-color: #777;
    }

    .payment-action .delete {
        border-color: #704040;
        color: #e9aaaa;
    }

    .payment-action .delete:hover {
        background: #492929;
    }

    .payment-alert {
        padding: 12px 14px;
        border-radius: 5px;
        margin-bottom: 16px;
        font-size: 13px;
    }

    .payment-success {
        background: #20372b;
        border: 1px solid #365b43;
        color: #a4d7b5;
    }

    .payment-error {
        background: #3a2626;
        border: 1px solid #704040;
        color: #e5aaaa;
    }

    .payment-empty {
        text-align: center;
        padding: 35px 15px !important;
        color: #999 !important;
    }

    @media (max-width: 700px) {
        .payment-card {
            overflow-x: auto;
        }

        .payment-table {
            min-width: 750px;
        }

        .payment-header {
            align-items: flex-start;
        }
    }
</style>

<div class="payment-container">

    <div class="payment-header">
        <div>
            <h1>Metode Pembayaran</h1>
            <p>Kelola metode pembayaran yang tersedia di toko ENVYTHANPEDIA.</p>
        </div>

        <a href="{{ route('admin.payment-methods.create') }}" class="payment-button">
            + Tambah Metode
        </a>
    </div>

    @if(session('success'))
        <div class="payment-alert payment-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="payment-alert payment-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="payment-card">
        <table class="payment-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Metode</th>
                    <th>Kode Provider</th>
                    <th>Tipe Pembayaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($paymentMethods as $method)
                    <tr>
                        <td>{{ $paymentMethods->firstItem() + $loop->index }}</td>

                        <td>{{ $method->name }}</td>

                        <td>{{ $method->provider_code }}</td>

                        <td>{{ $method->type }}</td>

                        <td>
                            @if($method->is_active)
                                <span class="payment-status status-active">
                                    Aktif
                                </span>
                            @else
                                <span class="payment-status status-inactive">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="payment-action">

                                <a href="{{ route('admin.payment-methods.edit', $method->id) }}">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.payment-methods.toggle-status', $method->id) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit">
                                        {{ $method->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <form
                                    action="{{ route('admin.payment-methods.destroy', $method->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus metode pembayaran ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="payment-empty">
                            Belum ada metode pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $paymentMethods->links('vendor.pagination.simple-admin') }}

</div>

@endsection
