@extends('layouts.app')

@section('title', __('ENVYTHANPEDIA - Your Digital Gaming Destination'))

@section('content')

{{-- HEADER --}}
@php
    $selectedCountryCode = session('country_code', 'id');

    $selectedCountry = config(
        'regions.countries.' . $selectedCountryCode,
        config('regions.countries.id')
    );
@endphp

<header class="site-header">
    <div class="container header-wrapper">

        {{-- LOGO --}}
        <a href="{{ route('home') }}" class="brand">
            <div class="brand-logo">
                <img
                    src="{{ asset('images/logo/logo.webp') }}"
                    alt="Logo ENVYTHANPEDIA">
            </div>

            <div class="brand-name">
                <strong>ENVYTHANPEDIA</strong>
                <span>YOUR DIGITAL GAMING DESTINATION</span>
            </div>
        </a>

        {{-- SEARCH --}}
        <form class="search-box" action="#" method="GET">
            <span class="search-icon">⌕</span>
            <input
                type="text"
                name="search"
                placeholder="{{ __('Cari game atau produk favoritmu...') }}">
        </form>

       
{{-- HEADER OPTIONS --}}
<div class="header-options">

    {{-- PILIHAN NEGARA --}}
    <div class="language-selector">

        <button type="button" class="language-button" id="languageButton">
            <span class="fi fi-{{ $selectedCountryCode }}" id="selectedFlag"></span>
            <span class="option-chevron">⌄</span>
        </button>

        <div class="language-dropdown" id="languageDropdown">

            <button type="button"
                class="language-option {{ $selectedCountryCode === 'id' ? 'active' : '' }}"
                data-country="id">
                <span class="fi fi-id"></span>
                <span>Indonesia</span>
            </button>

            <button type="button"
                class="language-option {{ $selectedCountryCode === 'us' ? 'active' : '' }}"
                data-country="us">
                <span class="fi fi-us"></span>
                <span>United States</span>
            </button>

            <button type="button"
                class="language-option {{ $selectedCountryCode === 'my' ? 'active' : '' }}"
                data-country="my">
                <span class="fi fi-my"></span>
                <span>Malaysia</span>
            </button>

            <button type="button"
                class="language-option {{ $selectedCountryCode === 'sg' ? 'active' : '' }}"
                data-country="sg">
                <span class="fi fi-sg"></span>
                <span>Singapore</span>
            </button>

            <button type="button"
                class="language-option {{ $selectedCountryCode === 'ph' ? 'active' : '' }}"
                data-country="ph">
                <span class="fi fi-ph"></span>
                <span>Philippines</span>
            </button>

            <button type="button"
                class="language-option {{ $selectedCountryCode === 'th' ? 'active' : '' }}"
                data-country="th">
                <span class="fi fi-th"></span>
                <span>Thailand</span>
            </button>

            <button type="button"
                class="language-option {{ $selectedCountryCode === 'vn' ? 'active' : '' }}"
                data-country="vn">
                <span class="fi fi-vn"></span>
                <span>Vietnam</span>
            </button>

            <button type="button"
                class="language-option {{ $selectedCountryCode === 'jp' ? 'active' : '' }}"
                data-country="jp">
                <span class="fi fi-jp"></span>
                <span>Japan</span>
            </button>

            <button type="button"
                class="language-option {{ $selectedCountryCode === 'kr' ? 'active' : '' }}"
                data-country="kr">
                <span class="fi fi-kr"></span>
                <span>South Korea</span>
            </button>

        </div>

        {{-- FORM PERGANTIAN NEGARA --}}
        <form
            action="{{ route('country.update') }}"
            method="POST"
            id="countryForm"
            style="display: none;">

            @csrf

            <input
                type="hidden"
                name="country_code"
                id="countryCodeInput"
                value="{{ $selectedCountryCode }}">

        </form>

    </div>

    {{-- MATA UANG --}}
    <div class="currency-selector">
        <strong>{{ $selectedCountry['currency'] }}</strong>
    </div>

