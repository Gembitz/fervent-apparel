{{-- Shared Harga & Diskon Card (Create & Edit Produk) --}}
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
    <div class="flex items-center justify-between gap-2 mb-5">
        <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider flex items-center gap-2">
            <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Harga & Diskon
        </h2>
        <button
            type="button"
            x-show="(parseFloat(hargaCoret) > 0) || (parseFloat(diskon) > 0)"
            x-cloak
            @click="clearDiscount()"
            class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg transition"
        >
            Hapus Diskon & Harga Coret
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Harga Jual (Rp) <span class="text-rose-500">*</span></label>
            <input
                type="number"
                name="harga_dasar"
                x-model="hargaDasar"
                @input="recalcFromHargaJual()"
                placeholder="489000"
                min="0"
                step="any"
                class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition @error('harga_dasar') border-rose-400 @enderror"
                required
            >
            @error('harga_dasar')
                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Harga Asli / Coret (Rp)</label>
            <input
                type="number"
                name="harga_coret"
                x-model="hargaCoret"
                @input="recalcFromHargaCoret()"
                placeholder="Kosongkan jika tidak ada"
                min="0"
                step="any"
                class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
            >
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Diskon (%)</label>
            <input
                type="number"
                name="diskon"
                x-model="diskon"
                @input="recalcFromDiskon()"
                placeholder="0"
                min="0" max="100"
                step="1"
                class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
            >
        </div>
    </div>

    {{-- Live Preview Harga Tampil --}}
    <div x-show="parseFloat(hargaDasar) > 0 || parseFloat(hargaCoret) > 0" x-cloak class="mt-4 p-3 rounded-xl bg-slate-50 border border-slate-200/70 flex flex-wrap items-center justify-between gap-2 text-xs">
        <span class="text-slate-500 font-medium">Preview Harga Tampil di Produk:</span>
        <div class="flex items-center gap-2">
            <span class="font-bold text-sm text-[#1B2A4A]" x-text="formatRupiah(hargaDasar)"></span>
            <template x-if="parseFloat(hargaCoret) > 0">
                <span class="text-slate-400 line-through" x-text="formatRupiah(hargaCoret)"></span>
            </template>
            <template x-if="parseInt(diskon) > 0">
                <span class="text-[10px] font-bold text-[#DC2626] bg-red-50 px-2 py-0.5 rounded-full" x-text="'-' + parseInt(diskon) + '%'"></span>
            </template>
        </div>
    </div>
</div>

