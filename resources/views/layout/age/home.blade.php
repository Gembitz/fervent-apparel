@extends('layout.app')

@section('title', 'FERVENT APPAREL — Home')

@push('styles')
<style>
    /* ===== Hero Section (Ukuran, Rasio, & Warna Asli + HD) ===== */
    .hero-section {
        position: relative;
        overflow: hidden;
        width: 100%;
        aspect-ratio: 1024 / 571;
        height: auto;
        background: transparent;
    }
    .hero-slider-track {
        display: flex;
        width: 400%;
        height: 100%;
        will-change: transform;
    }
    .hero-slide {
        flex: 0 0 25%;
        width: 25%;
        height: 100%;
    }
    .hero-slide img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
        display: block;
        image-rendering: auto;
    }
    .hero-content {
        position: absolute;
        bottom: 2.5rem;
        left: 0;
        right: 0;
        z-index: 3;
        padding: 0 1.5rem;
        text-align: center;
        color: white;
        pointer-events: none;
    }
    .hero-content .hero-btn {
        pointer-events: auto;
        background: rgba(16, 27, 48, 0.72);
        backdrop-filter: blur(6px);
    }
    .hero-dots {
        position: absolute;
        bottom: 1.35rem;
        left: 50%;
        transform: translateX(-50%);
        z-index: 4;
        display: flex;
        align-items: center;
        gap: 0.55rem;
    }
    .hero-dot {
        width: 8px;
        height: 8px;
        border-radius: 9999px;
        background: rgba(255, 255, 255, 0.45);
        border: none;
        padding: 0;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .hero-dot.active {
        width: 26px;
        background: #FFFFFF;
    }
    .hero-content h1 {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: clamp(2rem, 5vw, 3.5rem);
        letter-spacing: 0.08em;
        margin-bottom: 0.75rem;
        text-shadow: 0 2px 20px rgba(0,0,0,0.3);
    }
    .hero-content p {
        font-size: clamp(0.85rem, 1.5vw, 1.05rem);
        letter-spacing: 0.15em;
        text-transform: uppercase;
        opacity: 0.85;
        margin-bottom: 2rem;
    }
    .hero-btn {
        display: inline-block;
        padding: 0.9rem 2.8rem;
        border: 2px solid white;
        color: white;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.25em;
        text-transform: uppercase;
        text-decoration: none;
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        position: relative;
        overflow: hidden;
    }
    .hero-btn::before {
        content: '';
        position: absolute;
        inset: 0;
        background: white;
        transform: translateY(100%);
        transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    .hero-btn:hover::before {
        transform: translateY(0);
    }
    .hero-btn span {
        position: relative;
        z-index: 1;
        transition: color 0.4s ease;
    }
    .hero-btn:hover span {
        color: #1B2A4A;
    }

    /* ===== Brand Product Slider ===== */
    .brand-slider-wrapper {
        position: relative;
        overflow: hidden;
    }
    .brand-slider-track {
        display: flex;
        transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        cursor: grab;
        gap: 1.25rem;
    }
    .brand-slider-track:active {
        cursor: grabbing;
    }
    .brand-slide {
        flex: 0 0 calc(50% - 0.625rem);
        position: relative;
        overflow: hidden;
        border-radius: 0.75rem;
        aspect-ratio: 3/4;
    }
    @media (min-width: 768px) {
        .brand-slide {
            flex: 0 0 calc(33.333% - 0.833rem);
        }
    }
    @media (min-width: 1024px) {
        .brand-slide {
            flex: 0 0 calc(25% - 0.9375rem);
        }
    }
    .brand-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    .brand-slide:hover img {
        transform: scale(1.08);
    }
    .brand-slide-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(16, 27, 48, 0.75) 0%, transparent 50%);
        opacity: 0;
        transition: opacity 0.4s ease;
    }
    .brand-slide:hover .brand-slide-overlay {
        opacity: 1;
    }
    .brand-slide-info {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 1.5rem;
        color: white;
        transform: translateY(10px);
        opacity: 0;
        transition: all 0.4s ease 0.1s;
    }
    .brand-slide:hover .brand-slide-info {
        transform: translateY(0);
        opacity: 1;
    }
    .slider-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: white/90;
        backdrop-filter: blur(8px);
        background: rgba(255,255,255,0.92);
        border: 1px solid rgba(0,0,0,0.06);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        box-shadow: 0 4px 20px rgba(0,0,0,0.12);
        transition: all 0.3s ease;
    }
    .slider-btn:hover {
        background: #1B2A4A;
        color: white;
        box-shadow: 0 6px 25px rgba(27,42,74,0.3);
    }
    .slider-btn.prev { left: 12px; }
    .slider-btn.next { right: 12px; }

    /* ===== Product Card ===== */
    .product-card {
        position: relative;
        overflow: hidden;
        border-radius: 0.75rem;
        background: white;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    .product-card:hover {
        box-shadow: 0 12px 40px rgba(27,42,74,0.12);
        transform: translateY(-6px);
    }
    .product-card-img {
        aspect-ratio: 3/4;
        overflow: hidden;
        position: relative;
    }
    .product-card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    .product-card:hover .product-card-img img {
        transform: scale(1.06);
    }
    .product-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 4px 12px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        border-radius: 4px;
        z-index: 2;
    }
    .badge-new {
        background: #1B2A4A;
        color: white;
    }
    .badge-sale {
        background: #DC2626;
        color: white;
    }
    .quick-actions {
        position: absolute;
        bottom: 12px;
        left: 12px;
        right: 12px;
        display: flex;
        gap: 8px;
        transform: translateY(20px);
        opacity: 0;
        transition: all 0.35s ease;
    }
    .product-card:hover .quick-actions {
        transform: translateY(0);
        opacity: 1;
    }
    .quick-action-btn {
        flex: 1;
        padding: 10px;
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(4px);
        border: 1px solid rgba(0,0,0,0.06);
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        cursor: pointer;
        text-align: center;
        transition: all 0.25s ease;
        color: #1B2A4A;
    }
    .quick-action-btn:hover {
        background: #1B2A4A;
        color: white;
    }
    .product-card-body {
        padding: 1rem 1.25rem 1.25rem;
    }
    .wishlist-btn {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 36px;
        height: 36px;
        background: rgba(255,255,255,0.9);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        z-index: 2;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .wishlist-btn:hover {
        background: #DC2626;
        transform: scale(1.1);
    }
    .wishlist-btn:hover svg {
        stroke: white;
    }

    /* ===== Section Heading ===== */
    .section-heading {
        text-align: center;
        margin-bottom: 3rem;
    }
    .section-heading h2 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(1.5rem, 3vw, 2.25rem);
        font-weight: 700;
        color: #1B2A4A;
        margin-bottom: 0.5rem;
    }
    .section-heading .divider {
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, #2563EB, #1B2A4A);
        margin: 0.75rem auto;
        border-radius: 2px;
    }
    .section-heading p {
        color: #64748b;
        font-size: 0.875rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    /* ===== Collection Grid ===== */
    .collection-card {
        position: relative;
        overflow: hidden;
        border-radius: 1rem;
        aspect-ratio: 4/5;
        cursor: pointer;
    }
    .collection-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    .collection-card:hover img {
        transform: scale(1.08);
    }
    .collection-card-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(16, 27, 48, 0.8) 0%, rgba(16, 27, 48, 0.2) 40%, transparent 70%);
        transition: background 0.4s ease;
    }
    .collection-card:hover .collection-card-overlay {
        background: linear-gradient(to top, rgba(16, 27, 48, 0.9) 0%, rgba(16, 27, 48, 0.35) 50%, rgba(16, 27, 48, 0.1) 100%);
    }
    .collection-card-content {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 2rem;
        color: white;
    }
    .collection-card-content h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1.35rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    .collection-card-content p {
        font-size: 0.75rem;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        opacity: 0.7;
        margin-bottom: 1rem;
    }
    .collection-cta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: white;
        opacity: 0;
        transform: translateY(10px);
        transition: all 0.4s ease;
    }
    .collection-card:hover .collection-cta {
        opacity: 1;
        transform: translateY(0);
    }
    .collection-cta svg {
        transition: transform 0.3s ease;
    }
    .collection-card:hover .collection-cta svg {
        transform: translateX(4px);
    }

    /* ===== Marquee Banner ===== */
    .marquee-banner {
        background: #1B2A4A;
        color: white;
        overflow: hidden;
        padding: 1rem 0;
    }
    .marquee-track {
        display: flex;
        animation: marquee 25s linear infinite;
        white-space: nowrap;
    }
    .marquee-track span {
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.25em;
        text-transform: uppercase;
        padding: 0 2rem;
        opacity: 0.8;
    }
    .marquee-track span::after {
        content: '✦';
        margin-left: 2rem;
        opacity: 0.4;
    }
    @keyframes marquee {
        from { transform: translateX(0); }
        to { transform: translateX(-50%); }
    }

    /* ===== Fade In Animation ===== */
    .fade-in-up {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.7s ease-out, transform 0.7s ease-out;
    }
    .fade-in-up.visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>
