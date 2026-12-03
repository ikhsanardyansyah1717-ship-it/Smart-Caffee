@extends('layouts.customer')

@section('title', 'Quattro Coffee - Home')

@section('content')

<script>
    (() => {
        try {
            const key = 'quattro_customer_home_loader_seen';
            if (sessionStorage.getItem(key) === '1') {
                document.documentElement.classList.add('quattro-home-loader-seen');
            } else {
                sessionStorage.setItem(key, '1');
            }
        } catch (_) {}
    })();
</script>

<div id="customer-home-loading" class="customer-home-loading" role="status" aria-live="polite" aria-label="Menyiapkan halaman Quattro Coffee">
    <div class="customer-home-loading__content">
        <span class="customer-home-loading__logo"><i class="fa-solid fa-mug-hot" aria-hidden="true"></i></span>
        <strong>QUATTRO</strong>
        <small class="customer-home-loading__brand-caption">COFFEE</small>
        <span class="customer-home-loading__caption">Menyiapkan menu favoritmu</span>
        <span class="customer-home-loading__progress" aria-hidden="true"><i></i></span>
    </div>
</div>
<script>
    const loaderStartedAt = performance.now();
    const homeLoader = document.getElementById('customer-home-loading');
    if (homeLoader) homeLoader.dataset.startedAt = String(loaderStartedAt);
    window.setTimeout(() => {
        const loader = document.getElementById('customer-home-loading');
        if (loader) loader.classList.add('is-hidden');
    }, 8000);
</script>

<div class="app-container customer-home-page">

    {{-- =====================================================
        TOAST
    ====================================================== --}}
    <div id="toast" class="toast">

        <i class="fa-solid fa-circle-check"></i>

        <span id="toast-message">
            Pemberitahuan
        </span>

    </div>


    {{-- =====================================================
    COMPACT COFFEE APP HEADER
===================================================== --}}

<header class="quattro-header">

    {{-- BRAND --}}
    <div class="quattro-brand">

        <div class="quattro-logo">
            <i class="fa-solid fa-mug-hot"></i>
        </div>

        <div class="quattro-brand-text">
            <strong>QUATTRO</strong>
            <small>COFFEE</small>
        </div>

    </div>


    {{-- RIGHT SIDE --}}
    <div class="quattro-header-actions">

        {{-- PROFILE --}}
    <a href="{{ route('customer.profile') }}" class="quattro-profile" aria-label="Buka profil">
        <i class="fa-solid fa-user"></i>
    </a>

</header>

{{-- =====================================================
    GREETING
===================================================== --}}

<div class="quattro-greeting">

    <h2>
        Halo, {{ auth()->user()?->name ?? 'Sahabat Quattro' }}! 👋
    </h2>

    <p>
        Mau ngopi apa di Quattro Coffee hari ini?
    </p>

</div>



    {{-- =====================================================
        PROMO
    ====================================================== --}}

    <div class="quattro-promo-slider">

        {{-- PROMO 1 --}}
        <div class="quattro-promo-slide">

            <div class="promo-card">

                <div class="promo-text">

                    <span class="promo-badge">
                        Rekomendasi
                    </span>

                    <h3>
                        Cafe Latte
                    </h3>

                    <p>
                        Best Seller pekan ini di Quattro Coffee
                    </p>

                </div>

                <img
                    src="https://images.unsplash.com/photo-1541167760496-1628856ab772?w=500&auto=format&fit=crop"
                    class="promo-img"
                    alt="Cafe Latte"
                    fetchpriority="high"
                    decoding="async"
                >

            </div>

        </div>


        {{-- PROMO 2 --}}
        <div class="quattro-promo-slide">

            <div class="promo-card">

                <div class="promo-text">

                    <span class="promo-badge">
                        Favorit
                    </span>

                    <h3>
                        Cappuccino
                    </h3>

                    <p>
                        Kopi creamy favorit pelanggan Quattro
                    </p>

                </div>

                <img
                    src="https://images.unsplash.com/photo-1534778101976-62847782c213?w=500&auto=format&fit=crop"
                    class="promo-img"
                    alt="Cappuccino"
                    loading="lazy"
                    decoding="async"
                >

            </div>

        </div>


        {{-- PROMO 3 --}}
        <div class="quattro-promo-slide">

            <div class="promo-card">

                <div class="promo-text">

                    <span class="promo-badge">
                        Special
                    </span>

                    <h3>
                        Caramel Macchiato
                    </h3>

                    <p>
                        Rasa manis dan creamy untuk hari ini
                    </p>

                </div>

                <img
                    src="https://images.unsplash.com/photo-1485808191679-5f86510681a2?w=500&auto=format&fit=crop"
                    class="promo-img"
                    alt="Caramel Macchiato"
                    loading="lazy"
                    decoding="async"
                >

            </div>

        </div>


        {{-- PROMO 4 --}}
        <div class="quattro-promo-slide">

            <div class="promo-card">

                <div class="promo-text">

                    <span class="promo-badge">
                        Quattro
                    </span>

                    <h3>
                        Americano
                    </h3>

                    <p>
                        Simple, bold, dan cocok untuk kapan saja
                    </p>

                </div>

                <img
                    src="https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=500&auto=format&fit=crop"
                    class="promo-img"
                    alt="Americano"
                    loading="lazy"
                    decoding="async"
                >

            </div>

        </div>

    </div>


    {{-- DOT CAROUSEL --}}

    <div class="quattro-promo-dots">

        <span class="active"></span>
        <span></span>
        <span></span>
        <span></span>

    </div>