</div>

        {{-- AUTH --}}
        <div class="header-auth">
            <a href="#" class="login-button">{{ __('Masuk') }}</a>
            <a href="#" class="register-button">{{ __('Daftar') }}</a>
        </div>

    </div>

    {{-- NAVIGASI --}}
    <nav class="main-navigation">
        <div class="container navigation-wrapper">

            {{-- TOP UP --}}
            <a href="#topup" class="active">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2v20M2 12h20M5 5l14 14M19 5 5 19"/>
                </svg>
                <span>{{ __('Top Up') }}</span>
            </a>

            {{-- CEK TRANSAKSI --}}
            <a href="#cek-transaksi">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="4" y="3" width="16" height="18" rx="2"/>
                    <path d="M8 8h8M8 12h5M8 16h3"/>
                </svg>
                <span>{{ __('Cek Transaksi') }}</span>
            </a>

            {{-- LEADERBOARD --}}
            <a href="#leaderboard">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M8 21h8M12 17v4M5 3h14v5a7 7 0 0 1-14 0V3Z"/>
                    <path d="M5 6H2v2a5 5 0 0 0 5 5M19 6h3v2a5 5 0 0 1-5 5"/>
                </svg>
                <span>{{ __('Leaderboard') }}</span>
            </a>

            {{-- ARTIKEL --}}
            <a href="#artikel">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 4h16v16H4z"/>
                    <path d="M8 8h8M8 12h8M8 16h5"/>
                </svg>
                <span>{{ __('Artikel') }}</span>
            </a>

        </div>
    </nav>
</header>

<main>



{{-- HERO BANNER SLIDESHOW --}}
<section class="hero-section">
    <div class="container">

        <div class="hero-banner">

            {{-- SLIDE 1: BANNER UTAMA --}}
            <div class="hero-slide active">
                <img
                    src="{{ asset('images/banners/banner-home.jpg') }}"
                    alt="ENVYTHANPEDIA - Your Digital Gaming Destination">

                <div class="hero-overlay"></div>

                <div class="hero-content">
                    <span class="hero-label">
                        YOUR DIGITAL GAMING DESTINATION
                    </span>

                    <h1>
                        LEVEL UP YOUR<br>
                        <span>GAMING EXPERIENCE.</span>
                    </h1>

                    <p>
                        {{ __('Temukan berbagai kebutuhan top up game favoritmu dengan proses yang mudah, praktis, dan nyaman.') }}
                    </p>

                    <div class="hero-buttons">
                        <a href="#topup" class="btn-primary">
                            {{ __('Top Up Sekarang') }} <span>→</span>
                        </a>

                        <a href="#cek-transaksi" class="btn-outline">
                            {{ __('Cek Transaksi') }}
                        </a>
                    </div>
                </div>
            </div>

            {{-- SLIDE 2: PROMO 1 --}}
            <div class="hero-slide">
                <img
                    src="{{ asset('images/banners/banner-promo-1.jpg') }}"
                    alt="Promosi ENVYTHANPEDIA 1">
            </div>

            {{-- SLIDE 3: PROMO 2 --}}
            <div class="hero-slide">
                <img
                    src="{{ asset('images/banners/banner-promo-2.jpg') }}"
                    alt="Promosi ENVYTHANPEDIA 2">
            </div>

            {{-- SLIDE 4: PROMO 3 --}}
            <div class="hero-slide">
                <img
                    src="{{ asset('images/banners/banner-promo-3.jpg') }}"
                    alt="Promosi ENVYTHANPEDIA 3">
            </div>

            {{-- TOMBOL PREVIOUS --}}
            <button
                type="button"
                class="hero-arrow hero-prev"
                aria-label="Banner sebelumnya">
                &#10094;
            </button>

            {{-- TOMBOL NEXT --}}
            <button
                type="button"
                class="hero-arrow hero-next"
                aria-label="Banner berikutnya">
                &#10095;
            </button>

            {{-- INDIKATOR SLIDE --}}
            <div class="hero-pagination">
                <button type="button" class="pagination-dot active"
                    aria-label="Banner utama"></button>

                <button type="button" class="pagination-dot"
                    aria-label="Promosi pertama"></button>

                <button type="button" class="pagination-dot"
                    aria-label="Promosi kedua"></button>

                <button type="button" class="pagination-dot"
                    aria-label="Promosi ketiga"></button>
            </div>

        </div>

    </div>
