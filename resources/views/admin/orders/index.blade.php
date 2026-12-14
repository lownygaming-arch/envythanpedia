@extends('layouts.admin')

@section('title', 'Kelola Pesanan')
@section('page-heading', 'Kelola Pesanan')

@section('content')

<style>
    .orders-page {
        width: 100%;
        max-width: none;
        margin: 0;
        padding: 15px 25px 30px;
        color: #e8e8e8;
        box-sizing: border-box;
    }

    /* HEADER */
    .orders-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 28px;
        flex-wrap: wrap;
    }

    .orders-heading .eyebrow {
        color: #aaa;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 1.5px;
        margin-bottom: 9px;
    }

    .orders-heading h1 {
        font-size: 27px;
        font-weight: 700;
        color: #f5f5f5;
        margin: 0 0 9px;
    }

    .orders-heading p {
        color: #aaa;
        font-size: 14px;
        line-height: 1.6;
        margin: 0;
    }

    .orders-back {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 11px 16px;
        border: 1px solid #484848;
        border-radius: 6px;
        background: #242424;
        color: #e0e0e0;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: .2s ease;
    }

    .orders-back:hover {
        background: #333;
        border-color: #888;
        color: #fff;
    }

    /* SUMMARY */
    .orders-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .summary-card {
        position: relative;
        padding: 21px 23px;
        border: 1px solid #383838;
        border-radius: 8px;
        background: #191919;
        transition: border-color .2s ease, background .2s ease;
    }

    .summary-card:hover {
        background: #202020;
        border-color: #555;
    }

    .summary-label {
        display: block;
        color: #b5b5b5;
        font-size: 14px;
        margin-bottom: 13px;
    }

    .summary-value {
        display: block;
        color: #f1f1f1;
        font-size: 31px;
        font-weight: 700;
        line-height: 1.2;
    }

    .summary-note {
        display: block;
        color: #888;
        font-size: 12px;
        margin-top: 8px;
    }

    /* MAIN PANEL */
    .orders-panel {
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #383838;
        border-radius: 8px;
        background: #171717;
        overflow: hidden;
    }

    .orders-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 21px 23px;
        border-bottom: 1px solid #383838;
        gap: 12px;
    }

    .orders-panel-header h3 {
        margin: 0;
        color: #f0f0f0;
        font-size: 18px;
        font-weight: 600;
    }

    .orders-panel-header span {
        color: #aaa;
        font-size: 13px;
    }

    /* TABLE */
    .orders-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .orders-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    .orders-table th {
        padding: 16px 18px;
        background: #222;
        color: #c5c5c5;
        font-size: 13px;
        font-weight: 600;
        text-align: left;
        white-space: nowrap;
    }

    .orders-table td {
        padding: 17px 18px;
        border-bottom: 1px solid #303030;
        color: #dedede;
        font-size: 14px;
        white-space: nowrap;
    }

    .orders-table tbody tr {
        transition: background .2s ease;
    }

    .orders-table tbody tr:hover {
        background: #222;
    }

    .orders-table tbody tr:last-child td {
        border-bottom: none;
    }

    .invoice-number {
        color: #f0f0f0;
        font-weight: 600;
    }

    .order-total {
        color: #f1f1f1;
        font-weight: 600;
    }

    /* STATUS */
    .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-pending {
        background: #3a3020;
        color: #e8bd70;
    }

    .status-paid,
    .status-success {
        background: #20352a;
        color: #8bd0a5;
    }

    .status-failed,
    .status-cancelled {
        background: #3b2525;
        color: #e99a9a;
    }

    .status-processing {
        background: #25313d;
        color: #a4c6e9;
    }

    .status-default {
        background: #303030;
        color: #c8c8c8;
    }

    /* DETAIL BUTTON */
    .order-detail-btn {
        display: inline-block;
        padding: 8px 14px;
        border: 1px solid #666;
        border-radius: 5px;
        background: #303030;
        color: #f0f0f0;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s ease;
    }

    .order-detail-btn:hover {
        background: #454545;
        border-color: #aaa;
        color: #fff;
    }

    /* EMPTY STATE */
    .orders-empty {
        padding: 60px 20px;
        text-align: center;
    }

    .empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 62px;
        height: 62px;
        margin: 0 auto 18px;
        border: 1px solid #444;
        border-radius: 50%;
        background: #252525;
        color: #ccc;
        font-size: 26px;
    }

    .orders-empty h3 {
        margin: 0 0 10px;
        color: #ededed;
        font-size: 18px;
    }

    .orders-empty p {
        max-width: 420px;
        margin: 0 auto;
        color: #aaa;
        font-size: 14px;
        line-height: 1.7;
    }

    /* PAGINATION */
    .orders-pagination {
        padding: 17px 20px;
        border-top: 1px solid #383838;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .orders-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .orders-page {
            padding: 8px 0 20px;
        }

        .orders-heading {
            align-items: flex-start;
        }

        .orders-heading h1 {
            font-size: 24px;
        }

        .orders-summary {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .summary-card {
            padding: 19px 20px;
        }

        .orders-panel-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 18px;
        }

        .orders-table th,
        .orders-table td {
            padding: 14px;
        }
    }

    @media (max-width: 420px) {
        .orders-heading h1 {
            font-size: 22px;
        }

        .orders-back {
            font-size: 13px;
        }
    }
