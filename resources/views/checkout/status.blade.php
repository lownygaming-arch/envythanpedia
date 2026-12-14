    @extends('layouts.app')

@section('content')

<div class="checkout-preview-container">
    <div class="checkout-preview-card">

        {{-- HEADER --}}
        <div class="checkout-header">
            <span class="checkout-step-label">
                {{ __('ORDER STATUS') }}
            </span>

            <h1>{{ __('Status Pesanan') }}</h1>

            <p>{{ __('Berikut adalah informasi terbaru pesanan kamu.') }}</p>
        </div>

        {{-- STATUS PESANAN --}}
        @php
            $status = $order['status'] ?? 'Menunggu Pembayaran';

            $isSuccess = $status === 'Berhasil';

            $isWaitingVerification = $status === 'Menunggu Verifikasi Admin';

            $isWaitingFulfillment = $status === 'Pembayaran Terverifikasi - Menunggu Penyelesaian';

            $currencySymbol = session('country_code', 'id') === 'id'
                ? 'Rp'
                : config('regions.countries.' . session('country_code', 'id') . '.symbol', 'Rp');

            $translatedStatus = __($status);
        @endphp

        <div class="order-status-success">

            @if ($isSuccess)

                <div class="order-status-icon">✓</div>

                <h2>{{ __('Pesanan Berhasil') }}</h2>

                <p>
                    {{ __('Pembayaran telah diverifikasi dan pesanan telah diselesaikan.') }}
                </p>

            @elseif ($isWaitingFulfillment)

                <div class="order-status-icon">⌛</div>

                <h2>{{ __('Menunggu Penyelesaian') }}</h2>

                <p>
                    {{ __('Pembayaran sudah diverifikasi. Pesanan sedang diproses oleh admin.') }}
                </p>

            @elseif ($isWaitingVerification)

                <div class="order-status-icon">⌛</div>

                <h2>{{ __('Menunggu Verifikasi Admin') }}</h2>

                <p>
                    {{ __('Laporan pembayaran kamu telah diterima.') }}
                    {{ __('Admin akan memeriksa pembayaran sebelum pesanan diproses.') }}
                </p>

            @else

                <div class="order-status-icon">!</div>

                <h2>{{ __('Menunggu Pembayaran') }}</h2>

                <p>
                    {{ __('Silakan selesaikan pembayaran sesuai metode yang dipilih.') }}
                </p>

            @endif

            <span>{{ $translatedStatus }}</span>

        </div>

        {{-- KODE PESANAN --}}
        <div class="order-code-box">
            <span>{{ __('KODE PESANAN') }}</span>

            <strong>{{ $order['order_code'] }}</strong>
        </div>

        {{-- GAMBAR GAME --}}
        @if (!empty($order['game_image']))
            <div class="checkout-game-image">
                <img
                    src="{{ asset($order['game_image']) }}"
                    alt="{{ $order['game'] }}"
                >
            </div>
        @endif

        {{-- DETAIL PESANAN --}}
        <div class="checkout-detail">

            <div class="checkout-detail-row">
                <span>{{ __('Game') }}</span>
                <strong>{{ $order['game'] }}</strong>
            </div>

            <div class="checkout-detail-row">
                <span>{{ __('Produk') }}</span>
                <strong>{{ $order['product_name'] }}</strong>
            </div>

            <div class="checkout-detail-row">
                <span>{{ __('Jumlah') }}</span>
                <strong>{{ $order['quantity'] }}</strong>
            </div>

            <div class="checkout-detail-row">
                <span>{{ __('Harga Satuan') }}</span>
                <strong>
                    {{ $currencySymbol }}
                    {{ number_format($order['unit_price'], 0, ',', '.') }}
                </strong>
            </div>

            {{-- DATA AKUN GAME --}}
            @if (!empty($order['account_data']))
                <div class="checkout-account-heading">
                    {{ __('Informasi Akun Game') }}
                </div>

                @foreach ($order['account_data'] as $label => $value)
                    <div class="checkout-detail-row">
                        <span>
                            {{ ucwords(str_replace('_', ' ', $label)) }}
                        </span>

                        <strong>{{ $value }}</strong>
                    </div>
                @endforeach
            @endif

            {{-- NOMOR WHATSAPP --}}
            <div class="checkout-detail-row">
                <span>{{ __('Nomor WhatsApp') }}</span>
                <strong>{{ $order['customer_contact'] ?? '-' }}</strong>
            </div>

            {{-- METODE PEMBAYARAN --}}
            <div class="checkout-detail-row">
                <span>{{ __('Metode Pembayaran') }}</span>
                <strong>{{ __($order['payment_method'] ?? '-') }}</strong>
            </div>

            {{-- TANGGAL PEMESANAN --}}
            <div class="checkout-detail-row">
                <span>{{ __('Tanggal Pemesanan') }}</span>

                <strong>
                    {{ !empty($order['created_at'])
                        ? \Carbon\Carbon::parse($order['created_at'])->timezone('Asia/Jakarta')->format('d-m-Y H:i:s') . ' WIB'
                        : '-' }}
                </strong>
            </div>

            {{-- TANGGAL PELAPORAN PEMBAYARAN --}}
            <div class="checkout-detail-row">
                <span>{{ __('Waktu Laporan Pembayaran') }}</span>

                <strong>
                    {{ !empty($order['customer_confirmed_at'])
                        ? \Carbon\Carbon::parse($order['customer_confirmed_at'])->timezone('Asia/Jakarta')->format('d-m-Y H:i:s') . ' WIB'
                        : '-' }}
                </strong>
            </div>

        </div>

        {{-- TOTAL PEMBAYARAN --}}
        <div class="checkout-total">
            <span>{{ __('Total Pembayaran') }}</span>

            <strong>
                {{ $currencySymbol }}
                {{ number_format($order['total_price'], 0, ',', '.') }}
            </strong>
        </div>

        {{-- INFORMASI BERDASARKAN STATUS --}}
        <div class="checkout-notice">

            @if ($isSuccess)

                <strong>{{ __('Pesanan Selesai:') }}</strong>

                {{ __('Pesanan kamu telah berhasil diselesaikan.') }}

                {{ __('Invoice WhatsApp akan dikirim setelah integrasi WhatsApp Business API diaktifkan.') }}

            @elseif ($isWaitingFulfillment)

                <strong>{{ __('Pembayaran Terverifikasi:') }}</strong>

                {{ __('Admin telah mengonfirmasi pembayaran.') }}

                {{ __('Silakan menunggu proses penyelesaian pesanan.') }}

            @elseif ($isWaitingVerification)

                <strong>{{ __('Menunggu Pemeriksaan:') }}</strong>

                {{ __('Laporan pembayaran telah diterima.') }}

                {{ __('Status pembayaran belum dianggap lunas sampai admin melakukan verifikasi.') }}

            @else

                <strong>{{ __('Menunggu Pembayaran:') }}</strong>

                {{ __('Pesanan sudah dibuat dan belum dilaporkan pembayarannya.') }}

                {{ __('Silakan lanjutkan ke halaman pembayaran.') }}

            @endif

            <br><br>

            <strong>{{ __('Catatan:') }}</strong>

            {{ __('ENVYTHANPEDIA saat ini masih menggunakan alur demonstrasi.') }}

            {{ __('Pembayaran belum terhubung dengan penyedia pembayaran sungguhan.') }}

        </div>

        {{-- TOMBOL --}}
        <div class="order-status-actions">

            @if (!$isSuccess && !$isWaitingVerification && !$isWaitingFulfillment)

                <a
                    href="{{ route('checkout.payment') }}"
                    class="checkout-confirm-button"
                >
                    {{ __('Lanjutkan Pembayaran') }}
                </a>

            @endif

            <a
                href="{{ route('home') }}"
                class="checkout-confirm-button"
            >
                {{ __('Kembali ke Beranda') }}
            </a>

        </div>

    </div>
</div>

@endsection