</section>



    {{-- RECOMMENDATION --}}
    <section class="recommendation-section">
        <div class="container">

            <div class="section-header">
                <div>
                    <span class="section-subtitle">{{ __('SPECIAL FOR YOU') }}</span>
                    <h2>{{ __('Rekomendasi') }} <span>{{ __('Produk') }}</span></h2>
                    <p>{{ __('Temukan pilihan produk game yang sedang direkomendasikan.') }}</p>
                </div>
            </div>

            <div class="recommendation-grid">

                @forelse ($recommendations as $recommendation)

                    <a href="#" class="recommendation-card">

                        <div class="recommendation-art {{ $recommendation['class'] ?? '' }}">

                            @if (!empty($recommendation['image']) && file_exists(public_path($recommendation['image'])))
                                <img
                                    src="{{ asset($recommendation['image']) }}"
                                    alt="{{ $recommendation['name'] }}"
                                    class="recommendation-image">
                            @else
                                <span class="recommendation-initial">
                                    {{ $recommendation['initial'] ?? 'EP' }}
                                </span>
                            @endif

                            <span class="product-badge">
                                {{ $recommendation['label'] ?? __('REKOMENDASI') }}
                            </span>

                        </div>

                        <div class="recommendation-info">
                            <span>{{ $recommendation['category'] ?? __('GAME TOP UP') }}</span>
                            <h3>{{ $recommendation['name'] ?? __('Produk Game') }}</h3>
                            <p>{{ $recommendation['description'] ?? __('Produk top up game') }}</p>
                        </div>

                    </a>

                @empty
                    <p>{{ __('Belum ada produk rekomendasi.') }}</p>
                @endforelse

            </div>

        </div>
    </section>



{{-- DAFTAR GAME --}}
<section class="catalog-section" id="topup">
    <div class="container">

<div class="game-grid">

    @forelse ($games as $game)

        <a
            href="{{ route('game.show', $game['slug']) }}"
            class="game-card"
            data-category="{{ $game['category_slug'] }}">

  
{{-- POSTER GAME --}}
<div class="game-poster {{ $game['class'] ?? '' }}">
    @if (!empty($game['badge']))
        <div class="game-poster-badge {{ strtolower($game['badge']) }}">
            @if (strtolower($game['badge']) === 'hot')
                <span class="badge-icon">♨</span><span>HOT</span>
            @elseif (strtolower($game['badge']) === 'populer')
                <span class="badge-icon">✦</span><span>POPULER</span>
            @endif
        </div>
    @endif

    @if (!empty($game['image']) && file_exists(public_path($game['image'])))
        <img src="{{ asset($game['image']) }}" alt="Artwork {{ $game['name'] }}" class="game-poster-image">
    @else
        <span class="game-poster-initial">{{ $game['initial'] ?? 'G' }}</span>
    @endif

    <span class="game-poster-shine" aria-hidden="true"></span>
    <span class="game-poster-cursor" aria-hidden="true"></span>

    <div class="game-poster-content">
        <h3>{{ $game['name'] }}</h3>
    </div>
</div>

</a>

    @empty

        <p>{{ __('Belum ada game yang tersedia.') }}</p>

    @endforelse

</div>

        {{-- TOMBOL LIHAT LEBIH BANYAK --}}
