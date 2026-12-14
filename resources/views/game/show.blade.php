@extends('layouts.app')

@section('content')

<section class="game-detail">
    <div class="game-detail-container">

        {{-- TOMBOL KEMBALI --}}
        <a href="{{ route('home') }}" class="back-home">
            <span class="back-home-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
            </span>

            <span class="back-home-text">
                <strong>{{ __('Kembali ke Beranda') }}</strong>
            </span>

            <span class="back-home-arrow">↗</span>
        </a>

        {{-- INFORMASI GAME --}}
        <div class="game-detail-card">

            {{-- GAMBAR GAME --}}
            <div class="game-detail-image">
                @if (!empty($game['image']) && file_exists(public_path($game['image'])))
                    <img
                        src="{{ asset($game['image']) }}"
                        alt="Artwork {{ $game['name'] }}"
                        class="game-artwork"
                        loading="eager"
                        decoding="async"
                    >
                @else
                    <span class="game-image-fallback">
                        {{ $game['initial'] ?? strtoupper(substr($game['name'], 0, 1)) }}
                    </span>
                @endif
            </div>

            {{-- INFORMASI GAME --}}
            <div class="game-detail-info">
                <span class="game-detail-category">
                    {{ $game['category'] }}
                </span>

                <h1>{{ $game['name'] }}</h1>

                <p class="game-publisher">
                    {{ __('Publisher:') }} {{ $game['publisher'] }}
                </p>

                <p class="game-description">
                    {{ $game['description'] }}
                </p>
            </div>
        </div>

        {{-- PEMISAH KATEGORI PRODUK --}}
        @php
            $membershipCategories = collect($game['product_categories'])
                ->filter(function ($category) {
                    return str_contains(strtolower($category['name']), 'membership')
                        || str_contains(strtolower($category['name']), 'pass');
                });

            $diamondCategories = collect($game['product_categories'])
                ->reject(function ($category) {
                    return str_contains(strtolower($category['name']), 'membership')
                        || str_contains(strtolower($category['name']), 'pass');
                });
        @endphp

        {{-- =================================
             01. DATA AKUN GAME
        ================================== --}}
        <div class="game-account-section" id="gameAccountSection">
            <div class="nominal-heading">
                <span class="step-number">01</span>

                <div>
                    <h2>{{ __('Masukkan Data Akun') }}</h2>
                    <p>
                        {{ __('Masukkan informasi akun') }}
                        {{ $game['name'] }}
                        {{ __('dengan benar.') }}
                    </p>
                </div>
            </div>

            <div class="game-account-form">

                {{-- INPUT AKUN DINAMIS --}}
                @foreach ($game['account_fields'] as $field)
                    <div class="form-group">
                        <label for="account_{{ $field['name'] }}">
                            {{ __($field['label']) }}

                            @if ($field['required'])
                                <span class="required-mark">*</span>
                            @endif
                        </label>

                        @if (($field['type'] ?? 'text') === 'select')
                            <select
                                id="account_{{ $field['name'] }}"
                                name="{{ $field['name'] }}"
                                form="checkoutForm"
                                class="account-dynamic-input"
                                data-account-field="{{ $field['name'] }}"
                                @if ($field['required']) required @endif
                            >
                                <option value="">
                                    {{ __($field['placeholder']) }}
                                </option>

                                @foreach ($field['options'] as $option)
                                    <option value="{{ $option }}">
                                        {{ $option }}
                                    </option>
                                @endforeach
                            </select>
                        @else
                            <input
                                type="text"
                                id="account_{{ $field['name'] }}"
                                name="{{ $field['name'] }}"
                                form="checkoutForm"
                                class="account-dynamic-input"
                                data-account-field="{{ $field['name'] }}"
                                placeholder="{{ __($field['placeholder']) }}"
                                autocomplete="off"
                                @if ($field['required']) required @endif
                            >
                        @endif
                    </div>
                @endforeach

                {{-- NOMOR WHATSAPP --}}
                <div class="form-group">
                    <label for="customerContact">
                        {{ __('Nomor WhatsApp') }}
                        <span class="required-mark">*</span>
                    </label>

                    <input
                        type="tel"
                        id="customerContact"
                        name="customer_contact"
                        form="checkoutForm"
                        placeholder="{{ __('Contoh: 081234567890') }}"
                        inputmode="numeric"
                        autocomplete="tel"
                        pattern="[0-9]{10,15}"
                        maxlength="15"
                        required
                    >
                </div>
            </div>

            <div class="account-warning">
                <span>ⓘ</span>
                {{ __('Pastikan informasi akun sudah benar.') }}
                {{ __('Jangan pernah memasukkan password akun game.') }}
            </div>
        </div>

        {{-- =================================
             02. PILIH MEMBERSHIP
        ================================== --}}
        @if ($membershipCategories->isNotEmpty())
            <div class="nominal-section">
                <div class="nominal-heading">
                    <span class="step-number">02</span>

                    <div>
                        <h2>{{ __('Pilih Membership') }}</h2>
                        <p>
                            {{ __('Pilih membership dan paket spesial yang tersedia.') }}
                        </p>
                    </div>
                </div>

                <div class="product-group membership-group">
                    <div class="product-group-heading">
                        <div>
                            <span class="product-group-label">SPECIAL OFFER</span>
                            <h3>{{ __('Membership') }}</h3>
                            <p>{{ __('Pilihan membership dan paket spesial.') }}</p>
                        </div>
                    </div>

                    @foreach ($membershipCategories as $category)
                        <div class="nominal-grid">
                            @foreach ($category['products'] as $product)
                                @if ($product['price'] !== null)
                                    <button
                                        type="button"
                                        class="nominal-card"
                                        data-name="{{ $product['name'] }}"
                                        data-price="{{ $product['price'] }}"
                                        aria-pressed="false"
                                    >
                                        <span class="nominal-icon">
                                            {{ $game['initial'] }}
                                        </span>

                                        <span class="nominal-name">
                                            {{ $product['name'] }}
                                        </span>

                                        <span class="nominal-price">
                                            {{ $region['symbol'] }}
                                            {{ number_format($product['price'], 0, ',', '.') }}
                                        </span>
                                    </button>
                                @else
                                    <button
                                        type="button"
                                        class="nominal-card unavailable"
                                        disabled
                                        aria-disabled="true"
                                    >
                                        <span class="nominal-icon">
                                            {{ $game['initial'] }}
                                        </span>

                                        <span class="nominal-name">
                                            {{ $product['name'] }}
                                        </span>

                                        <span class="nominal-price">
                                            {{ __('Harga belum tersedia') }}
                                        </span>
                                    </button>
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- =================================
             03. PILIH NOMINAL
        ================================== --}}
        @if ($diamondCategories->isNotEmpty())
            <div class="nominal-section">
                <div class="nominal-heading">
                    <span class="step-number">
                        {{ $membershipCategories->isNotEmpty() ? '03' : '02' }}
                    </span>

                    <div>
                        <h2>
                            {{ __('Pilih') }}
                            {{ $game['name'] === 'Mobile Legends' ? __('Diamond') : __('Nominal') }}
                        </h2>

                        <p>{{ __('Pilih jumlah nominal sesuai kebutuhan.') }}</p>
                    </div>
                </div>

                <div class="product-group diamond-group">
                    <div class="product-group-heading">
                        <div>
                            <span class="product-group-label">GAME CURRENCY</span>

                            <h3>
                                {{ $game['name'] === 'Mobile Legends' ? __('Diamond') : __('Nominal') }}
                            </h3>

                            <p>{{ __('Pilihan nominal produk yang tersedia.') }}</p>
                        </div>
                    </div>

                    @foreach ($diamondCategories as $category)
                        <div class="nominal-grid">
                            @foreach ($category['products'] as $product)
                                @if ($product['price'] !== null)
                                    <button
                                        type="button"
                                        class="nominal-card"
                                        data-name="{{ $product['name'] }}"
                                        data-price="{{ $product['price'] }}"
                                        aria-pressed="false"
                                    >
                                        <span class="nominal-icon">
                                            {{ $game['initial'] }}
                                        </span>

                                        <span class="nominal-name">
                                            {{ $product['name'] }}
                                        </span>

                                        <span class="nominal-price">
                                            {{ $region['symbol'] }}
                                            {{ number_format($product['price'], 0, ',', '.') }}
                                        </span>
                                    </button>
                                @else
                                    <button
                                        type="button"
                                        class="nominal-card unavailable"
                                        disabled
                                        aria-disabled="true"
                                    >
                                        <span class="nominal-icon">
                                            {{ $game['initial'] }}
                                        </span>

                                        <span class="nominal-name">
                                            {{ $product['name'] }}
                                        </span>

                                        <span class="nominal-price">
                                            {{ __('Harga belum tersedia') }}
                                        </span>
                                    </button>
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- =================================
             RINGKASAN PESANAN
        ================================== --}}
        <div class="nominal-summary">
            <div class="summary-product">
                <span class="summary-label">{{ __('Produk dipilih') }}</span>

                <h3 id="selectedProductName">
                    {{ __('Belum dipilih') }}
                </h3>

                <div
                    class="quantity-control"
                    style="display:flex; align-items:center; gap:12px; margin-top:15px;"
                >
                    <button
                        type="button"
                        id="decreaseQuantity"
                        disabled
                        aria-label="{{ __('Kurangi jumlah') }}"
                        style="width:35px; height:35px; border:1px solid #555; border-radius:7px; background:#222; color:#fff; cursor:pointer;"
                    >
                        −
                    </button>

                    <span
                        id="selectedQuantity"
                        style="min-width:25px; text-align:center; color:#fff; font-weight:700;"
                    >
                        1
                    </span>

                    <button
                        type="button"
                        id="increaseQuantity"
                        disabled
                        aria-label="{{ __('Tambah jumlah') }}"
                        style="width:35px; height:35px; border:1px solid #555; border-radius:7px; background:#222; color:#fff; cursor:pointer;"
                    >
                        +
                    </button>
                </div>

                <span
                    class="summary-label"
                    style="display:block; margin-top:8px;"
                >
                    {{ __('Jumlah pembelian') }}
                </span>
            </div>

            <div class="summary-price-wrapper">
                <span class="summary-label">{{ __('Total harga') }}</span>

                <h3
                    id="selectedProductPrice"
                    data-currency-symbol="{{ $region['symbol'] }}"
                    data-currency-code="{{ $currencyCode }}"
                >
                    {{ $region['symbol'] }} 0
                </h3>
            </div>
        </div>

        {{-- PESAN PILIH PRODUK --}}
        <p
            id="selectionMessage"
            class="selection-message"
            aria-live="polite"
        >
            {{ __('Silakan pilih salah satu produk terlebih dahulu.') }}
        </p>

        {{-- =================================
             TOMBOL LANJUTKAN
        ================================== --}}
        <button
            type="button"
            id="accountContinueButton"
            class="detail-topup-button"
        >
            {{ __('Lanjutkan Pesanan') }}
            <span>&rarr;</span>
        </button>

        <p
            id="accountMessage"
            class="selection-message"
            aria-live="polite"
        ></p>

        {{-- =================================
             FORM CHECKOUT
        ================================== --}}
        <form
            id="checkoutForm"
            action="{{ route('checkout.preview') }}"
            method="POST"
            style="display:none;"
        >
            @csrf

            <input
                type="hidden"
                name="game_slug"
                value="{{ $game['slug'] }}"
            >

            <input
                type="hidden"
                name="product_name"
                id="checkoutProductName"
            >

            <input
                type="hidden"
                name="quantity"
                id="checkoutQuantity"
            >

            <input
                type="hidden"
                name="customer_contact"
                id="checkoutContact"
            >
        </form>

    </div>
</section>

{{-- LIBRARY SWEETALERT --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- JAVASCRIPT WEBSITE --}}
<script src="{{ asset('js/script.js') }}"></script>
<script src="{{ asset('js/game-detail-animation.js') }}"></script>

@endsection