{{-- =====================================================
    SEARCH
    DI BAWAH PROMO
===================================================== --}}

<div class="search-box">

    <i class="fa-solid fa-magnifying-glass"></i>

    <input
        type="text"
        id="search-input"
        onkeyup="filterMenu()"
        placeholder="Cari espresso, latte, croissant..."
    >

</div>

    {{-- =====================================================
        KATEGORI
    ====================================================== --}}

    <div class="section-header category-section-heading">
        <div>
            <h4>Kategori</h4>
            <p>Pilih menu favoritmu</p>
        </div>
    </div>


    <div class="categories-grid" role="group" aria-label="Filter kategori menu">

        {{-- SEMUA --}}
        <button type="button"
            class="category-item active"
            aria-pressed="true"
            onclick="selectCategory(this, 'all')"
        >
            <i class="fa-solid fa-border-all" aria-hidden="true"></i>
            <span>Semua</span>
        </button>


        @foreach($categories as $category)
            <button type="button" class="category-item" aria-pressed="false"
                onclick="selectCategory(this, @js(strtolower(str_replace(' ', '-', $category['value']))))">
                <i class="{{ $category['icon'] }}" aria-hidden="true"></i>
                <span>{{ $category['label'] }}</span>
            </button>
        @endforeach

    </div>


    {{-- =====================================================
        MENU
    ====================================================== --}}

    <div class="section-header menu-section-heading">
        <div>
            <h4>Menu pilihan</h4>
            <p id="menu-result-count">Pilihan favorit dari Quattro</p>
        </div>
    </div>


    <div
        class="menu-list"
        id="main-menu-list"
    >

        <div class="empty-state">

            <i class="fa-solid fa-spinner fa-spin"></i>

            <p>
                Memuat menu...
            </p>

        </div>

    </div>

    <a id="quick-cart-bar" class="quick-cart-bar" hidden aria-live="polite"
       href="{{ route('customer.orders') }}" aria-label="Checkout pesanan">
        <div class="quick-cart-summary">
            <span class="quick-cart-icon">
                <i class="fa-solid fa-basket-shopping" aria-hidden="true"></i>
                <span id="quick-cart-count">0</span>
            </span>
            <span class="quick-cart-total-label">
                Total
                <strong id="quick-cart-total">Rp 0</strong>
            </span>
        </div>
        <span class="quick-cart-checkout">
            Checkout
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </span>
    </a>

    <div id="product-detail-modal" class="product-detail-modal" aria-hidden="true">
        <div class="product-detail-panel" role="dialog" aria-modal="true" aria-labelledby="detail-product-name">
            <button type="button" class="detail-close" onclick="closeProductDetail()" aria-label="Tutup detail menu">
                <i class="fa-solid fa-arrow-left"></i>
            </button>
            <div class="detail-product-image-wrap">
                <img id="detail-product-image" src="" alt="">
            </div>
            <div class="detail-product-summary">
                <div>
                    <h3 id="detail-product-name"></h3>
                    <p id="detail-product-description"></p>
                </div>
                <strong id="detail-product-price"></strong>
            </div>
            <div id="product-options" class="product-options"></div>
            <div class="product-detail-footer">
                <div class="detail-quantity-control" aria-label="Jumlah pesanan">
                    <button type="button" onclick="changeDetailQty(-1)" aria-label="Kurangi jumlah">−</button>
                    <span id="detail-quantity">1</span>
                    <button type="button" onclick="changeDetailQty(1)" aria-label="Tambah jumlah">+</button>
                </div>
                <button type="button" class="detail-add-button" onclick="addConfiguredProduct()">
                    <i class="fa-solid fa-plus"></i>
                    <span id="detail-add-label">Tambahkan Pesanan</span>
                    <strong id="detail-line-total"></strong>
                </button>
            </div>
        </div>
    </div>