<div class="catalog-more">
    <button
        type="button"
        class="btn-load-more"
        id="loadMoreGames">
        <span>{{ __('Tampilkan Lebih Banyak') }}</span>
        <span class="load-more-icon">↓</span>
    </button>
</div>

    </div>
</section>


    {{-- TRANSACTION CHECK --}}
    <section class="transaction-section" id="cek-transaksi">
        <div class="container transaction-wrapper">

            <div class="transaction-description">
                <span class="section-subtitle">{{ __('TRANSACTION CENTER') }}</span>

                <h2>
                    {{ __('Cek Status') }} <span>{{ __('Transaksi.') }}</span>
                </h2>

                <p>
                    {{ __('Pantau status pesananmu dengan memasukkan nomor invoice yang diperoleh setelah melakukan transaksi.') }}
                </p>
            </div>

            <div class="transaction-form">
                <label for="invoice">{{ __('Nomor Invoice') }}</label>

                <div class="transaction-input">
                    <input
                        type="text"
                        id="invoice"
                        placeholder="{{ __('Masukkan nomor invoice') }}">

                    <button type="button" disabled>
                        {{ __('Cek') }}
                    </button>
                </div>

                <small>
                    {{ __('Fitur pengecekan transaksi akan diaktifkan pada tahap berikutnya.') }}
                </small>
            </div>

        </div>
    </section>




{{-- ARTICLES --}}
<section class="article-section" id="artikel">
    <div class="container">

        <div class="section-header">
            <div>
                <span class="section-subtitle">
                    {{ __('LATEST INFORMATION') }}
                </span>

                <h2>
                    {{ __('Artikel') }} <span>{{ __('Game') }}</span>
                </h2>

                <p>
                    {{ __('Informasi, panduan, dan berita terbaru seputar dunia gaming.') }}
                </p>
            </div>

            <a href="{{ route('articles.index') }}" class="see-all">
                {{ __('Lihat Semua') }} <span>→</span>
            </a>
        </div>

        <div class="article-grid">

            @forelse ($articles as $article)

                <a
                    href="{{ route('articles.show', ['slug' => $article->slug]) }}"
                    class="article-card">

                    <div class="article-image">

                        @if ($article->image)
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::url($article->image) }}"
                                alt="{{ $article->title }}"
                                loading="lazy"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                            <div class="article-placeholder" style="display:none;">
                                ENVYTHANPEDIA
                            </div>
                        @else
                            <div class="article-placeholder">
                                ENVYTHANPEDIA
                            </div>
                        @endif

                    </div>

                    <div class="article-info">

                        <span class="article-category">
                            {{ $article->category ?? __('ARTIKEL GAME') }}
                        </span>

                        <h3>{{ $article->title }}</h3>

                        <span class="article-date">
                            {{ $article->published_at
                                ? $article->published_at->translatedFormat('d F Y')
                                : __('Artikel Game') }}
                        </span>

                    </div>

                </a>

            @empty

                <p>{{ __('Belum ada artikel yang tersedia.') }}</p>

            @endforelse

        </div>

    </div>
</section>

</main>

{{-- FOOTER --}}
<footer class="site-footer">
    <div class="container footer-main">

        <div class="footer-brand">
            <a href="{{ route('home') }}" class="footer-logo">
                ENVYTHAN<span>PEDIA.</span>
            </a>

            <p>
                Your Digital Gaming Destination.
                {{ __('Temukan kebutuhan top up game favoritmu bersama kami.') }}
            </p>
        </div>

        <div class="footer-column">
            <h4>{{ __('NAVIGASI') }}</h4>
            <a href="{{ route('home') }}">{{ __('Beranda') }}</a>
            <a href="#topup">{{ __('Top Up Game') }}</a>
            <a href="#cek-transaksi">{{ __('Cek Transaksi') }}</a>
            <a href="#leaderboard">{{ __('Leaderboard') }}</a>
        </div>

        <div class="footer-column">
            <h4>{{ __('INFORMASI') }}</h4>
            <a href="#artikel">{{ __('Artikel') }}</a>
            <a href="#">{{ __('Tentang Kami') }}</a>
        </div>

        <div class="footer-column">
            <h4>{{ __('BANTUAN') }}</h4>
            <a href="#">{{ __('Pusat Bantuan') }}</a>
            <a href="#">{{ __('Kontak Kami') }}</a>
            <a href="#">{{ __('Syarat dan Ketentuan') }}</a>
            <a href="#">{{ __('Kebijakan Privasi') }}</a>
        </div>

    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-content">
            <p>© {{ date('Y') }} ENVYTHANPEDIA. All rights reserved.</p>
            <span>POWERED BY ENVYTHAN</span>
        </div>
    </div>
