@extends('layout.app')

@section('title', $product['name'] . ' — FERVENT APPAREL')

@section('content')
{{-- Schema.org Product JSON-LD (SEO) --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org/",
  "@@type": "Product",
  "name": "{{ $product['name'] }}",
  "image": "{{ $product['image'] }}",
  "description": "{{ $product['description'] }}",
  "brand": {
    "@@type": "Brand",
    "name": "{{ $product['brand'] }}"
  },
  "offers": {
    "@@type": "Offer",
    "priceCurrency": "IDR",
    "price": "{{ $product['price'] }}",
    "availability": "https://schema.org/InStock"
  }
}
</script>

<div class="bg-[#FBFBFB] py-6 md:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <nav class="flex items-center text-xs text-slate-400 font-medium tracking-wide uppercase mb-6" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" class="hover:text-[#1B2A4A] transition">Beranda</a>
            <svg class="w-3.5 h-3.5 mx-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <a href="{{ route('products.index') }}" class="hover:text-[#1B2A4A] transition">Koleksi</a>
            <svg class="w-3.5 h-3.5 mx-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-[#1B2A4A] font-semibold truncate">{{ $product['name'] }}</span>
        </nav>

        {{-- Product Main Section --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-6 lg:p-10" x-data="{ selectedSize: '{{ $product['sizes'][0] ?? 'M' }}', selectedColor: '{{ $product['colors'][0] ?? '#1B2A4A' }}' }">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14">

                {{-- Left: Product Visual Gallery --}}
                <div class="flex flex-col gap-4">
                    <div class="relative aspect-[3/4] rounded-2xl overflow-hidden bg-slate-100 group shadow-md border border-slate-100">
                        <img
                            src="{{ $product['image'] }}"
                            alt="{{ $product['name'] }}"
                            class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out"
                        >
                    </div>
                </div>

                {{-- Right: Product Details & Purchase Actions --}}
                <div class="flex flex-col justify-between">
                    <div>
                        {{-- Brand & Category --}}
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold tracking-widest uppercase text-slate-400">
                                {{ $product['brand'] }}
                            </span>
                            @if(!empty($product['badge']))
                                <span class="bg-[#1B2A4A] text-white text-[10px] font-bold tracking-widest uppercase px-3 py-1 rounded-full">
                                    {{ $product['badge'] }}
                                </span>
                            @endif
                        </div>

                        {{-- Product Name --}}
                        <h1 class="text-2xl md:text-3xl font-serif font-bold text-[#1B2A4A] tracking-tight mt-2 mb-3">
                            {{ $product['name'] }}
                        </h1>

                        {{-- Rating & Reviews --}}
                        <div class="flex items-center gap-2 mb-4">
                            <div class="flex items-center text-amber-400">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-4 h-4 {{ $i <= floor($product['rating']) ? 'fill-current' : 'text-slate-200' }}" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <span class="text-xs font-bold text-slate-700">{{ $product['rating'] }}</span>
                            <span class="text-xs text-slate-400">({{ $product['reviews'] }} ulasan terverifikasi)</span>
                        </div>

                        {{-- Price Block --}}
                        <div class="flex items-baseline gap-3 pb-6 border-b border-slate-100">
                            <span class="text-3xl font-bold text-[#1B2A4A]">
                                Rp{{ number_format($product['price'], 0, ',', '.') }}
                            </span>
                            @if(!empty($product['originalPrice']))
                                <span class="text-base text-slate-400 line-through">
                                    Rp{{ number_format($product['originalPrice'], 0, ',', '.') }}
                                </span>
                                <span class="text-xs font-bold text-[#DC2626] bg-red-50 px-2 py-0.5 rounded-full">
                                    Hemat {{ $product['discount'] }}%
                                </span>
                            @endif
                        </div>

                        {{-- Description --}}
                        <div class="py-5 text-sm text-slate-600 leading-relaxed border-b border-slate-100">
                            {{ $product['description'] }}
                        </div>

                        {{-- Color Swatches --}}
                        @if(!empty($product['colors']))
                            <div class="py-5 border-b border-slate-100">
                                <span class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2.5">
                                    Warna Pilihan:
                                </span>
                                <div class="flex items-center gap-2">
                                    @foreach($product['colors'] as $color)
                                        <button
                                            type="button"
                                            @click="selectedColor = '{{ $color }}'"
                                            class="w-7 h-7 rounded-full border-2 transition-transform p-0.5"
                                            :class="selectedColor === '{{ $color }}' ? 'ring-2 ring-[#1B2A4A] ring-offset-2 scale-110' : 'hover:scale-105'"
                                            style="background-color: {{ $color }};"
                                            title="{{ $color }}"
                                        ></button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Size Selector --}}
                        <div class="py-5 border-b border-slate-100">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs font-semibold text-slate-700 uppercase tracking-wider">
                                    Pilih Ukuran
                                </span>
                            </div>
                            <div class="flex flex-wrap gap-2.5">
                                @foreach($product['sizes'] as $size)
                                    <button
                                        type="button"
                                        @click="selectedSize = '{{ $size }}'"
                                        class="min-w-12 h-11 px-3 rounded-xl border text-xs font-bold tracking-wider uppercase transition-all duration-200"
                                        :class="selectedSize === '{{ $size }}'
                                            ? 'bg-[#1B2A4A] text-white border-[#1B2A4A] shadow-md'
                                            : 'bg-white text-slate-700 border-slate-200 hover:border-slate-400'"
                                    >
                                        {{ $size }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Action CTA Buttons --}}
                    <div class="pt-6 space-y-3">

                        {{-- Add to Cart Form (Memerlukan Login) --}}
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="produk_id" value="{{ $product['id'] }}">
                            <button
                                type="submit"
                                class="w-full bg-[#2563EB] hover:bg-[#1D4ED8] text-white font-bold py-3.5 px-6 rounded-2xl text-xs tracking-widest uppercase transition-all duration-300 shadow-lg shadow-[#2563EB]/25 flex items-center justify-center gap-2 text-center"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                <span>Tambah ke Keranjang Belanja</span>
                            </button>
                        </form>

                        {{-- Guarantee Points --}}
                        <div class="grid grid-cols-3 gap-2 pt-4 text-center text-[10px] font-medium text-slate-500">
                            <div class="p-2 rounded-xl bg-slate-50">
                                <span class="block font-bold text-slate-700">Gratis Retur</span>
                                <span>30 Hari Pengembalian</span>
                            </div>
                            <div class="p-2 rounded-xl bg-slate-50">
                                <span class="block font-bold text-slate-700">100% Asli</span>
                                <span>Material Premium</span>
                            </div>
                            <div class="p-2 rounded-xl bg-slate-50">
                                <span class="block font-bold text-slate-700">Pengiriman Cepat</span>
                                <span>Seluruh Indonesia</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Related Products Section --}}
        @if(!empty($relatedProducts))
            <div class="mt-16">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <span class="text-xs font-bold tracking-widest uppercase text-slate-400">Rekomendasi Terkait</span>
                        <h2 class="text-2xl font-serif font-bold text-[#1B2A4A] mt-1">Anda Mungkin Juga Menyukai</h2>
                    </div>
                    <a href="{{ route('products.index') }}" class="text-xs font-semibold text-[#1B2A4A] hover:text-[#2563EB] transition uppercase tracking-wider">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $related)
                        <x-product-card :product="$related" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