@endpush

@section('content')

    {{-- ===== HERO BANNER SECTION (Auto-Sliding 3 Thumbnail Berulang Tanpa Henti) ===== --}}
    <section class="hero-section" id="hero-banner" x-data="heroSlider()">
        <div
            class="hero-slider-track"
            :style="`transform: translateX(-${currentSlide * 25}%); transition: ${useTransition ? 'transform 0.9s cubic-bezier(0.25, 0.46, 0.45, 0.94)' : 'none'};`"
        >
            <div class="hero-slide">
                <img src="{{ asset('images/banners/hero-slide-1.jpg') }}?v=hd" alt="Fervent Apparel - Editorial Collection 1" loading="eager" decoding="sync">
            </div>
            <div class="hero-slide">
                <img src="{{ asset('images/banners/hero-slide-2.jpg') }}?v=hd" alt="Fervent Apparel - Winter Collection 2" loading="eager" decoding="sync">
            </div>
            <div class="hero-slide">
                <img src="{{ asset('images/banners/hero-slide-3.jpg') }}?v=hd" alt="Fervent Apparel - Urban Newsstand Editorial 3" loading="eager" decoding="sync">
            </div>
            {{-- Clone slide pertama untuk transisi berputar mulus tanpa mundur --}}
            <div class="hero-slide" aria-hidden="true">
                <img src="{{ asset('images/banners/hero-slide-1.jpg') }}?v=hd" alt="" loading="lazy" decoding="sync">
            </div>
        </div>

        <div class="hero-content">
            <a href="#new-release" class="hero-btn">
                <span>Discover Now</span>
            </a>
        </div>

        <div class="hero-dots" aria-label="Navigasi Slide Banner">
            <template x-for="dotIdx in [0, 1, 2]" :key="dotIdx">
                <button
                    type="button"
                    class="hero-dot"
                    :class="{ 'active': (currentSlide % 3) === dotIdx }"
                    @click="goTo(dotIdx)"
                    :aria-label="'Slide ' + (dotIdx + 1)"
                ></button>
            </template>
        </div>
    </section>

    {{-- ===== MARQUEE RUNNING TEXT ===== --}}
    <div class="marquee-banner">
        <div class="marquee-track">
            <span>Free Shipping Over Rp500.000</span>
            <span>Premium Quality Materials</span>
            <span>New Arrivals Weekly</span>
            <span>14 Days Easy Return</span>
            <span>Exclusive Member Deals</span>
            <span>Contemporary Luxury Fashion</span>
            <span>Free Shipping Over Rp500.000</span>
            <span>Premium Quality Materials</span>
            <span>New Arrivals Weekly</span>
            <span>14 Days Easy Return</span>
            <span>Exclusive Member Deals</span>
            <span>Contemporary Luxury Fashion</span>
        </div>
    </div>

    {{-- ===== BRAND PRODUCT SLIDER SECTION ===== --}}
    <section class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto fade-in-up" id="brand-slider">
        <div class="section-heading">
            <p>Curated For You</p>
            <h2>Brand Highlights</h2>
            <div class="divider"></div>
        </div>

        <div class="brand-slider-wrapper" x-data="brandSlider()">
            <button class="slider-btn prev" @click="prev()" :class="{ 'opacity-30 pointer-events-none': currentIndex === 0 }">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button class="slider-btn next" @click="next()" :class="{ 'opacity-30 pointer-events-none': currentIndex >= maxIndex }">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>

            <div class="brand-slider-track" :style="'transform: translateX(-' + (currentIndex * slideWidth) + 'px)'">
                {{-- Slide 1 --}}
                <a href="{{ route('products.show', 'structured-azure-wrap-blazer-1') }}" class="brand-slide block">
                    <img src="{{ asset('images/products/blazer-navy.jpg') }}" alt="Navy Tailored Blazer" loading="lazy">
                    <div class="brand-slide-overlay"></div>
                    <div class="brand-slide-info">
                        <p class="text-xs font-semibold tracking-widest uppercase opacity-70 mb-1">Women's Blazer</p>
                        <h3 class="text-lg font-bold">Navy Tailored Blazer</h3>
                        <p class="text-sm mt-1 opacity-80">Rp 1.299.000</p>
                    </div>
                </a>

                {{-- Slide 2 --}}
                <a href="{{ route('products.show', 'draped-poplin-midi-dress-2') }}" class="brand-slide block">
                    <img src="{{ asset('images/products/dress-cream.jpg') }}" alt="Cream Silk Maxi Dress" loading="lazy">
                    <div class="brand-slide-overlay"></div>
                    <div class="brand-slide-info">
                        <p class="text-xs font-semibold tracking-widest uppercase opacity-70 mb-1">Dresses</p>
                        <h3 class="text-lg font-bold">Cream Silk Maxi Dress</h3>
                        <p class="text-sm mt-1 opacity-80">Rp 1.899.000</p>
                    </div>
                </a>

                {{-- Slide 3 --}}
                <a href="{{ route('products.show', 'blazer-structured-modern-fit-12') }}" class="brand-slide block">
                    <img src="{{ asset('images/products/suit-charcoal.jpg') }}" alt="Charcoal Modern Suit" loading="lazy">
                    <div class="brand-slide-overlay"></div>
                    <div class="brand-slide-info">
                        <p class="text-xs font-semibold tracking-widest uppercase opacity-70 mb-1">Men's Suit</p>
                        <h3 class="text-lg font-bold">Charcoal Modern Suit</h3>
                        <p class="text-sm mt-1 opacity-80">Rp 2.499.000</p>
                    </div>
                </a>

                {{-- Slide 4 --}}
                <a href="{{ route('products.show', 'tailored-wool-trench-coat-7') }}" class="brand-slide block">
                    <img src="{{ asset('images/products/coat-camel.jpg') }}" alt="Camel Wool Overcoat" loading="lazy">
                    <div class="brand-slide-overlay"></div>
                    <div class="brand-slide-info">
                        <p class="text-xs font-semibold tracking-widest uppercase opacity-70 mb-1">Outerwear</p>
                        <h3 class="text-lg font-bold">Camel Wool Overcoat</h3>
                        <p class="text-sm mt-1 opacity-80">Rp 1.799.000</p>
                    </div>
                </a>

                {{-- Slide 5 --}}
                <a href="{{ route('products.show', 'coastal-breeze-knit-top-6') }}" class="brand-slide block">
                    <img src="{{ asset('images/products/blouse-rose.jpg') }}" alt="Rose Satin Blouse" loading="lazy">
                    <div class="brand-slide-overlay"></div>
                    <div class="brand-slide-info">
                        <p class="text-xs font-semibold tracking-widest uppercase opacity-70 mb-1">Tops</p>
                        <h3 class="text-lg font-bold">Rose Satin Blouse</h3>
                        <p class="text-sm mt-1 opacity-80">Rp 749.000</p>
                    </div>
                </a>

                {{-- Slide 6 (repeat untuk continuous feel) --}}
                <a href="{{ route('products.show', 'structured-azure-wrap-blazer-1') }}" class="brand-slide block">
                    <img src="{{ asset('images/products/blazer-navy.jpg') }}" alt="Structured Power Blazer" loading="lazy">
                    <div class="brand-slide-overlay"></div>
                    <div class="brand-slide-info">
                        <p class="text-xs font-semibold tracking-widest uppercase opacity-70 mb-1">Power Dressing</p>
                        <h3 class="text-lg font-bold">Structured Power Blazer</h3>
                        <p class="text-sm mt-1 opacity-80">Rp 1.499.000</p>
                    </div>
                </a>

                {{-- Slide 7 --}}
                <a href="{{ route('products.show', 'midnight-velvet-evening-gown-5') }}" class="brand-slide block">
                    <img src="{{ asset('images/products/dress-cream.jpg') }}" alt="Ivory Evening Gown" loading="lazy">
                    <div class="brand-slide-overlay"></div>
                    <div class="brand-slide-info">
                        <p class="text-xs font-semibold tracking-widest uppercase opacity-70 mb-1">Evening Wear</p>
                        <h3 class="text-lg font-bold">Ivory Evening Gown</h3>
                        <p class="text-sm mt-1 opacity-80">Rp 2.299.000</p>
                    </div>
                </a>

                {{-- Slide 8 --}}
                <a href="{{ route('products.show', 'blazer-structured-modern-fit-12') }}" class="brand-slide block">
                    <img src="{{ asset('images/products/suit-charcoal.jpg') }}" alt="Slim Fit Tuxedo" loading="lazy">
                    <div class="brand-slide-overlay"></div>
                    <div class="brand-slide-info">
                        <p class="text-xs font-semibold tracking-widest uppercase opacity-70 mb-1">Formal</p>
                        <h3 class="text-lg font-bold">Slim Fit Tuxedo Set</h3>
                        <p class="text-sm mt-1 opacity-80">Rp 3.199.000</p>
                    </div>
                </a>
            </div>

            {{-- Dot Indicators --}}
            <div class="flex justify-center mt-6 gap-2">
                <template x-for="i in totalDots" :key="i">
                    <button
                        @click="goTo(i - 1)"
                        class="w-2.5 h-2.5 rounded-full transition-all duration-300"
                        :class="currentIndex === (i - 1) ? 'bg-[#1B2A4A] w-8' : 'bg-slate-300 hover:bg-slate-400'"
                    ></button>
                </template>
            </div>
        </div>
    </section>

    {{-- ===== NEW RELEASE SECTION (10 PRODUK PALING BARU DITAMBAHKAN) ===== --}}
    <section class="bg-slate-50 py-16 px-4 sm:px-6 lg:px-8 fade-in-up" id="new-release">
        <div class="max-w-7xl mx-auto">
            <div class="section-heading">
                <p>Just Dropped • 10 Produk Terbaru</p>
                <h2>New Release</h2>
                <div class="divider"></div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 md:gap-5">
                @if(!empty($newReleaseProducts))
                    @foreach($newReleaseProducts as $nrProduct)
                        <div class="product-card" x-data="{ wishlisted: false }">
                            <div class="product-card-img">
                                <button
                                    type="button"
                                    @click.prevent.stop="$dispatch('anywear-tryon', {
                                        id: {{ (int) $nrProduct['id'] }},
                                        name: '{{ addslashes($nrProduct['name']) }}',
                                        image: '{{ $nrProduct['image'] }}',
                                        brand: '{{ addslashes($nrProduct['brand']) }}',
                                        price: '{{ number_format($nrProduct['price'], 0, ',', '.') }}',
                                        url: '{{ route('products.show', $nrProduct['slug']) }}'
                                    })"
                                    class="absolute top-3 left-3 z-20 bg-white/95 hover:bg-white text-slate-900 px-2.5 py-1 rounded-full text-[10px] font-bold tracking-tight shadow-md border border-slate-200/90 flex items-center gap-1 transition-all duration-200 hover:scale-105 active:scale-95 cursor-pointer backdrop-blur-xs group"
                                    title="Coba Baju di Kamera Real-Time"
                                >
                                    <span class="text-xs font-bold leading-none text-slate-800 group-hover:rotate-90 transition-transform duration-200">+</span>
                                    <span>Virtual Try-On</span>
                                </button>
                                @if(!empty($nrProduct['discount']))
                                    <span class="product-badge badge-sale" style="top: 42px;">-{{ $nrProduct['discount'] }}%</span>
                                @else
                                    <span class="product-badge badge-new" style="top: 42px;">{{ $nrProduct['badge'] ?? 'New' }}</span>
                                @endif
                                <button type="button" @click="wishlisted = !wishlisted" class="wishlist-btn" :class="wishlisted ? '!bg-red-50 !text-[#DC2626]' : ''" title="Tambah ke Favorit">
                                    <svg class="w-4 h-4" :fill="wishlisted ? '#DC2626' : 'none'" :stroke="wishlisted ? '#DC2626' : '#1B2A4A'" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                </button>
                                <a href="{{ route('products.show', $nrProduct['slug']) }}">
                                    <img src="{{ $nrProduct['image'] }}" alt="{{ $nrProduct['name'] }}" loading="lazy">
                                </a>
                                <div class="quick-actions">
                                    <button type="button" onclick="quickAddToCart({{ (int) $nrProduct['id'] }}, '{{ addslashes($nrProduct['name']) }}')" class="quick-action-btn">+ Keranjang</button>
                                    <a href="{{ route('products.show', $nrProduct['slug']) }}" class="quick-action-btn text-center leading-normal">Lihat</a>
                                </div>
                            </div>
                            <div class="product-card-body">
                                <p class="text-xs text-slate-400 font-semibold tracking-wider uppercase mb-1 truncate">{{ $nrProduct['category'] }}</p>
                                <a href="{{ route('products.show', $nrProduct['slug']) }}" class="hover:text-[#2563EB] transition">
                                    <h3 class="text-sm font-bold text-[#1B2A4A] leading-snug mb-1 line-clamp-1">{{ $nrProduct['name'] }}</h3>
                                </a>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-bold {{ !empty($nrProduct['discount']) ? 'text-[#DC2626]' : 'text-[#1B2A4A]' }}">
                                        Rp {{ number_format($nrProduct['price'], 0, ',', '.') }}
                                    </span>
                                    @if(!empty($nrProduct['originalPrice']))
                                        <span class="text-xs text-slate-400 line-through">
                                            Rp {{ number_format($nrProduct['originalPrice'], 0, ',', '.') }}
                                        </span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-1 mt-2">
                                    @foreach(array_slice($nrProduct['colors'] ?? ['#1B2A4A'], 0, 4) as $hex)
                                        <div class="w-4 h-4 rounded-full border-2 border-slate-200 cursor-pointer" style="background-color: {{ $hex }};" title="{{ $hex }}"></div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                {{-- Product 1 --}}
                <div class="product-card" x-data="{ wishlisted: false }">
                    <div class="product-card-img">
                        <button
                            type="button"
                            @click.prevent.stop="$dispatch('anywear-tryon', {
                                id: 1,
                                name: 'Navy Tailored Blazer Premium',
                                image: '{{ asset('images/products/blazer-navy.jpg') }}',
                                brand: 'FERVENT ATELIER',
                                price: '1.299.000',
                                url: '{{ route('products.show', 'structured-azure-wrap-blazer-1') }}'
                            })"
                            class="absolute top-3 left-3 z-20 bg-white/95 hover:bg-white text-slate-900 px-2.5 py-1 rounded-full text-[10px] font-bold tracking-tight shadow-md border border-slate-200/90 flex items-center gap-1 transition-all duration-200 hover:scale-105 active:scale-95 cursor-pointer backdrop-blur-xs group"
                            title="Coba Baju di Kamera Real-Time"
                        >
                            <span class="text-xs font-bold leading-none text-slate-800 group-hover:rotate-90 transition-transform duration-200">+</span>
                            <span>Virtual Try-On</span>
                        </button>
                        <span class="product-badge badge-new" style="top: 42px;">New</span>
                        <button type="button" @click="wishlisted = !wishlisted" class="wishlist-btn" :class="wishlisted ? '!bg-red-50 !text-[#DC2626]' : ''" title="Tambah ke Favorit">
                            <svg class="w-4 h-4" :fill="wishlisted ? '#DC2626' : 'none'" :stroke="wishlisted ? '#DC2626' : '#1B2A4A'" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        <a href="{{ route('products.show', 'structured-azure-wrap-blazer-1') }}">
                            <img src="{{ asset('images/products/blazer-navy.jpg') }}" alt="Navy Tailored Blazer" loading="lazy">
                        </a>
                        <div class="quick-actions">
                            <button type="button" onclick="quickAddToCart(1, 'Navy Tailored Blazer Premium')" class="quick-action-btn">+ Keranjang</button>
                            <a href="{{ route('products.show', 'structured-azure-wrap-blazer-1') }}" class="quick-action-btn text-center leading-normal">Lihat</a>
                        </div>
                    </div>
                    <div class="product-card-body">
                        <p class="text-xs text-slate-400 font-semibold tracking-wider uppercase mb-1">Women's Blazer</p>
                        <a href="{{ route('products.show', 'structured-azure-wrap-blazer-1') }}" class="hover:text-[#2563EB] transition">
                            <h3 class="text-sm font-bold text-[#1B2A4A] leading-snug mb-1">Navy Tailored Blazer Premium</h3>
                        </a>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-[#1B2A4A]">Rp 1.299.000</span>
                        </div>
                        <div class="flex items-center gap-1 mt-2">
                            <div class="w-4 h-4 rounded-full bg-[#1B2A4A] border-2 border-slate-200 cursor-pointer" title="Navy"></div>
                            <div class="w-4 h-4 rounded-full bg-black border-2 border-slate-200 cursor-pointer" title="Black"></div>
                            <div class="w-4 h-4 rounded-full bg-slate-400 border-2 border-slate-200 cursor-pointer" title="Grey"></div>
                        </div>
                    </div>
                </div>

                {{-- Product 2 --}}
                <div class="product-card" x-data="{ wishlisted: false }">
                    <div class="product-card-img">
                        <button
                            type="button"
                            @click.prevent.stop="$dispatch('anywear-tryon', {
                                id: 2,
                                name: 'Cream Silk Flowing Dress',
                                image: '{{ asset('images/products/dress-cream.jpg') }}',
                                brand: 'STUDIO 94',
                                price: '1.899.000',
                                url: '{{ route('products.show', 'draped-poplin-midi-dress-2') }}'
                            })"
                            class="absolute top-3 left-3 z-20 bg-white/95 hover:bg-white text-slate-900 px-2.5 py-1 rounded-full text-[10px] font-bold tracking-tight shadow-md border border-slate-200/90 flex items-center gap-1 transition-all duration-200 hover:scale-105 active:scale-95 cursor-pointer backdrop-blur-xs group"
                            title="Coba Baju di Kamera Real-Time"
                        >
                            <span class="text-xs font-bold leading-none text-slate-800 group-hover:rotate-90 transition-transform duration-200">+</span>
                            <span>Virtual Try-On</span>
                        </button>
                        <span class="product-badge badge-new" style="top: 42px;">New</span>
                        <button type="button" @click="wishlisted = !wishlisted" class="wishlist-btn" :class="wishlisted ? '!bg-red-50 !text-[#DC2626]' : ''" title="Tambah ke Favorit">
                            <svg class="w-4 h-4" :fill="wishlisted ? '#DC2626' : 'none'" :stroke="wishlisted ? '#DC2626' : '#1B2A4A'" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        <a href="{{ route('products.show', 'draped-poplin-midi-dress-2') }}">
                            <img src="{{ asset('images/products/dress-cream.jpg') }}" alt="Cream Silk Maxi Dress" loading="lazy">
                        </a>
                        <div class="quick-actions">
                            <button type="button" onclick="quickAddToCart(2, 'Cream Silk Flowing Dress')" class="quick-action-btn">+ Keranjang</button>
                            <a href="{{ route('products.show', 'draped-poplin-midi-dress-2') }}" class="quick-action-btn text-center leading-normal">Lihat</a>
                        </div>
                    </div>
                    <div class="product-card-body">
                        <p class="text-xs text-slate-400 font-semibold tracking-wider uppercase mb-1">Dresses</p>
                        <a href="{{ route('products.show', 'draped-poplin-midi-dress-2') }}" class="hover:text-[#2563EB] transition">
                            <h3 class="text-sm font-bold text-[#1B2A4A] leading-snug mb-1">Cream Silk Flowing Dress</h3>
                        </a>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-[#1B2A4A]">Rp 1.899.000</span>
                        </div>
                        <div class="flex items-center gap-1 mt-2">
                            <div class="w-4 h-4 rounded-full bg-[#F5F0E8] border-2 border-slate-200 cursor-pointer" title="Cream"></div>
                            <div class="w-4 h-4 rounded-full bg-[#F8C8DC] border-2 border-slate-200 cursor-pointer" title="Blush"></div>
                        </div>
                    </div>
                </div>

                {{-- Product 3 --}}
                <div class="product-card" x-data="{ wishlisted: false }">
                    <div class="product-card-img">
                        <button
                            type="button"
                            @click.prevent.stop="$dispatch('anywear-tryon', {
                                id: 7,
                                name: 'Camel Premium Wool Coat',
                                image: '{{ asset('images/products/coat-camel.jpg') }}',
                                brand: 'STUDIO 94',
                                price: '1.799.000',
                                url: '{{ route('products.show', 'tailored-wool-trench-coat-7') }}'
                            })"
                            class="absolute top-3 left-3 z-20 bg-white/95 hover:bg-white text-slate-900 px-2.5 py-1 rounded-full text-[10px] font-bold tracking-tight shadow-md border border-slate-200/90 flex items-center gap-1 transition-all duration-200 hover:scale-105 active:scale-95 cursor-pointer backdrop-blur-xs group"
                            title="Coba Baju di Kamera Real-Time"
                        >
                            <span class="text-xs font-bold leading-none text-slate-800 group-hover:rotate-90 transition-transform duration-200">+</span>
                            <span>Virtual Try-On</span>
                        </button>
                        <span class="product-badge badge-new" style="top: 42px;">New</span>
                        <button type="button" @click="wishlisted = !wishlisted" class="wishlist-btn" :class="wishlisted ? '!bg-red-50 !text-[#DC2626]' : ''" title="Tambah ke Favorit">
                            <svg class="w-4 h-4" :fill="wishlisted ? '#DC2626' : 'none'" :stroke="wishlisted ? '#DC2626' : '#1B2A4A'" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        <a href="{{ route('products.show', 'tailored-wool-trench-coat-7') }}">
                            <img src="{{ asset('images/products/coat-camel.jpg') }}" alt="Camel Wool Overcoat" loading="lazy">
                        </a>
                        <div class="quick-actions">
                            <button type="button" onclick="quickAddToCart(7, 'Camel Premium Wool Coat')" class="quick-action-btn">+ Keranjang</button>
                            <a href="{{ route('products.show', 'tailored-wool-trench-coat-7') }}" class="quick-action-btn text-center leading-normal">Lihat</a>
                        </div>
                    </div>
                    <div class="product-card-body">
                        <p class="text-xs text-slate-400 font-semibold tracking-wider uppercase mb-1">Outerwear</p>
                        <a href="{{ route('products.show', 'tailored-wool-trench-coat-7') }}" class="hover:text-[#2563EB] transition">
                            <h3 class="text-sm font-bold text-[#1B2A4A] leading-snug mb-1">Camel Premium Wool Coat</h3>
                        </a>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-[#1B2A4A]">Rp 1.799.000</span>
                        </div>
                        <div class="flex items-center gap-1 mt-2">
                            <div class="w-4 h-4 rounded-full bg-[#C19A6B] border-2 border-slate-200 cursor-pointer" title="Camel"></div>
                            <div class="w-4 h-4 rounded-full bg-black border-2 border-slate-200 cursor-pointer" title="Black"></div>
                        </div>
                    </div>
                </div>

                {{-- Product 4 --}}
                <div class="product-card" x-data="{ wishlisted: false }">
                    <div class="product-card-img">
                        <button
                            type="button"
                            @click.prevent.stop="$dispatch('anywear-tryon', {
                                id: 6,
                                name: 'Rose Satin Luxe Blouse',
                                image: '{{ asset('images/products/blouse-rose.jpg') }}',
                                brand: 'FERVENT BASICS',
                                price: '524.000',
                                url: '{{ route('products.show', 'coastal-breeze-knit-top-6') }}'
                            })"
                            class="absolute top-3 left-3 z-20 bg-white/95 hover:bg-white text-slate-900 px-2.5 py-1 rounded-full text-[10px] font-bold tracking-tight shadow-md border border-slate-200/90 flex items-center gap-1 transition-all duration-200 hover:scale-105 active:scale-95 cursor-pointer backdrop-blur-xs group"
                            title="Coba Baju di Kamera Real-Time"
                        >
                            <span class="text-xs font-bold leading-none text-slate-800 group-hover:rotate-90 transition-transform duration-200">+</span>
                            <span>Virtual Try-On</span>
                        </button>
                        <span class="product-badge badge-sale" style="top: 42px;">-30%</span>
                        <button type="button" @click="wishlisted = !wishlisted" class="wishlist-btn" :class="wishlisted ? '!bg-red-50 !text-[#DC2626]' : ''" title="Tambah ke Favorit">
                            <svg class="w-4 h-4" :fill="wishlisted ? '#DC2626' : 'none'" :stroke="wishlisted ? '#DC2626' : '#1B2A4A'" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        <a href="{{ route('products.show', 'coastal-breeze-knit-top-6') }}">
                            <img src="{{ asset('images/products/blouse-rose.jpg') }}" alt="Rose Satin Blouse" loading="lazy">
                        </a>
                        <div class="quick-actions">
                            <button type="button" onclick="quickAddToCart(6, 'Rose Satin Luxe Blouse')" class="quick-action-btn">+ Keranjang</button>
                            <a href="{{ route('products.show', 'coastal-breeze-knit-top-6') }}" class="quick-action-btn text-center leading-normal">Lihat</a>
                        </div>
                    </div>
                    <div class="product-card-body">
                        <p class="text-xs text-slate-400 font-semibold tracking-wider uppercase mb-1">Tops & Blouses</p>
                        <a href="{{ route('products.show', 'coastal-breeze-knit-top-6') }}" class="hover:text-[#2563EB] transition">
                            <h3 class="text-sm font-bold text-[#1B2A4A] leading-snug mb-1">Rose Satin Luxe Blouse</h3>
                        </a>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-[#DC2626]">Rp 524.000</span>
                            <span class="text-xs text-slate-400 line-through">Rp 749.000</span>
                        </div>
                        <div class="flex items-center gap-1 mt-2">
                            <div class="w-4 h-4 rounded-full bg-[#D4A0A0] border-2 border-slate-200 cursor-pointer" title="Rose"></div>
                            <div class="w-4 h-4 rounded-full bg-white border-2 border-slate-200 cursor-pointer" title="White"></div>
                            <div class="w-4 h-4 rounded-full bg-[#1B2A4A] border-2 border-slate-200 cursor-pointer" title="Navy"></div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            {{-- View All Button --}}
            <div class="text-center mt-10">
                <a href="{{ route('new-release.index') }}" class="inline-block px-10 py-3.5 bg-[#1B2A4A] text-white text-xs font-bold tracking-[0.2em] uppercase rounded-lg hover:bg-[#243B66] transition-all duration-300 hover:shadow-lg hover:shadow-navy-800/20 hover:-translate-y-0.5">
                    Lihat Semua 10 Produk Terbaru
                </a>
            </div>
        </div>
    </section>

    {{-- ===== ALL COLLECTION SECTION ===== --}}
    <section class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto fade-in-up" id="all-collection">
        <div class="section-heading">
            <p>Explore Our World</p>
            <h2>All Collection</h2>
            <div class="divider"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {{-- Collection 1: Women --}}
            <a href="{{ route('products.index', ['category' => 'women']) }}" class="collection-card block lg:col-span-2 lg:row-span-2" style="aspect-ratio: auto; min-height: 500px;">
                <img src="{{ asset('images/products/dress-cream.jpg') }}" alt="Women's Collection">
                <div class="collection-card-overlay"></div>
                <div class="collection-card-content">
                    <p>48 Products</p>
                    <h3>Women's Collection</h3>
                    <div class="collection-cta">
                        <span>Explore Collection</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </div>
                </div>
            </a>

            {{-- Collection 2: Men --}}
            <a href="{{ route('men.index') }}" class="collection-card block">
                <img src="{{ asset('images/products/suit-charcoal.jpg') }}" alt="Men's Collection">
                <div class="collection-card-overlay"></div>
                <div class="collection-card-content">
                    <p>32 Products</p>
                    <h3>Men's Collection</h3>
                    <div class="collection-cta">
                        <span>Explore Collection</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </div>
                </div>
            </a>

            {{-- Collection 3: Outerwear --}}
            <a href="{{ route('products.index', ['category' => 'outerwear']) }}" class="collection-card block">
                <img src="{{ asset('images/products/coat-camel.jpg') }}" alt="Outerwear & Coats">
                <div class="collection-card-overlay"></div>
                <div class="collection-card-content">
                    <p>18 Products</p>
                    <h3>Outerwear & Coats</h3>
                    <div class="collection-cta">
                        <span>Explore Collection</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </div>
                </div>
            </a>
        </div>

        {{-- Bottom Row: 3 smaller collections --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-6">
            {{-- Blazers --}}
            <a href="{{ route('products.index', ['q' => 'Blazer']) }}" class="collection-card block" style="aspect-ratio: 1/1;">
                <img src="{{ asset('images/products/blazer-navy.jpg') }}" alt="Blazers & Suits">
                <div class="collection-card-overlay"></div>
                <div class="collection-card-content">
                    <p>24 Products</p>
                    <h3>Blazers & Suits</h3>
                    <div class="collection-cta">
                        <span>Explore</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </div>
                </div>
            </a>

            {{-- Tops & Blouses --}}
            <a href="{{ route('products.index', ['category' => 'tops']) }}" class="collection-card block" style="aspect-ratio: 1/1;">
                <img src="{{ asset('images/products/blouse-rose.jpg') }}" alt="Tops & Blouses">
                <div class="collection-card-overlay"></div>
                <div class="collection-card-content">
                    <p>36 Products</p>
                    <h3>Tops & Blouses</h3>
                    <div class="collection-cta">
                        <span>Explore</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </div>
                </div>
            </a>

            {{-- Dresses --}}
            <a href="{{ route('products.index', ['category' => 'dresses']) }}" class="collection-card block" style="aspect-ratio: 1/1;">
                <img src="{{ asset('images/products/dress-cream.jpg') }}" alt="Dresses & Gowns">
                <div class="collection-card-overlay"></div>
                <div class="collection-card-content">
                    <p>20 Products</p>
                    <h3>Dresses & Gowns</h3>
                    <div class="collection-cta">
                        <span>Explore</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </div>
                </div>
            </a>
        </div>
    </section>

    {{-- ===== EDITORIAL / BRAND STORY SECTION ===== --}}
    <section class="bg-[#1B2A4A] text-white py-20 px-4 sm:px-6 lg:px-8 fade-in-up">
        <div class="max-w-4xl mx-auto text-center">
            <p class="text-xs font-semibold tracking-[0.3em] uppercase text-blue-300 mb-4">Our Philosophy</p>
            <h2 class="font-serif text-3xl md:text-4xl font-bold leading-snug mb-6">
                "Fashion Is Not Something That Exists In Dresses Only. Fashion Is In The Sky, In The Street."
            </h2>
            <div class="w-12 h-0.5 bg-blue-400 mx-auto mb-6"></div>
            <p class="text-slate-300 text-sm leading-relaxed max-w-2xl mx-auto mb-8">
                Di Fervent Apparel, kami percaya bahwa setiap detail yang dikerjakan dengan presisi akan menghasilkan karya yang berbicara sendiri.
                Koleksi kami menggabungkan estetika kontemporer dengan kenyamanan premium untuk menemani setiap momen penting dalam hidup Anda.
            </p>
            <a href="{{ route('products.index') }}" class="inline-block px-8 py-3 border-2 border-white/40 text-white text-xs font-bold tracking-[0.2em] uppercase rounded-lg hover:bg-white hover:text-[#1B2A4A] transition-all duration-300">
                Jelajahi Semua Koleksi
            </a>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    // ===== Hero Continuous Auto-Slider Logic =====
    function heroSlider() {
        return {
            currentSlide: 0,
            totalRealSlides: 3,
            useTransition: true,
            isResetting: false,
            timer: null,

            init() {
                this.startAutoSlide();
            },

            startAutoSlide() {
                if (this.timer) clearInterval(this.timer);
                this.timer = setInterval(() => {
                    this.next();
                }, 3500);
            },

            next() {
                if (this.isResetting) return;
                this.useTransition = true;
                this.currentSlide++;

                if (this.currentSlide === this.totalRealSlides) {
                    this.isResetting = true;
                    setTimeout(() => {
                        this.useTransition = false;
                        this.currentSlide = 0;
                        requestAnimationFrame(() => {
                            requestAnimationFrame(() => {
                                this.useTransition = true;
                                this.isResetting = false;
                            });
                        });
                    }, 920);
                }
            },

            goTo(index) {
                this.isResetting = false;
                this.useTransition = true;
                this.currentSlide = index;
                this.startAutoSlide();
            }
        };
    }

    // ===== Brand Slider Logic =====
    function brandSlider() {
        return {
            currentIndex: 0,
            slideWidth: 0,
            totalSlides: 8,
            visibleSlides: 4,
            totalDots: 5,
            maxIndex: 4,

            init() {
                this.calculateDimensions();
                window.addEventListener('resize', () => this.calculateDimensions());
            },

            calculateDimensions() {
                const wrapper = this.$el.querySelector('.brand-slider-track');
                if (!wrapper) return;

                const containerWidth = this.$el.querySelector('.brand-slider-wrapper')?.offsetWidth || this.$el.offsetWidth;
                const gap = 20; // 1.25rem

                if (window.innerWidth < 768) {
                    this.visibleSlides = 2;
                } else if (window.innerWidth < 1024) {
                    this.visibleSlides = 3;
                } else {
                    this.visibleSlides = 4;
                }

                this.slideWidth = (containerWidth - gap * (this.visibleSlides - 1)) / this.visibleSlides + gap;
                this.maxIndex = this.totalSlides - this.visibleSlides;
                this.totalDots = this.maxIndex + 1;

                if (this.currentIndex > this.maxIndex) {
                    this.currentIndex = this.maxIndex;
                }
            },

            next() {
                if (this.currentIndex < this.maxIndex) {
                    this.currentIndex++;
                }
            },

            prev() {
                if (this.currentIndex > 0) {
                    this.currentIndex--;
                }
            },

            goTo(index) {
                this.currentIndex = Math.min(index, this.maxIndex);
            }
        };
    }

    // ===== Scroll Fade-In Animation =====
    document.addEventListener('DOMContentLoaded', function() {
        const fadeEls = document.querySelectorAll('.fade-in-up');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        fadeEls.forEach(el => observer.observe(el));
    });

    // ===== Quick Add To Cart & Toast =====
    async function quickAddToCart(productId, productName) {
        try {
            const res = await fetch('{{ route('cart.add') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    produk_id: productId,
                    quantity: 1
                })
            });

            if (res.status === 401) {
                window.location.href = '{{ route('login') }}';
                return;
            }

            const json = await res.json();

            if (res.ok && json.status === 'success') {
                window.dispatchEvent(new CustomEvent('cart-updated'));
                showHomeToast('✓ ' + (json.message || `'${productName}' berhasil ditambahkan ke keranjang belanja!`));
                const badge = document.querySelector('header [x-text="cartCount"]');
                if (badge && json.cart_count) {
                    badge.textContent = json.cart_count;
                    badge.style.display = 'flex';
                }
            } else {
                showHomeToast(json.message || 'Gagal menambahkan produk ke keranjang.');
            }
        } catch (err) {
            showHomeToast('Terjadi kendala jaringan.');
        }
    }

    function showHomeToast(msg) {
        let toast = document.getElementById('home-floating-toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'home-floating-toast';
            toast.className = 'fixed bottom-20 md:bottom-8 right-4 md:right-8 z-50 bg-[#1B2A4A] text-white px-5 py-3.5 rounded-2xl shadow-2xl flex items-center gap-3 border border-slate-700 max-w-md transition-all duration-300';
            document.body.appendChild(toast);
        }
        const iconSpan = document.createElement('span');
        iconSpan.className = 'w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold text-xs shrink-0';
        iconSpan.textContent = '✓';

        const msgSpan = document.createElement('span');
        msgSpan.className = 'text-xs md:text-sm font-semibold tracking-wide flex-1';
        msgSpan.textContent = msg;

        toast.textContent = '';
        toast.appendChild(iconSpan);
        toast.appendChild(msgSpan);
        toast.style.display = 'flex';
        toast.style.opacity = '1';
        toast.style.transform = 'translateY(0)';
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(10px)';
            setTimeout(() => { toast.style.display = 'none'; }, 300);
        }, 3500);
    }
</script>
@endpush
