@extends('layout.app')

@section('title', 'Collections — FERVENT APPAREL')

@push('styles')
<style>
    /* ===== Collections Hero Section ===== */
    .collections-hero {
        position: relative;
        overflow: hidden;
        min-height: 420px;
        background: linear-gradient(135deg, #1B2A4A 0%, #243B66 40%, #101B30 100%);
    }
    .collections-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: url("{{ asset('images/products/blazer-navy.jpg') }}") center/cover no-repeat;
        opacity: 0.18;
        filter: blur(2px);
    }
    .collections-hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        padding: 5rem 1.5rem 4rem;
    }
    .collections-hero-content .breadcrumb {
        font-size: 0.7rem;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: rgba(255,255,255,0.55);
        margin-bottom: 1.5rem;
    }
    .collections-hero-content .breadcrumb a {
        color: rgba(255,255,255,0.55);
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .collections-hero-content .breadcrumb a:hover {
        color: white;
    }
    .collections-hero-content h1 {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: clamp(1.75rem, 4vw, 3rem);
        color: white;
        margin-bottom: 1rem;
        line-height: 1.2;
    }
    .collections-hero-content h1 em {
        font-style: italic;
        color: #93B5FF;
    }
    .collections-hero-content p {
        color: rgba(255,255,255,0.65);
        font-size: clamp(0.8rem, 1.2vw, 0.95rem);
        line-height: 1.7;
        max-width: 620px;
        margin: 0 auto 2rem;
    }
    .hero-stats {
        display: flex;
        justify-content: center;
        gap: 2.5rem;
        margin-top: 2rem;
    }
    .hero-stats .stat {
        text-align: center;
    }
    .hero-stats .stat-number {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        font-weight: 700;
        color: white;
    }
    .hero-stats .stat-label {
        font-size: 0.65rem;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: rgba(255,255,255,0.5);
        margin-top: 2px;
    }
    .hero-search {
        max-width: 480px;
        margin: 2rem auto 0;
        position: relative;
    }
    .hero-search input {
        width: 100%;
        padding: 0.85rem 1.25rem 0.85rem 3rem;
        border-radius: 50px;
        border: 1px solid rgba(255,255,255,0.2);
        background: rgba(255,255,255,0.08);
        backdrop-filter: blur(8px);
        color: white;
        font-size: 0.85rem;
        outline: none;
        transition: all 0.3s ease;
    }
    .hero-search input::placeholder {
        color: rgba(255,255,255,0.4);
    }
    .hero-search input:focus {
        border-color: rgba(255,255,255,0.5);
        background: rgba(255,255,255,0.12);
    }
    .hero-search svg {
        position: absolute;
        left: 1.1rem;
        top: 50%;
        transform: translateY(-50%);
        width: 18px;
        height: 18px;
        color: rgba(255,255,255,0.45);
    }

    /* ===== Featured Capsule Card ===== */
    .capsule-feature {
        position: relative;
        border-radius: 1.25rem;
        overflow: hidden;
        background: #1B2A4A;
        min-height: 380px;
        display: grid;
        grid-template-columns: 1fr;
    }
    @media (min-width: 768px) {
        .capsule-feature {
            grid-template-columns: 1.1fr 1fr;
            min-height: 420px;
        }
    }
    .capsule-feature-text {
        padding: 2.5rem 2rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        color: white;
        position: relative;
        z-index: 2;
    }
    .capsule-feature-text .tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: #93B5FF;
        margin-bottom: 1rem;
    }
    .capsule-feature-text .tag .dot {
        width: 6px;
        height: 6px;
        background: #93B5FF;
        border-radius: 50%;
        animation: pulse-dot 2s ease infinite;
    }
    @keyframes pulse-dot {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.3; }
    }
    .capsule-feature-text h2 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(1.5rem, 3vw, 2.25rem);
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: 0.75rem;
    }
    .capsule-feature-text .subtitle {
        font-size: 0.8rem;
        color: rgba(255,255,255,0.55);
        letter-spacing: 0.05em;
        margin-bottom: 1.5rem;
        line-height: 1.6;
    }
    .capsule-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .capsule-meta .meta-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.7rem;
        color: rgba(255,255,255,0.6);
    }
    .capsule-meta .meta-item svg {
        width: 14px;
        height: 14px;
        opacity: 0.7;
    }
    .capsule-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 0.75rem 1.75rem;
        background: white;
        color: #1B2A4A;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.3s ease;
        width: fit-content;
    }
    .capsule-btn:hover {
        background: #93B5FF;
        color: #1B2A4A;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(147,181,255,0.3);
    }
    .capsule-feature-images {
        position: relative;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        padding: 12px;
    }
    .capsule-feature-images .img-box {
        border-radius: 0.75rem;
        overflow: hidden;
        aspect-ratio: 3/4;
    }
    .capsule-feature-images .img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }
    .capsule-feature-images .img-box:hover img {
        transform: scale(1.06);
    }

    /* ===== Lookbook Grid Section ===== */
    .lookbook-card {
        position: relative;
        overflow: hidden;
        border-radius: 0.75rem;
        background: white;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        cursor: pointer;
    }
    .lookbook-card:hover {
        box-shadow: 0 15px 40px rgba(27,42,74,0.14);
        transform: translateY(-6px);
    }
    .lookbook-card-img {
        position: relative;
        overflow: hidden;
        aspect-ratio: 3/4;
    }
    .lookbook-card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    .lookbook-card:hover .lookbook-card-img img {
        transform: scale(1.06);
    }
    .lookbook-card-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        display: flex;
        gap: 6px;
        z-index: 3;
    }
    .lookbook-card-badge span {
        padding: 4px 10px;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        border-radius: 4px;
    }
    .badge-editorial {
        background: #1B2A4A;
        color: white;
    }
    .badge-capsule {
        background: #2563EB;
        color: white;
    }
    .badge-signature {
        background: #059669;
        color: white;
    }
    .badge-limited {
        background: #DC2626;
        color: white;
    }
    .lookbook-card-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(16, 27, 48, 0.7) 0%, transparent 55%);
        opacity: 0;
        transition: opacity 0.4s ease;
        z-index: 2;
    }
    .lookbook-card:hover .lookbook-card-overlay {
        opacity: 1;
    }
    .lookbook-card-hover-info {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 1.25rem;
        color: white;
        transform: translateY(10px);
        opacity: 0;
        transition: all 0.4s ease 0.1s;
        z-index: 3;
    }
    .lookbook-card:hover .lookbook-card-hover-info {
        transform: translateY(0);
        opacity: 1;
    }
    .lookbook-card-body {
        padding: 1rem 1.15rem 1.15rem;
    }

    /* ===== Spotlight Slider ===== */
    .spotlight-slider-wrapper {
        position: relative;
        overflow: hidden;
    }
    .spotlight-slider-track {
        display: flex;
        gap: 1rem;
        transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        cursor: grab;
    }
    .spotlight-slider-track:active {
        cursor: grabbing;
    }
    .spotlight-slide {
        flex: 0 0 calc(50% - 0.5rem);
        position: relative;
        overflow: hidden;
        border-radius: 0.75rem;
        aspect-ratio: 3/4;
    }
    @media (min-width: 768px) {
        .spotlight-slide {
            flex: 0 0 calc(33.333% - 0.667rem);
        }
    }
    @media (min-width: 1024px) {
        .spotlight-slide {
            flex: 0 0 calc(20% - 0.8rem);
        }
    }
    .spotlight-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }
    .spotlight-slide:hover img {
        transform: scale(1.08);
    }
    .spotlight-slide-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(16, 27, 48, 0.75) 0%, transparent 55%);
        opacity: 0;
        transition: opacity 0.4s ease;
    }
    .spotlight-slide:hover .spotlight-slide-overlay {
        opacity: 1;
    }
    .spotlight-slide-info {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 1.25rem;
        color: white;
        transform: translateY(8px);
        opacity: 0;
        transition: all 0.35s ease;
        z-index: 2;
    }
    .spotlight-slide:hover .spotlight-slide-info {
        transform: translateY(0);
        opacity: 1;
    }
    .spotlight-nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(255,255,255,0.92);
        border: 1px solid rgba(0,0,0,0.06);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    .spotlight-nav-btn:hover {
        background: #1B2A4A;
        color: white;
        box-shadow: 0 6px 20px rgba(27,42,74,0.3);
    }
    .spotlight-nav-btn.prev { left: 10px; }
    .spotlight-nav-btn.next { right: 10px; }

    /* ===== CTA Consultation Section ===== */
    .cta-consultation {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #1B2A4A 0%, #2563EB 100%);
        border-radius: 1.25rem;
    }
    .cta-consultation::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(147,181,255,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }
    .cta-consultation::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
        border-radius: 50%;
    }

    /* ===== Section Heading (reuse pattern) ===== */
    .col-section-heading {
        text-align: center;
        margin-bottom: 3rem;
    }
    .col-section-heading h2 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(1.5rem, 3vw, 2.25rem);
        font-weight: 700;
        color: #1B2A4A;
        margin-bottom: 0.5rem;
    }
    .col-section-heading .divider {
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, #2563EB, #1B2A4A);
        margin: 0.75rem auto;
        border-radius: 2px;
    }
    .col-section-heading p {
        color: #64748b;
        font-size: 0.875rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    /* ===== Filter Tabs ===== */
    .filter-tabs {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.5rem;
        margin-bottom: 2.5rem;
    }
    .filter-tab {
        padding: 0.55rem 1.5rem;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        border-radius: 50px;
        border: 1.5px solid #e2e8f0;
        background: transparent;
        color: #64748b;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .filter-tab:hover {
        border-color: #1B2A4A;
        color: #1B2A4A;
    }
    .filter-tab.active {
        background: #1B2A4A;
        color: white;
        border-color: #1B2A4A;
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

    {{-- ===== COLLECTIONS HERO ===== --}}
    <section class="collections-hero" id="collections-hero">
        <div class="collections-hero-content">
            <div class="breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <span class="mx-2">›</span>
                <span class="text-white/80">Collections</span>
            </div>
            <h1>Kurasi Koleksi Ekslusif: <em>Fervent World of Silhouettes</em></h1>
            <p>
                Pelajari dunia mode kontemporer melalui koleksi yang dikurasi dengan cermat — 
                setiap busana dirancang untuk memancarkan karakter dan keanggunan yang abadi.
            </p>

            {{-- Search Bar --}}
            <div class="hero-search">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" placeholder="Cari koleksi, lookbook, capsule...">
            </div>

            {{-- Stats --}}
            <div class="hero-stats">
                <div class="stat">
                    <div class="stat-number">12</div>
                    <div class="stat-label">Koleksi</div>
                </div>
                <div class="stat">
                    <div class="stat-number">96</div>
                    <div class="stat-label">Produk</div>
                </div>
                <div class="stat">
                    <div class="stat-number">04</div>
                    <div class="stat-label">Capsule</div>
                </div>
                <div class="stat">
                    <div class="stat-number">99.4%</div>
                    <div class="stat-label">Kepuasan</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== FEATURED CAPSULE COLLECTION ===== --}}
    <section class="py-14 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto fade-in-up" id="featured-capsule">
        <div class="capsule-feature">
            <div class="capsule-feature-text">
                <div class="tag">
                    <span class="dot"></span>
                    <span>New Collection · Volume 04</span>
                </div>
                <h2>Curated Capsule 2025:<br>Volume 04</h2>
                <p class="subtitle">
                    Modern Modesty & Architectural Balance — Koleksi terbaru yang menggabungkan 
                    estetika minimalis dengan potongan arsitektural yang berani. Setiap piece 
                    dirancang untuk wanita modern yang menghargai keseimbangan antara kesederhanaan 
                    dan keberanian.
                </p>
                <div class="capsule-meta">
                    <div class="meta-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>22 Pieces</span>
                    </div>
                    <div class="meta-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Limited Edition</span>
                    </div>
                    <div class="meta-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        <span>Bestseller</span>
                    </div>
                </div>
                <a href="#" class="capsule-btn">
                    <span>Jelajahi Capsule</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
            <div class="capsule-feature-images">
                <div class="img-box">
                    <img src="{{ asset('images/products/blazer-navy.jpg') }}" alt="Capsule Look 1" loading="lazy">
                </div>
                <div class="img-box">
                    <img src="{{ asset('images/products/dress-cream.jpg') }}" alt="Capsule Look 2" loading="lazy">
                </div>
                <div class="img-box hidden md:block">
                    <img src="{{ asset('images/products/coat-camel.jpg') }}" alt="Capsule Look 3" loading="lazy">
                </div>
                <div class="img-box hidden md:block">
                    <img src="{{ asset('images/products/suit-charcoal.jpg') }}" alt="Capsule Look 4" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    {{-- ===== KOLEKSI TANDA TANGAN & KURASI LOOKBOOK ===== --}}
    <section class="bg-slate-50 py-16 px-4 sm:px-6 lg:px-8 fade-in-up" id="lookbook-grid">
        <div class="max-w-7xl mx-auto">
            <div class="col-section-heading">
                <p>Signature & Curated</p>
                <h2>Koleksi Tanda Tangan & Kurasi Lookbook</h2>
                <div class="divider"></div>
            </div>

            {{-- Filter Tabs --}}
            <div class="filter-tabs" x-data="{ activeTab: 'all' }">
                <button class="filter-tab" :class="{ 'active': activeTab === 'all' }" @click="activeTab = 'all'">Semua</button>
                <button class="filter-tab" :class="{ 'active': activeTab === 'signature' }" @click="activeTab = 'signature'">Signature</button>
                <button class="filter-tab" :class="{ 'active': activeTab === 'capsule' }" @click="activeTab = 'capsule'">Capsule</button>
                <button class="filter-tab" :class="{ 'active': activeTab === 'editorial' }" @click="activeTab = 'editorial'">Editorial</button>
                <button class="filter-tab" :class="{ 'active': activeTab === 'limited' }" @click="activeTab = 'limited'">Limited Edition</button>
            </div>

            {{-- Lookbook Grid (3 columns top row, 3 columns bottom row) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                {{-- Card 1 --}}
                <div class="lookbook-card">
                    <div class="lookbook-card-img">
                        <div class="lookbook-card-badge">
                            <span class="badge-editorial">Editorial</span>
                        </div>
                        <img src="{{ asset('images/products/blazer-navy.jpg') }}" alt="Navy Power Silhouette" loading="lazy">
                        <div class="lookbook-card-overlay"></div>
                        <div class="lookbook-card-hover-info">
                            <span class="text-xs font-semibold tracking-wider uppercase opacity-70">Lihat 8 Looks →</span>
                        </div>
                    </div>
                    <div class="lookbook-card-body">
                        <p class="text-[10px] text-slate-400 font-semibold tracking-widest uppercase mb-1">A/W 2025 · Editorial</p>
                        <h3 class="text-sm font-bold text-[#1B2A4A] leading-snug">Navy Power Silhouette Collection</h3>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">Koleksi blazer dan tailoring yang terinspirasi dari kekuatan arsitektural metropolitan.</p>
                    </div>
                </div>

                {{-- Card 2 --}}
                <div class="lookbook-card">
                    <div class="lookbook-card-img">
                        <div class="lookbook-card-badge">
                            <span class="badge-capsule">Capsule</span>
                        </div>
                        <img src="{{ asset('images/products/suit-charcoal.jpg') }}" alt="Charcoal Suiting Mastery" loading="lazy">
                        <div class="lookbook-card-overlay"></div>
                        <div class="lookbook-card-hover-info">
                            <span class="text-xs font-semibold tracking-wider uppercase opacity-70">Lihat 6 Looks →</span>
                        </div>
                    </div>
                    <div class="lookbook-card-body">
                        <p class="text-[10px] text-slate-400 font-semibold tracking-widest uppercase mb-1">Capsule Vol. 03 · Unisex</p>
                        <h3 class="text-sm font-bold text-[#1B2A4A] leading-snug">Charcoal Suiting Mastery: Power & Poise</h3>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">Perpaduan maskulin-feminin dalam setelan charcoal untuk segala momen formal.</p>
                    </div>
                </div>

                {{-- Card 3 --}}
                <div class="lookbook-card">
                    <div class="lookbook-card-img">
                        <div class="lookbook-card-badge">
                            <span class="badge-signature">Signature</span>
                        </div>
                        <img src="{{ asset('images/products/dress-cream.jpg') }}" alt="Feminine Fluid Movement" loading="lazy">
                        <div class="lookbook-card-overlay"></div>
                        <div class="lookbook-card-hover-info">
                            <span class="text-xs font-semibold tracking-wider uppercase opacity-70">Lihat 10 Looks →</span>
                        </div>
                    </div>
                    <div class="lookbook-card-body">
                        <p class="text-[10px] text-slate-400 font-semibold tracking-widest uppercase mb-1">Signature · Women</p>
                        <h3 class="text-sm font-bold text-[#1B2A4A] leading-snug">Feminine Fluid Movement Collection</h3>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">Gaun dan dress dengan potongan mengalir, menyatu sempurna dengan setiap gerakan.</p>
                    </div>
                </div>

                {{-- Card 4 --}}
                <div class="lookbook-card">
                    <div class="lookbook-card-img">
                        <div class="lookbook-card-badge">
                            <span class="badge-limited">Limited</span>
                        </div>
                        <img src="{{ asset('images/products/coat-camel.jpg') }}" alt="Camel Luxe Outerwear" loading="lazy">
                        <div class="lookbook-card-overlay"></div>
                        <div class="lookbook-card-hover-info">
                            <span class="text-xs font-semibold tracking-wider uppercase opacity-70">Lihat 5 Looks →</span>
                        </div>
                    </div>
                    <div class="lookbook-card-body">
                        <p class="text-[10px] text-slate-400 font-semibold tracking-widest uppercase mb-1">Limited Ed. · Outerwear</p>
                        <h3 class="text-sm font-bold text-[#1B2A4A] leading-snug">Camel Luxe Outerwear Series</h3>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">Outerwear premium dari bahan wool impor, hanya tersedia dalam jumlah terbatas.</p>
                    </div>
                </div>

                {{-- Card 5 --}}
                <div class="lookbook-card">
                    <div class="lookbook-card-img">
                        <div class="lookbook-card-badge">
                            <span class="badge-editorial">Editorial</span>
                        </div>
                        <img src="{{ asset('images/products/blouse-rose.jpg') }}" alt="Rose Romanticism" loading="lazy">
                        <div class="lookbook-card-overlay"></div>
                        <div class="lookbook-card-hover-info">
                            <span class="text-xs font-semibold tracking-wider uppercase opacity-70">Lihat 7 Looks →</span>
                        </div>
                    </div>
                    <div class="lookbook-card-body">
                        <p class="text-[10px] text-slate-400 font-semibold tracking-widest uppercase mb-1">Editorial · Romantic</p>
                        <h3 class="text-sm font-bold text-[#1B2A4A] leading-snug">Rose Romanticism: Effortless Chic</h3>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">Blouse satin rose yang memancarkan pesona romantis untuk aktivitas siang hari.</p>
                    </div>
                </div>

                {{-- Card 6 --}}
                <div class="lookbook-card">
                    <div class="lookbook-card-img">
                        <div class="lookbook-card-badge">
                            <span class="badge-capsule">Capsule</span>
                            <span class="badge-signature">New</span>
                        </div>
                        <img src="{{ asset('images/products/suit-charcoal.jpg') }}" alt="Modern Formal Fusion" loading="lazy">
                        <div class="lookbook-card-overlay"></div>
                        <div class="lookbook-card-hover-info">
                            <span class="text-xs font-semibold tracking-wider uppercase opacity-70">Lihat 9 Looks →</span>
                        </div>
                    </div>
                    <div class="lookbook-card-body">
                        <p class="text-[10px] text-slate-400 font-semibold tracking-widest uppercase mb-1">Capsule Vol. 04 · Formal</p>
                        <h3 class="text-sm font-bold text-[#1B2A4A] leading-snug">Modern Formal Fusion: Redefined Elegance</h3>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">Koleksi formal yang mendobrak batasan — perpaduan klasik dan kontemporer.</p>
                    </div>
                </div>
            </div>

            {{-- View All Button --}}
            <div class="text-center mt-10">
                <a href="#" class="inline-block px-10 py-3.5 bg-[#1B2A4A] text-white text-xs font-bold tracking-[0.2em] uppercase rounded-lg hover:bg-[#243B66] transition-all duration-300 hover:shadow-lg hover:shadow-navy-800/20 hover:-translate-y-0.5">
                    Lihat Semua Koleksi
                </a>
            </div>
        </div>
    </section>

    {{-- ===== CURATOR'S LOOKBOOK SPOTLIGHT ===== --}}
    <section class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto fade-in-up" id="curator-spotlight">
        <div class="col-section-heading">
            <p>Handpicked By Our Curator</p>
            <h2>Curator's Lookbook Spotlight</h2>
            <div class="divider"></div>
        </div>

        <div class="spotlight-slider-wrapper" x-data="spotlightSlider()">
            <button class="spotlight-nav-btn prev" @click="prev()" :class="{ 'opacity-30 pointer-events-none': currentIndex === 0 }">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button class="spotlight-nav-btn next" @click="next()" :class="{ 'opacity-30 pointer-events-none': currentIndex >= maxIndex }">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>

            <div class="spotlight-slider-track" :style="'transform: translateX(-' + (currentIndex * slideWidth) + 'px)'">
                {{-- Spotlight 1 --}}
                <div class="spotlight-slide">
                    <img src="{{ asset('images/products/blazer-navy.jpg') }}" alt="Spotlight Look 1" loading="lazy">
                    <div class="spotlight-slide-overlay"></div>
                    <div class="spotlight-slide-info">
                        <p class="text-[10px] font-bold tracking-widest uppercase opacity-70 mb-0.5">The Power Look</p>
                        <h4 class="text-sm font-bold">Structured Blazer Set</h4>
                    </div>
                </div>

                {{-- Spotlight 2 --}}
                <div class="spotlight-slide">
                    <img src="{{ asset('images/products/dress-cream.jpg') }}" alt="Spotlight Look 2" loading="lazy">
                    <div class="spotlight-slide-overlay"></div>
                    <div class="spotlight-slide-info">
                        <p class="text-[10px] font-bold tracking-widest uppercase opacity-70 mb-0.5">Evening Elegance</p>
                        <h4 class="text-sm font-bold">Cream Silk Gown</h4>
                    </div>
                </div>

                {{-- Spotlight 3 --}}
                <div class="spotlight-slide">
                    <img src="{{ asset('images/products/coat-camel.jpg') }}" alt="Spotlight Look 3" loading="lazy">
                    <div class="spotlight-slide-overlay"></div>
                    <div class="spotlight-slide-info">
                        <p class="text-[10px] font-bold tracking-widest uppercase opacity-70 mb-0.5">Winter Essential</p>
                        <h4 class="text-sm font-bold">Camel Wool Overcoat</h4>
                    </div>
                </div>

                {{-- Spotlight 4 --}}
                <div class="spotlight-slide">
                    <img src="{{ asset('images/products/suit-charcoal.jpg') }}" alt="Spotlight Look 4" loading="lazy">
                    <div class="spotlight-slide-overlay"></div>
                    <div class="spotlight-slide-info">
                        <p class="text-[10px] font-bold tracking-widest uppercase opacity-70 mb-0.5">Gala Ready</p>
                        <h4 class="text-sm font-bold">Charcoal Tuxedo</h4>
                    </div>
                </div>

                {{-- Spotlight 5 --}}
                <div class="spotlight-slide">
                    <img src="{{ asset('images/products/blouse-rose.jpg') }}" alt="Spotlight Look 5" loading="lazy">
                    <div class="spotlight-slide-overlay"></div>
                    <div class="spotlight-slide-info">
                        <p class="text-[10px] font-bold tracking-widest uppercase opacity-70 mb-0.5">Daytime Chic</p>
                        <h4 class="text-sm font-bold">Rose Satin Blouse</h4>
                    </div>
                </div>

                {{-- Spotlight 6 --}}
                <div class="spotlight-slide">
                    <img src="{{ asset('images/products/blazer-navy.jpg') }}" alt="Spotlight Look 6" loading="lazy">
                    <div class="spotlight-slide-overlay"></div>
                    <div class="spotlight-slide-info">
                        <p class="text-[10px] font-bold tracking-widest uppercase opacity-70 mb-0.5">Office Couture</p>
                        <h4 class="text-sm font-bold">Navy Double-Breasted</h4>
                    </div>
                </div>

                {{-- Spotlight 7 --}}
                <div class="spotlight-slide">
                    <img src="{{ asset('images/products/dress-cream.jpg') }}" alt="Spotlight Look 7" loading="lazy">
                    <div class="spotlight-slide-overlay"></div>
                    <div class="spotlight-slide-info">
                        <p class="text-[10px] font-bold tracking-widest uppercase opacity-70 mb-0.5">Bridal Preview</p>
                        <h4 class="text-sm font-bold">Ivory Reception Dress</h4>
                    </div>
                </div>

                {{-- Spotlight 8 --}}
                <div class="spotlight-slide">
                    <img src="{{ asset('images/products/coat-camel.jpg') }}" alt="Spotlight Look 8" loading="lazy">
                    <div class="spotlight-slide-overlay"></div>
                    <div class="spotlight-slide-info">
                        <p class="text-[10px] font-bold tracking-widest uppercase opacity-70 mb-0.5">Travel Essential</p>
                        <h4 class="text-sm font-bold">Camel Travel Coat</h4>
                    </div>
                </div>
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

    {{-- ===== CONSULTATION CTA SECTION ===== --}}
    <section class="py-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto fade-in-up" id="consultation-cta">
        <div class="cta-consultation px-6 py-12 md:px-12 md:py-16 text-center relative z-10">
            <p class="text-[10px] font-bold tracking-[0.3em] uppercase text-blue-200 mb-3">Personal Styling Service</p>
            <h2 class="font-serif text-2xl md:text-3xl font-bold text-white leading-snug mb-4">
                Konsultasi Gaya & Pemesanan Koleksi Khusus
            </h2>
            <p class="text-sm text-blue-100/70 max-w-lg mx-auto mb-8 leading-relaxed">
                Tim kurator kami siap membantu Anda menemukan look sempurna. Dapatkan rekomendasi 
                personal, akses pre-order eksklusif, dan layanan custom tailoring untuk koleksi pilihan Anda.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="#" class="inline-flex items-center gap-2 px-8 py-3.5 bg-white text-[#1B2A4A] text-xs font-bold tracking-[0.18em] uppercase rounded-lg hover:bg-blue-50 transition-all duration-300 hover:shadow-lg hover:-translate-y-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    <span>Hubungi Kurator</span>
                </a>
                <a href="#" class="inline-flex items-center gap-2 px-8 py-3.5 border-2 border-white/30 text-white text-xs font-bold tracking-[0.18em] uppercase rounded-lg hover:bg-white/10 transition-all duration-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span>Lihat Lookbook</span>
                </a>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    // ===== Spotlight Slider Logic =====
    function spotlightSlider() {
        return {
            currentIndex: 0,
            slideWidth: 0,
            totalSlides: 8,
            visibleSlides: 5,
            totalDots: 4,
            maxIndex: 3,

            init() {
                this.calculateDimensions();
                window.addEventListener('resize', () => this.calculateDimensions());
            },

            calculateDimensions() {
                const containerWidth = this.$el.offsetWidth;
                const gap = 16; // 1rem

                if (window.innerWidth < 768) {
                    this.visibleSlides = 2;
                } else if (window.innerWidth < 1024) {
                    this.visibleSlides = 3;
                } else {
                    this.visibleSlides = 5;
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
</script>
@endpush
