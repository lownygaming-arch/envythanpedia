@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('page-heading', 'Detail Pesanan')

@section('content')

<style>
    .order-detail-container {
        width: 100%;
        max-width: none;
        padding: 15px 25px 30px;
        color: #e8e8e8;
        box-sizing: border-box;
    }

    /* HEADER */
    .detail-page-heading {
        margin-bottom: 25px;
    }

    .detail-eyebrow {
        color: #aaa;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 1.5px;
        margin-bottom: 9px;
    }

    .detail-page-heading h1 {
        color: #f5f5f5;
        font-size: 27px;
        margin: 0 0 8px;
    }

    .detail-page-heading p {
        color: #aaa;
        font-size: 14px;
        margin: 0;
        line-height: 1.6;
    }

    /* CARD */
    .detail-card {
        background: #191919;
        border: 1px solid #383838;
        border-radius: 8px;
        margin-bottom: 22px;
        overflow: hidden;
    }

    .detail-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 21px 23px;
        border-bottom: 1px solid #383838;
    }

    .detail-card-header h3 {
        color: #f0f0f0;
        font-size: 18px;
        font-weight: 600;
        margin: 0 0 7px;
    }

    .detail-card-header p {
        color: #aaa;
        font-size: 14px;
        margin: 0;
    }

    .invoice-label {
        color: #eee;
        background: #292929;
        border: 1px solid #484848;
        border-radius: 5px;
        padding: 9px 13px;
        font-size: 13px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    /* DETAIL GRID */
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        padding: 8px 23px;
        column-gap: 35px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 9px;
        padding: 17px 0;
        border-bottom: 1px solid #303030;
        min-width: 0;
    }

    .detail-item span:first-child {
        color: #aaa;
        font-size: 14px;
    }

    .detail-item strong {
        color: #eee;
        font-size: 15px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .gold-text {
        color: #e5e5e5 !important;
    }

    /* STATUS */
    .status-badge {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        width: fit-content;
    }

    .status-success {
        background: #20352a;
        color: #8bd0a5;
    }

    .status-pending {
        background: #3a3020;
        color: #e8bd70;
    }

    .status-failed {
        background: #3b2525;
        color: #e99a9a;
    }

    .status-processing {
        background: #25313d;
        color: #a4c6e9;
    }

    .status-default {
        background: #303030;
        color: #ccc;
    }

    /* PRODUCT */
    .product-detail {
        padding-bottom: 15px;
        border-bottom: 1px solid #353535;
    }

    .product-detail:last-child {
        border-bottom: none;
    }

    .product-detail-heading {
        display: flex;
        align-items: center;
        padding: 19px 23px 5px;
        color: #ddd;
        font-size: 15px;
        font-weight: 600;
    }

    .product-detail .detail-grid {
        padding-top: 0;
    }

    .detail-empty {
        padding: 35px 20px;
        text-align: center;
        font-size: 14px;
        color: #aaa;
    }

    /* TOTAL */
    .detail-total-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 22px 24px;
        background: #191919;
        border: 1px solid #444;
        border-radius: 8px;
        margin-bottom: 22px;
    }

    .detail-total-card span {
        color: #bbb;
        font-size: 15px;
        font-weight: 500;
    }

    .detail-total-card strong {
        color: #f2f2f2;
        font-size: 26px;
        font-weight: 700;
    }

    /* ACTION */
    .detail-actions {
        display: flex;
        justify-content: flex-start;
    }

    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 17px;
        background: #292929;
        border: 1px solid #505050;
        color: #eee;
        border-radius: 5px;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: .2s ease;
    }

    .back-button:hover {
        background: #414141;
        border-color: #888;
        color: #fff;
    }

    /* RESPONSIVE */
    @media (max-width: 650px) {
        .order-detail-container {
            padding: 8px 0 20px;
        }

        .detail-page-heading h1 {
            font-size: 24px;
        }

        .detail-card-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 19px;
        }

        .detail-grid {
            grid-template-columns: 1fr;
            padding: 5px 19px;
        }

        .product-detail-heading {
            padding: 17px 19px 5px;
        }

        .detail-total-card {
            align-items: flex-start;
            flex-direction: column;
            padding: 20px;
        }

        .detail-total-card strong {
            font-size: 23px;
        }
    }
