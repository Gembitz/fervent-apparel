@extends('layout.app')

@section('title', 'Keranjang Belanja — FERVENT APPAREL')

@section('content')
<div class="bg-[#FBFBFB] py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="bg-white rounded-3xl p-10 md:p-14 shadow-sm border border-slate-200">
            <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-400">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-serif font-bold text-[#1B2A4A] mb-2">Keranjang Belanja Anda</h1>
            <p class="text-sm text-slate-500 max-w-md mx-auto mb-8">
                Saat ini keranjang belanja Anda masih kosong. Silakan jelajahi koleksi busana editorial kami dan coba langsung dengan AI Fitting Room.
            </p>
            <a
                href="{{ route('products.index') }}"
                class="inline-flex items-center gap-2 bg-[#1B2A4A] hover:bg-[#2563EB] text-white text-xs font-bold uppercase tracking-wider py-3.5 px-8 rounded-xl transition shadow-lg shadow-[#1B2A4A]/20"
            >
                <span>Jelajahi Koleksi Produk</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>
    </div>
</div>
@endsection