</footer>


<style>
/* =========================================
   POSTER GAME - ENVYTHANPEDIA
   Khusus kartu pilihan game
========================================= */

.catalog-section .game-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    width: 100%;
    gap: 22px;
    align-items: stretch;
}

.catalog-section .game-card {
    display: block;
    min-width: 0;
    text-decoration: none;
    border-radius: 17px;
    outline: none;
    perspective: 900px;
}

.catalog-section .game-poster {
    position: relative;
    isolation: isolate;
    width: 100%;
    aspect-ratio: 4 / 5.6;
    overflow: hidden;
    border: 1px solid rgba(220, 228, 236, .34);
    border-radius: 17px;
    background:
        radial-gradient(ellipse at 50% 34%, rgba(176, 205, 224, .28), transparent 43%),
        linear-gradient(145deg, #343b43 0%, #15191e 48%, #050607 100%);
    box-shadow: 0 12px 28px rgba(0, 0, 0, .32),
                inset 0 1px 0 rgba(255,255,255,.16);
    transform: translateY(0) scale(1);
    transition: transform .38s cubic-bezier(.2,.75,.25,1),
                border-color .38s ease,
                box-shadow .38s ease;
}

.catalog-section .game-poster::before {
    content: "";
    position: absolute;
    inset: 7px;
    z-index: 3;
    border: 1px solid rgba(235, 242, 248, .19);
    border-radius: 12px;
    pointer-events: none;
}

.catalog-section .game-poster::after {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 1;
    background: linear-gradient(
        180deg,
        rgba(3,5,8,.04) 12%,
        rgba(3,5,8,.05) 42%,
        rgba(3,5,8,.72) 76%,
        #050607 100%
    );
    pointer-events: none;
}

.catalog-section .game-poster-image {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transition: transform .65s cubic-bezier(.2,.75,.25,1),
                filter .45s ease;
    filter: saturate(.88) contrast(1.04);
}

.catalog-section .game-poster-initial {
    position: absolute;
    inset: 0;
    display: grid;
    place-items: center;
    color: rgba(235, 241, 247, .88);
    font-size: clamp(42px, 5vw, 76px);
    font-weight: 800;
    letter-spacing: -4px;
    text-shadow: 0 8px 30px rgba(0,0,0,.5);
    background: radial-gradient(
        circle at 50% 38%,
        #697986 0,
        #252d35 42%,
        #080a0d 78%
    );
}

.catalog-section .game-poster-shine {
    position: absolute;
    top: -45%;
    left: -85%;
    z-index: 2;
    width: 58%;
    height: 190%;
    transform: rotate(24deg);
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255,255,255,.16),
        rgba(214,231,244,.34),
        transparent
    );
    transition: left .8s ease;
    pointer-events: none;
}

.catalog-section .game-poster-content {
    position: absolute;
    right: 17px;
    bottom: 19px;
    left: 17px;
    z-index: 4;
    color: #f5f7fa;
    text-align: left;
}