</style>

<div class="order-detail-container">

    {{-- HEADER --}}
    <div class="detail-page-heading">
        <div class="detail-eyebrow">ENVYTHANPEDIA / TRANSAKSI</div>
        <h1>Detail Pesanan</h1>
        <p>Informasi lengkap transaksi dan produk yang dibeli pelanggan.</p>
    </div>

    {{-- INFORMASI TRANSAKSI --}}
    <div class="detail-card">

        <div class="detail-card-header">
            <div>
                <h3>Informasi Transaksi</h3>
                <p>Informasi utama pesanan pelanggan.</p>
            </div>

            <span class="invoice-label">
                {{ $order->invoice_number }}
            </span>
        </div>

        <div class="detail-grid">

            <div class="detail-item">
                <span>Nomor Invoice</span>
                <strong>{{ $order->invoice_number }}</strong>
            </div>

            <div class="detail-item">
                <span>Nomor WhatsApp</span>
                <strong>{{ $order->customer_phone }}</strong>
            </div>

            <div class="detail-item">
                <span>Total Pembayaran</span>
                <strong class="gold-text">
                    Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                </strong>
            </div>

            <div class="detail-item">
                <span>Tanggal Transaksi</span>
                <strong>
                    {{ $order->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                </strong>
            </div>

            <div class="detail-item">
                <span>Status Pembayaran</span>
                @php
                    $paymentStatus = strtolower($order->payment_status ?? '');
                @endphp

                <strong>
                    <span class="status-badge
                        {{ $paymentStatus === 'paid' ? 'status-success' :
                        ($paymentStatus === 'pending' ? 'status-pending' :
                        (in_array($paymentStatus, ['failed', 'cancelled']) ? 'status-failed' : 'status-default')) }}">
                        {{ ucfirst($order->payment_status ?? 'Belum diketahui') }}
                    </span>
                </strong>
            </div>

            <div class="detail-item">
                <span>Status Pesanan</span>
                @php
                    $fulfillmentStatus = strtolower($order->fulfillment_status ?? '');
                @endphp

                <strong>
                    <span class="status-badge
                        {{ $fulfillmentStatus === 'success' ? 'status-success' :
                        ($fulfillmentStatus === 'pending' ? 'status-pending' :
                        (in_array($fulfillmentStatus, ['processing', 'process']) ? 'status-processing' :
                        (in_array($fulfillmentStatus, ['failed', 'cancelled']) ? 'status-failed' : 'status-default')) }}">
                        {{ ucfirst($order->fulfillment_status ?? 'Belum diketahui') }}
                    </span>
                </strong>
            </div>

        </div>

    </div>

    {{-- PRODUK PESANAN --}}
    <div class="detail-card">

        <div class="detail-card-header">
            <div>
                <h3>Produk Pesanan</h3>
                <p>Rincian game dan produk yang dibeli pelanggan.</p>
            </div>
        </div>

        @forelse ($order->details as $index => $detail)

            <div class="product-detail">

                <div class="product-detail-heading">
                    Produk {{ $index + 1 }}
                </div>

                <div class="detail-grid">

                    <div class="detail-item">
                        <span>Game</span>
                        <strong>{{ $detail->game_name }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Produk</span>
                        <strong>{{ $detail->product_name }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>ID Akun</span>
                        <strong>{{ $detail->game_user_id ?: '-' }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Server</span>
                        <strong>{{ $detail->server_id ?? '-' }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Jumlah</span>
                        <strong>{{ $detail->quantity }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Subtotal</span>
                        <strong class="gold-text">
                            Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                        </strong>
                    </div>

                </div>

            </div>

        @empty

            <div class="detail-empty">
                Belum ada rincian produk pada pesanan ini.
            </div>

        @endforelse

    </div>

    {{-- TOTAL --}}
    <div class="detail-total-card">
        <span>Total Pembayaran</span>

        <strong>
            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
        </strong>
    </div>

    {{-- TOMBOL KEMBALI --}}
    <div class="detail-actions">
        <a href="{{ route('admin.orders.index') }}" class="back-button">
            ← Kembali ke Pesanan
        </a>
    </div>

</div>

@endsection
