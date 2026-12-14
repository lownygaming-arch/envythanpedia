@extends('layouts.app')

@section('content')

<div class="checkout-preview-container">

    <div class="checkout-preview-card">

        {{-- HEADER CHECKOUT --}}
        <div class="checkout-header">

            <span class="checkout-step-label">
                {{ __('ORDER CONFIRMATION') }}
            </span>

            <h1>{{ __('Konfirmasi Pesanan') }}</h1>

            <p>
                {{ __('Periksa kembali detail pesanan kamu sebelum melanjutkan.') }}
            </p>

        </div>

        {{-- GAMBAR GAME --}}
        <div class="checkout-game-image">

            @if (!empty($order['game_image']) && file_exists(public_path($order['game_image'])))

                <img
                    src="{{ asset($order['game_image']) }}"
                    alt="{{ __('Artwork') }} {{ $order['game'] }}"
                    loading="eager"
                    decoding="async"
                >

            @else

                <div class="checkout-image-fallback">
                    {{ strtoupper(substr($order['game'], 0, 1)) }}
                </div>

            @endif

        </div>

        {{-- INFORMASI PESANAN --}}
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
                <span>{{ __('Harga Satuan') }}</span>
                <strong>
                    {{ session('country_code', 'id') === 'id' ? 'Rp' : config('regions.countries.' . session('country_code', 'id') . '.symbol', 'Rp') }}
                    {{ number_format($order['unit_price'], 0, ',', '.') }}
                </strong>
            </div>

            <div class="checkout-detail-row">
                <span>{{ __('Jumlah Pembelian') }}</span>
                <strong>{{ $order['quantity'] }}x</strong>
            </div>

            {{-- DATA AKUN DINAMIS --}}
            @if (!empty($order['account_data']))

                <div class="checkout-account-heading">
                    {{ __('Informasi Akun Game') }}
                </div>

                @foreach ($order['account_data'] as $key => $value)

                    <div class="checkout-detail-row">

                        <span>
                            {{ ucwords(str_replace('_', ' ', $key)) }}
                        </span>

                        <strong>
                            {{ $value }}
                        </strong>

                    </div>

                @endforeach

            @endif

            {{-- NOMOR WHATSAPP --}}
            <div class="checkout-detail-row">

                <span>{{ __('WhatsApp') }}</span>

                <strong>
                    {{ $order['customer_contact'] }}
                </strong>

            </div>

        </div>

        {{-- TOTAL PEMBAYARAN --}}
        <div class="checkout-total">

            <span>{{ __('Total Pembayaran') }}</span>

            <strong>
                {{ session('country_code', 'id') === 'id' ? 'Rp' : config('regions.countries.' . session('country_code', 'id') . '.symbol', 'Rp') }}
                {{ number_format($order['total_price'], 0, ',', '.') }}
            </strong>

        </div>

        {{-- TOMBOL AKSI --}}
        <div class="checkout-actions">

            <a
                href="{{ route('game.show', $order['game_slug']) }}"
                class="checkout-back-button"
            >
                {{ __('Kembali') }}
            </a>

            <a
                href="{{ route('checkout.payment') }}"
                class="checkout-confirm-button"
            >
                {{ __('Lanjut ke Pembayaran') }}
                <span>&rarr;</span>
            </a>

        </div>

        {{-- INFORMASI --}}
        <p class="checkout-notice">
            {{ __('Halaman ini masih berupa pratinjau pesanan. Pembayaran belum tersedia.') }}
        </p>

    </div>

</div>

@endsection