</div>

@endsection

@push('styles')
<style>
    .customer-home-page {
        background-color: #fbf8f2;
        background-image:
            url('{{ asset('images/customer-home-pattern.svg') }}?v=20261130b'),
            linear-gradient(180deg, #fffdf9 0%, #fbf8f2 44%, #f8f4ed 100%);
        background-size: 100% 1500px, 100% 100%;
        background-position: center top;
        background-repeat: repeat-y, no-repeat;
    }
    .customer-home-loading {
        position: fixed;
        inset: 0;
        z-index: 11000;
        display: grid;
        place-items: center;
        padding: 24px;
        background: radial-gradient(ellipse at 50% 44%, #fffdf9 0%, #f8f2e9 48%, #efe3d3 100%);
        color: #392719;
        opacity: 1;
        visibility: visible;
        transition: opacity .22s ease, visibility .22s ease;
    }
    .customer-home-loading.is-hidden { opacity: 0; visibility: hidden; pointer-events: none; }
    .quattro-home-loader-seen .customer-home-loading { display: none !important; }
    .customer-home-loading__content { display: grid; justify-items: center; align-content: center; gap: 7px; width: min(300px, calc(100vw - 48px)); text-align: center; animation: customerHomeContentIn .45s ease-out both; }
    .customer-home-loading__logo { position: relative; display: grid; place-items: center; width: 82px; height: 82px; margin-bottom: 17px; border: 1px solid rgba(140, 86, 35, .15); border-radius: 28px; background: linear-gradient(145deg, #fffdfa, #f3e5d4); color: #75400d; font-size: 31px; box-shadow: 0 12px 35px rgba(69, 43, 22, .11), inset 0 0 0 6px rgba(255,255,255,.65); animation: customerHomeLogoPulse 1.6s ease-in-out infinite; }
    .customer-home-loading__content strong { font-size: 19px; letter-spacing: 3px; }
    .customer-home-loading__brand-caption { margin-top: -5px; color: #9b8065; font-size: 9px; letter-spacing: 4px; }
    .customer-home-loading__caption { margin-top: 17px; color: #8a7461; font-size: 13px; }
    .customer-home-loading__progress { position: relative; width: 148px; height: 3px; margin-top: 15px; overflow: hidden; border-radius: 999px; background: #e7d9c8; }
    .customer-home-loading__progress i { position: absolute; inset: 0 auto 0 -42%; width: 42%; border-radius: inherit; background: linear-gradient(90deg, #a45a1c, #d8ad7c); animation: customerHomeProgress 1s ease-in-out infinite; }
    @keyframes customerHomeContentIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes customerHomeLogoPulse { 50% { transform: translateY(-4px) scale(1.035); box-shadow: 0 17px 38px rgba(69, 43, 22, .15), inset 0 0 0 6px rgba(255,255,255,.65); } }
    @keyframes customerHomeProgress { to { transform: translateX(340%); } }
    @media (prefers-reduced-motion: reduce) {
        .customer-home-loading__content, .customer-home-loading__logo, .customer-home-loading__progress i { animation: none; }
    }
</style>
@endpush


{{-- =========================================================
    JAVASCRIPT
========================================================= --}}

@push('scripts')

<script>

    window.quattroUser = @json([
        'id' => auth()->id(),
        'name' => auth()->user()?->name ?? 'Sahabat Quattro',
        'email' => auth()->user()?->email
    ]);


    window.quattroFavoriteIds = @json($favoriteIds);

    window.quattroProducts = @json($products);


</script>


<script src="{{ asset('js/customer.js') }}?v=20261201-responsive-menu-2"></script>
{{-- =====================================================
    PROMO AUTO SLIDER
===================================================== --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const slides = document.querySelectorAll(
        '.quattro-promo-slide'
    );

    const dots = document.querySelectorAll(
        '.quattro-promo-dots span'
    );

    if (!slides.length) {
        return;
    }

    let currentSlide = 0;


    function showPromo(index) {

        slides.forEach((slide, i) => {

            slide.style.display =
                i === index ? 'block' : 'none';

        });


        dots.forEach((dot, i) => {

            dot.classList.toggle(
                'active',
                i === index
            );

        });

    }


    dots.forEach((dot, index) => {

        dot.addEventListener('click', function () {

            currentSlide = index;

            showPromo(currentSlide);

        });

    });


    showPromo(0);


    setInterval(function () {

        currentSlide++;

        if (currentSlide >= slides.length) {
            currentSlide = 0;
        }

        showPromo(currentSlide);

    }, 4000);

});

</script>

@endpush

