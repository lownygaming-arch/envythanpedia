@extends('layouts.app')

@section('content')

<div class="checkout-preview-container">
    <div class="checkout-preview-card">

        {{-- HEADER --}}
        <div class="checkout-header">
            <span class="checkout-step-label">
                {{ __('PAYMENT') }}
            </span>

            <h1>{{ __('Metode Pembayaran') }}</h1>

            <p>{{ __('Pilih metode pembayaran untuk menyelesaikan pesanan kamu.') }}</p>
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
                <span>{{ __('Kode Pesanan') }}</span>
                <strong>{{ $order['order_code'] }}</strong>
            </div>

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

            {{-- INFORMASI AKUN --}}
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

        </div>

        {{-- TOTAL PEMBAYARAN --}}
        <div class="checkout-total">
            <span>{{ __('Total Pembayaran') }}</span>

            <strong>
                {{ session('country_code', 'id') === 'id' ? 'Rp' : config('regions.countries.' . session('country_code', 'id') . '.symbol', 'Rp') }}
                {{ number_format($order['total_price'], 0, ',', '.') }}
            </strong>
        </div>

        {{-- FORM PEMBAYARAN --}}
        <form
            action="{{ route('checkout.process') }}"
            method="POST"
            id="paymentForm"
        >
            @csrf

            <h3 class="payment-title">
                {{ __('Pilih Metode Pembayaran') }}
            </h3>

            <div class="payment-options">

                {{-- QRIS --}}
                <label class="payment-option">
                    <input
                        type="radio"
                        name="payment_method"
                        value="QRIS"
                        {{ old('payment_method') == 'QRIS' ? 'checked' : '' }}
                        required
                    >

                    <div class="payment-option-content">
                        <span class="payment-option-name">QRIS</span>
                        <small>{{ __('Pembayaran simulasi melalui QRIS') }}</small>
                    </div>
                </label>

                {{-- BANK TRANSFER --}}
                <label class="payment-option">
                    <input
                        type="radio"
                        name="payment_method"
                        value="Bank Transfer"
                        {{ old('payment_method') == 'Bank Transfer' ? 'checked' : '' }}
                    >

                    <div class="payment-option-content">
                        <span class="payment-option-name">
                            {{ __('Transfer Bank') }}
                        </span>

                        <small>
                            {{ __('Pembayaran simulasi melalui transfer bank') }}
                        </small>
                    </div>
                </label>

                {{-- E-WALLET --}}
                <label class="payment-option">
                    <input
                        type="radio"
                        name="payment_method"
                        value="E-Wallet"
                        {{ old('payment_method') == 'E-Wallet' ? 'checked' : '' }}
                    >

                    <div class="payment-option-content">
                        <span class="payment-option-name">E-Wallet</span>

                        <small>
                            {{ __('Pembayaran simulasi melalui dompet digital') }}
                        </small>
                    </div>
                </label>

            </div>

            {{-- ERROR VALIDASI --}}
            @error('payment_method')
                <p class="payment-error">
                    {{ $message }}
                </p>
            @enderror

            {{-- TOMBOL BAYAR --}}
            <button
                type="submit"
                class="checkout-confirm-button"
                id="simulatePaymentButton"
                disabled
            >
                {{ __('Simulasi Pembayaran') }}
            </button>

        </form>

        {{-- CATATAN --}}
        <div class="checkout-notice">
            <strong>{{ __('Informasi:') }}</strong>

            {{ __('Pembayaran ini hanya berupa simulasi untuk demonstrasi website ENVYTHANPEDIA. Belum terhubung dengan payment gateway dan tidak memproses transaksi sungguhan.') }}
        </div>

        {{-- KEMBALI --}}
        <a
            href="{{ route('game.show', $order['game_slug']) }}"
            class="checkout-back-button"
        >
            {{ __('Kembali ke Game') }}
        </a>

    </div>
</div>

{{-- JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const paymentForm = document.getElementById('paymentForm');
    const paymentButton = document.getElementById('simulatePaymentButton');

    const paymentOptions = document.querySelectorAll(
        'input[name="payment_method"]'
    );

    // Aktifkan tombol jika metode pembayaran dipilih
    paymentOptions.forEach(function (option) {
        option.addEventListener('change', function () {
            paymentButton.disabled = false;
        });
    });

    // Konfirmasi sebelum mengirim pembayaran simulasi
    paymentForm.addEventListener('submit', function (event) {
        const selectedPayment = document.querySelector(
            'input[name="payment_method"]:checked'
        );

        if (!selectedPayment) {
            event.preventDefault();
            alert(@json(__('Silakan pilih metode pembayaran terlebih dahulu.')));
            return;
        }

        const confirmation = confirm(
            @json(__('Apakah kamu yakin ingin melanjutkan pembayaran simulasi?'))
        );

        if (!confirmation) {
            event.preventDefault();
        } else {
            paymentButton.disabled = true;
            paymentButton.textContent = @json(__('Memproses...'));
        }
    });
});
</script>

@endsection