.catalog-section .game-poster-content h3 {
    margin: 0;
    color: #fff;
    font-size: clamp(14px, 1.35vw, 20px);
    font-weight: 800;
    line-height: 1.12;
    letter-spacing: .2px;
    text-transform: uppercase;
    text-shadow: 0 3px 12px rgba(0,0,0,.85);
    overflow-wrap: anywhere;
}

/* HOVER ANIMATION */
.catalog-section .game-card:hover .game-poster,
.catalog-section .game-card:focus-visible .game-poster {
    transform: translateY(-9px) scale(1.025);
    border-color: rgba(226, 238, 248, .82);
    box-shadow:
        0 22px 42px rgba(0,0,0,.48),
        0 0 22px rgba(184,211,232,.15),
        inset 0 1px 0 rgba(255,255,255,.28);
}

.catalog-section .game-card:hover .game-poster-image,
.catalog-section .game-card:focus-visible .game-poster-image {
    transform: scale(1.07);
    filter: saturate(1.08) contrast(1.08);
}

.catalog-section .game-card:hover .game-poster-shine,
.catalog-section .game-card:focus-visible .game-poster-shine {
    left: 135%;
}

/* TABLET */
@media (max-width: 1100px) {
    .catalog-section .game-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }
}

/* MOBILE */
@media (max-width: 650px) {
    .catalog-section .game-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 13px;
    }

    .catalog-section .game-poster {
        border-radius: 13px;
    }

    .catalog-section .game-poster::before {
        inset: 5px;
        border-radius: 9px;
    }

    .catalog-section .game-poster-content {
        right: 11px;
        bottom: 13px;
        left: 11px;
    }

    .catalog-section .game-poster-content h3 {
        font-size: clamp(10px, 2.7vw, 15px);
    }
}

/* SMALL MOBILE */
@media (max-width: 380px) {
    .catalog-section .game-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }
}


/* =========================================
   BADGE HOT & POPULER
========================================= */

.catalog-section .game-poster-badge {
    position: absolute;
    top: 13px;
    right: 13px;
    z-index: 5;

    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;

    padding: 7px 11px;
    border-radius: 6px;

    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    line-height: 1;

    white-space: nowrap;
    box-shadow: 0 4px 14px rgba(0, 0, 0, .35);

    transition: transform .3s ease;
}