</style>

<div class="orders-page">

    {{-- HEADER --}}
    <div class="orders-heading">
        <div>
            <div class="eyebrow">ENVYTHANPEDIA / TRANSAKSI</div>
            <h1>Kelola Pesanan</h1>
            <p>Pantau dan kelola seluruh transaksi pelanggan.</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="orders-back">
            ← Kembali ke Dashboard
        </a>
    </div>

    {{-- RINGKASAN --}}
    <div class="orders-summary">

        <div class="summary-card">
            <span class="summary-label">Total Pesanan</span>
            <strong class="summary-value">{{ $orders->total() }}</strong>
            <span class="summary-note">Seluruh transaksi masuk</span>
        </div>

        <div class="summary-card">
            <span class="summary-label">Menunggu Pembayaran</span>
            <strong class="summary-value">
                {{ $orders->getCollection()->where('payment_status', 'pending')->count() }}
            </strong>
            <span class="summary-note">Pesanan pada halaman ini</span>
        </div>

        <div class="summary-card">
            <span class="summary-label">Pembayaran Terverifikasi</span>
            <strong class="summary-value">
                {{ $orders->getCollection()->where('payment_status', 'paid')->count() }}
            </strong>
            <span class="summary-note">Pesanan pada halaman ini</span>
        </div>

    </div>

    {{-- DAFTAR PESANAN --}}
    <div class="orders-panel">

        <div class="orders-panel-header">
            <h3>Daftar Transaksi</h3>
            <span>{{ $orders->total() }} pesanan ditemukan</span>
        </div>

        @if ($orders->isEmpty())

            <div class="orders-empty">
                <div class="empty-icon">▤</div>
                <h3>Belum Ada Pesanan</h3>
                <p>
                    Pesanan pelanggan yang masuk akan ditampilkan
                    di halaman ini. Silakan periksa kembali setelah
                    transaksi pertama dibuat.
                </p>
            </div>

        @else

            <div class="orders-table-wrapper">
                <table class="orders-table">

                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>WhatsApp</th>
                            <th>Total Pembayaran</th>
                            <th>Status Pembayaran</th>
                            <th>Status Pesanan</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="invoice-number">
                                    {{ $order->invoice_number }}
                                </td>

                                <td>
                                    {{ $order->customer_phone }}
                                </td>

                                <td class="order-total">
                                    Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>

                                <td>
                                    @php
                                        $paymentStatus = strtolower($order->payment_status ?? '');
                                    @endphp

                                    <span class="status-badge
                                        {{ $paymentStatus === 'paid' ? 'status-paid' :
                                        ($paymentStatus === 'pending' ? 'status-pending' :
                                        ($paymentStatus === 'failed' ? 'status-failed' : 'status-default')) }}">
                                        {{ ucfirst($order->payment_status ?? 'Belum diketahui') }}
                                    </span>
                                </td>

                                <td>
                                    @php
                                        $fulfillmentStatus = strtolower($order->fulfillment_status ?? '');
                                    @endphp

                                    <span class="status-badge
                                        {{ $fulfillmentStatus === 'success' ? 'status-success' :
                                        ($fulfillmentStatus === 'pending' ? 'status-pending' :
                                        (in_array($fulfillmentStatus, ['processing', 'process']) ? 'status-processing' :
                                        ($fulfillmentStatus === 'failed' ? 'status-failed' : 'status-default'))) }}">
                                        {{ ucfirst($order->fulfillment_status ?? 'Belum diketahui') }}
                                    </span>
                                </td>

                                <td>
                                    {{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                       class="order-detail-btn">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <div class="orders-pagination">
                {{ $orders->links('vendor.pagination.simple-admin') }}
            </div>

        @endif

    </div>

</div>

@endsection
