<div class="flex flex-wrap items-center justify-between gap-3 bg-slate-50 border border-slate-200/80 rounded-xl px-4 py-3">
    <label class="inline-flex items-center gap-2.5 cursor-pointer">
        <input type="hidden" name="flash_sale_enabled" value="0">
        <input type="checkbox" id="flash_sale_enabled" name="flash_sale_enabled" value="1" {{ old('flash_sale_enabled', $settings['flash_sale_enabled'] ?? '1') === '1' ? 'checked' : '' }} class="rounded border-slate-300 text-[#1B2A4A] focus:ring-[#1B2A4A]">
        <span class="text-xs font-bold text-[#1B2A4A]">Aktifkan Sesi Flash Sale</span>
    </label>

    <div class="flex flex-wrap items-center gap-1.5">
        <span class="text-[11px] text-slate-500 font-medium mr-1">Set cepat durasi dari sekarang:</span>
        <button type="button" onclick="setFlashSalePreset(1)" class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 hover:border-[#1B2A4A] text-[11px] font-semibold text-slate-700 transition cursor-pointer">+1 Jam</button>
        <button type="button" onclick="setFlashSalePreset(2)" class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 hover:border-[#1B2A4A] text-[11px] font-semibold text-slate-700 transition cursor-pointer">+2 Jam</button>
        <button type="button" onclick="setFlashSalePreset(6)" class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 hover:border-[#1B2A4A] text-[11px] font-semibold text-slate-700 transition cursor-pointer">+6 Jam</button>
        <button type="button" onclick="setFlashSalePreset(24)" class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 hover:border-[#1B2A4A] text-[11px] font-semibold text-slate-700 transition cursor-pointer">+24 Jam</button>
        <button type="button" onclick="clearFlashSaleSchedule()" class="px-2.5 py-1 rounded-lg bg-rose-50 border border-rose-200 hover:bg-rose-100 text-[11px] font-semibold text-rose-700 transition cursor-pointer">Reset Default</button>
    </div>
</div>

<div>
    <label for="flash_sale_title" class="block text-xs font-bold text-slate-700 mb-1.5">Judul / Nama Sesi Flash Sale</label>
    <input type="text" id="flash_sale_title" name="flash_sale_title" value="{{ old('flash_sale_title', $settings['flash_sale_title'] ?? 'FLASH SALE SPESIAL HARI INI') }}" placeholder="Contoh: FLASH SALE PAYDAY 12.12" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1B2A4A] focus:ring-[#1B2A4A]">
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="flash_sale_start_at" class="block text-xs font-bold text-slate-700 mb-1.5">Waktu Mulai (WIB / Asia/Jakarta)</label>
        <input type="datetime-local" id="flash_sale_start_at" name="flash_sale_start_at" value="{{ old('flash_sale_start_at', $settings['flash_sale_start_at'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1B2A4A] focus:ring-[#1B2A4A]">
        <p class="text-[11px] text-slate-400 mt-1">Kosongkan jika langsung berlangsung sekarang.</p>
    </div>
    <div>
        <label for="flash_sale_end_at" class="block text-xs font-bold text-slate-700 mb-1.5">Waktu Berakhir (WIB / Asia/Jakarta)</label>
        <input type="datetime-local" id="flash_sale_end_at" name="flash_sale_end_at" value="{{ old('flash_sale_end_at', $settings['flash_sale_end_at'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1B2A4A] focus:ring-[#1B2A4A]">
        <p class="text-[11px] text-slate-400 mt-1">Countdown di halaman Flash Sale akan menghitung mundur hingga waktu ini.</p>
    </div>
</div>

@once
@push('scripts')
<script>
    function formatJakartaDateTimeLocal(date) {
        const parts = new Intl.DateTimeFormat('sv-SE', {
            timeZone: 'Asia/Jakarta',
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        }).formatToParts(date).reduce((acc, p) => {
            acc[p.type] = p.value;
            return acc;
        }, {});
        return `${parts.year}-${parts.month}-${parts.day}T${parts.hour}:${parts.minute}`;
    }

    function setFlashSalePreset(hours) {
        const now = new Date();
        const end = new Date(now.getTime() + hours * 3600 * 1000);
        const startEl = document.getElementById('flash_sale_start_at');
        const endEl = document.getElementById('flash_sale_end_at');
        const enabledEl = document.getElementById('flash_sale_enabled');
        if (enabledEl) enabledEl.checked = true;
        if (startEl) startEl.value = formatJakartaDateTimeLocal(now);
        if (endEl) endEl.value = formatJakartaDateTimeLocal(end);
    }

    function clearFlashSaleSchedule() {
        const startEl = document.getElementById('flash_sale_start_at');
        const endEl = document.getElementById('flash_sale_end_at');
        if (startEl) startEl.value = '';
        if (endEl) endEl.value = '';
    }
</script>
@endpush
@endonce