/* HOT */
.catalog-section .game-poster-badge.hot {
    color: #fff;
    background: linear-gradient(135deg, #292929, #080808);
    border: 1px solid rgba(255,255,255,.35);
}

/* POPULER */
.catalog-section .game-poster-badge.populer {
    color: #111;
    background: linear-gradient(135deg, #f2f2f2, #aeb4bb);
    border: 1px solid rgba(255,255,255,.8);
}

/* ICON */
.catalog-section .badge-icon {
    font-size: 14px;
}

/* HOVER */
.catalog-section .game-card:hover .game-poster-badge {
    transform: translateY(-2px);
}

/* MOBILE */
@media (max-width: 650px) {
    .catalog-section .game-poster-badge {
        top: 9px;
        right: 9px;
        padding: 6px 8px;
        gap: 4px;
        font-size: 8px;
    }

    .catalog-section .badge-icon {
        font-size: 11px;
    }
}

/* REDUCE MOTION */
@media (prefers-reduced-motion: reduce) {
    .catalog-section .game-poster,
    .catalog-section .game-poster-image,
    .catalog-section .game-poster-shine {
        transition: none;
    }
}



/* =====================================================
   ENVYTHANPEDIA - PREMIUM FLOATING POSTER INTERACTION
   Reveal stays on .game-card; hover transform stays on .game-poster.
===================================================== */
.catalog-section .game-grid {
    overflow: visible;
}

.catalog-section .game-grid > .game-card {
    display: block;
    min-width: 0;
    min-height: 0;
    padding: 0;
    gap: 0;
    overflow: visible;
    isolation: auto;
    background: transparent;
    border: 0;
    border-radius: 17px;
    box-shadow: none;
    text-decoration: none;
    z-index: 1;
}

.catalog-section .game-grid > .game-card::before,
.catalog-section .game-grid > .game-card::after {
    content: none;
    display: none;
}

.catalog-section .game-grid > .game-card:hover,
.catalog-section .game-grid > .game-card:focus-visible {
    background: transparent;
    border: 0;
    box-shadow: none;
    z-index: 3;
}

/* Keep the reveal transform on the anchor; floating belongs to the poster child. */
.js-animations-ready .catalog-section .game-grid > .game-card[data-reveal]:not(.is-visible):hover {
    transform: translate3d(0, var(--reveal-distance), 0);
}

.js-animations-ready .catalog-section .game-grid > .game-card[data-reveal].is-visible:hover {
    transform: translate3d(0, 0, 0);
}

.catalog-section .game-poster {
    position: relative;
    overflow: hidden;
    transform: translateY(0) scale(1);
    transition: transform .38s cubic-bezier(.2,.75,.25,1),
                border-color .38s ease,
                box-shadow .38s ease;
}

.catalog-section .game-grid > .game-card:hover .game-poster,
.catalog-section .game-grid > .game-card:focus-visible .game-poster {
    transform: translateY(-9px) scale(1.025);
    border-color: rgba(226, 236, 245, .82);
    box-shadow: 0 22px 42px rgba(0,0,0,.48),
                0 0 24px rgba(192,205,218,.17),
                inset 0 1px 0 rgba(255,255,255,.24);
}

.catalog-section .game-poster-cursor {
    position: absolute;
    inset: 0;
    z-index: 3;
    overflow: hidden;
    border-radius: inherit;
    pointer-events: none;
}

.catalog-section .game-poster-cursor::before {
    content: '';
    position: absolute;
    inset: 0;
    opacity: 0;
    background: radial-gradient(circle 115px at var(--mouse-x, 50%) var(--mouse-y, 50%),
                rgba(235,240,245,.23), rgba(192,205,218,.08) 43%, transparent 76%);
    transition: opacity .22s ease;
}

.catalog-section .game-poster-cursor::after {
    content: '';
    position: absolute;
    left: var(--mouse-x, 50%);
    top: var(--mouse-y, 50%);
    width: 26px;
    height: 26px;
    opacity: 0;
    transform: translate(-50%, -50%);
    background: linear-gradient(rgba(235,240,245,.9), rgba(235,240,245,.9)) center / 1px 100% no-repeat,
                linear-gradient(rgba(235,240,245,.9), rgba(235,240,245,.9)) center / 100% 1px no-repeat;
    filter: drop-shadow(0 0 5px rgba(220,230,240,.65));
    transition: opacity .18s ease;
}

.catalog-section .game-poster.is-pointer-active .game-poster-cursor::before,
.catalog-section .game-poster.is-pointer-active .game-poster-cursor::after {
    opacity: 1;
}

.catalog-section .game-poster-image {
    transition: transform .65s cubic-bezier(.2,.75,.25,1), filter .45s ease;
}

.catalog-section .game-grid > .game-card:hover .game-poster-image,
.catalog-section .game-grid > .game-card:focus-visible .game-poster-image {
    transform: scale(1.07);
    filter: saturate(1.08) contrast(1.08);
}

.catalog-section .game-grid > .game-card:hover .game-poster-shine,
.catalog-section .game-grid > .game-card:focus-visible .game-poster-shine {
    left: 135%;
}

.catalog-section .game-poster:focus-visible {
    outline: none;
}

@media (prefers-reduced-motion: reduce) {
    .catalog-section .game-poster,
    .catalog-section .game-poster-image,
    .catalog-section .game-poster-shine,
    .catalog-section .game-poster-cursor::before,
    .catalog-section .game-poster-cursor::after {
        transition: none !important;
    }
}

</style>

<script src="{{ asset('js/script.js') }}"></script>

@endsection
