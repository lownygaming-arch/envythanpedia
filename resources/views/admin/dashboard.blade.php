    @extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard Overview')

@section('content')

<style>
    /* =====================================
       DASHBOARD WELCOME
    ===================================== */

    .dashboard-welcome {
        padding: 27px 29px;
        margin-bottom: 28px;
        background: linear-gradient(115deg, #202020, #111111);
        border: 1px solid #383838;
        border-radius: 9px;
    }

    .dashboard-welcome h1 {
        color: #fff;
        font-size: 27px;
        font-weight: 600;
        margin-bottom: 9px;
        line-height: 1.4;
    }

    .dashboard-welcome p {
        max-width: 750px;
        color: #b0b0b0;
        font-size: 14px;
        line-height: 1.8;
    }

    /* =====================================
       STATISTICS
    ===================================== */

    .dashboard-stat-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 28px;
    }

    .dashboard-stat {
        position: relative;
        min-width: 0;
        padding: 22px 21px;
        background: #121212;
        border: 1px solid #303030;
        border-radius: 8px;
        transition: border-color .2s, background .2s;
    }

    .dashboard-stat:hover {
        background: #171717;
        border-color: #555;
    }

    .dashboard-stat span {
        display: block;
        color: #aaa;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.6;
    }

    .dashboard-stat h2 {
        margin-top: 13px;
        color: #f1f1f1;
        font-size: 31px;
        font-weight: 600;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    /* =====================================
       REVENUE
    ===================================== */

    .dashboard-revenue {
        padding: 25px 27px;
        margin-bottom: 28px;
        background: #121212;
        border: 1px solid #383838;
        border-radius: 8px;
    }

    .dashboard-revenue-label {
        color: #aaa;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 10px;
    }

    .dashboard-revenue-amount {
        color: #ededed;
        font-size: 34px;
        font-weight: 600;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .dashboard-revenue-description {
        margin-top: 9px;
        color: #929292;
        font-size: 13px;
        line-height: 1.7;
    }

    /* =====================================
       LATEST ORDERS
    ===================================== */

    .dashboard-section {
        padding: 25px 26px;
        margin-bottom: 25px;
        background: #121212;
        border: 1px solid #303030;
        border-radius: 8px;
    }

    .dashboard-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 21px;
    }

    .dashboard-section-header h2 {
        color: #f5f5f5;
        font-size: 20px;
        font-weight: 600;
    }

    .dashboard-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .dashboard-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 680px;
    }

    .dashboard-table th {
        padding: 15px 14px;
        color: #bcbcbc;
        background: #191919;
        border-bottom: 1px solid #3a3a3a;
        font-size: 13px;
        font-weight: 600;
        text-align: left;
        white-space: nowrap;
    }

    .dashboard-table td {
        padding: 15px 14px;
        color: #dedede;
        border-bottom: 1px solid #292929;
        font-size: 14px;
        line-height: 1.6;
        white-space: nowrap;
    }

    .dashboard-table tbody tr {
        transition: background .2s;
    }

    .dashboard-table tbody tr:hover {
        background: #1a1a1a;
    }

    .dashboard-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* =====================================
       LINKS
    ===================================== */

    .dashboard-link {
        display: inline-block;
        color: #d0d0d0;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: color .2s;
    }

    .dashboard-link:hover {
        color: #fff;
        text-decoration: underline;
    }

    .dashboard-footer-link {
        display: inline-block;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #303030;
    }

    .dashboard-empty {
        padding: 25px 0;
        color: #aaa;
        font-size: 14px;
        line-height: 1.7;
    }

    /* =====================================
       RESPONSIVE
    ===================================== */

    @media (max-width: 1100px) {
        .dashboard-stat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .dashboard-welcome {
            padding: 22px;
        }

        .dashboard-welcome h1 {
            font-size: 23px;
        }

        .dashboard-stat-grid {
            gap: 12px;
        }

        .dashboard-stat {
            padding: 18px;
        }

        .dashboard-stat h2 {
            font-size: 27px;
        }

        .dashboard-revenue {
            padding: 22px;
        }

        .dashboard-revenue-amount {
            font-size: 27px;
        }

        .dashboard-section {
            padding: 20px 17px;
        }

        .dashboard-section-header h2 {
            font-size: 18px;
        }
    }

    @media (max-width: 420px) {
        .dashboard-stat-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-stat {
            padding: 19px;
        }

        .dashboard-stat h2 {
            font-size: 29px;
        }

        .dashboard-welcome h1 {
            font-size: 21px;
        }
    }
</style>

{{-- =====================================
     WELCOME
===================================== --}}

<div class="dashboard-welcome">

    <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>

    <p>
        Selamat datang di pusat pengelolaan ENVYTHANPEDIA.
        Pantau transaksi, pembayaran, dan aktivitas toko
        melalui dashboard administrator.
    </p>

</div>

{{-- =====================================
     STATISTICS
===================================== --}}

<div class="dashboard-stat-grid">

    <div class="dashboard-stat">
        <span>Total Pesanan</span>
        <h2>{{ number_format($totalOrders) }}</h2>
    </div>

    <div class="dashboard-stat">
        <span>Menunggu Verifikasi</span>
        <h2>{{ number_format($waitingVerification) }}</h2>
    </div>

    <div class="dashboard-stat">
        <span>Pembayaran Terverifikasi</span>
        <h2>{{ number_format($verifiedPayments) }}</h2>
    </div>

    <div class="dashboard-stat">
        <span>Pesanan Selesai</span>
        <h2>{{ number_format($completedOrders) }}</h2>
    </div>

</div>

{{-- =====================================
     REVENUE
===================================== --}}

<div class="dashboard-revenue">

    <div class="dashboard-revenue-label">
        Total Pendapatan Terverifikasi
    </div>

    <div class="dashboard-revenue-amount">
        Rp{{ number_format($totalRevenue, 0, ',', '.') }}
    </div>

    <p class="dashboard-revenue-description">
        Dihitung dari pesanan dengan status pembayaran paid.
    </p>

</div>

{{-- =====================================
     LATEST ORDERS
===================================== --}}

<div class="dashboard-section">

    <div class="dashboard-section-header">
        <h2>Pesanan Terbaru</h2>
    </div>

    @if ($latestOrders->isEmpty())

        <p class="dashboard-empty">
            Belum ada transaksi pelanggan.
        </p>

    @else

        <div class="dashboard-table-wrapper">

            <table class="dashboard-table">

                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>WhatsApp</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Pesanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($latestOrders as $order)

                        <tr>

                            <td>
                                {{ $order->invoice_number }}
                            </td>

                            <td>
                                {{ $order->customer_phone }}
                            </td>

                            <td>
                                Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ ucfirst($order->payment_status) }}
                            </td>

                            <td>
                                {{ ucfirst($order->fulfillment_status) }}
                            </td>

                            <td>
                                <a
                                    class="dashboard-link"
                                    href="{{ route('admin.orders.show', $order->id) }}"
                                >
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @endif

    <div class="dashboard-footer-link">

        <a
            href="{{ route('admin.orders.index') }}"
            class="dashboard-link"
        >
            Lihat Semua Pesanan →
        </a>

    </div>

</div>

@endsection