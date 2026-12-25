@extends('admin.layouts.app')

@section('title', 'Kategori Style & Rekomendasi — Admin Fervent Apparel')

@section('breadcrumb')
    <a href="{{ url('/admin/products') }}" class="hover:text-[#0F172A] transition">Admin</a>
    <svg class="w-3.5 h-3.5 mx-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
    <span class="text-[#0F172A] font-semibold">Kategori Style & Rekomendasi</span>
@endsection

@section('content')
<div class="space-y-6" x-data="categoryStyleManager()">

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 pb-6 border-b border-slate-200/80">
        <div>
            <h1 class="text-2xl sm:text-[26px] font-semibold text-[#0F172A] tracking-tight">Kategori Style & Rekomendasi</h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelompokkan koleksi produk berdasarkan gaya busana (Vintage, Punk, Cyberpunk, Koboy, dll.) dan atur prioritas rekomendasi etalase.
            </p>
        </div>
        <button type="button" @click="openCreateModal()"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#1B2A4A] hover:bg-[#111C33] text-white text-xs font-semibold rounded-lg transition w-fit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Kategori Style
        </button>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Ringkasan Metrik --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-slate-200/90 p-5">
            <span class="text-xs font-medium text-slate-500">Total Kategori Style</span>
            <p class="text-2xl font-bold text-[#0F172A] mt-2 tabular-nums">{{ number_format($stats['total_kategori']) }}</p>
            <p class="text-xs text-slate-400 mt-1">Tema & klasifikasi aktif</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200/90 p-5">
            <span class="text-xs font-medium text-slate-500">Masuk Rekomendasi</span>
            <p class="text-2xl font-bold text-emerald-700 mt-2 tabular-nums">{{ number_format($stats['total_rekomendasi']) }}</p>
            <p class="text-xs text-slate-400 mt-1">Tampil di kurasi utama</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200/90 p-5">
            <span class="text-xs font-medium text-slate-500">Produk Terkelompok</span>
            <p class="text-2xl font-bold text-[#0F172A] mt-2 tabular-nums">{{ number_format($stats['produk_terkelompok']) }}</p>
            <p class="text-xs text-slate-400 mt-1">Sudah memiliki style</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200/90 p-5">
            <span class="text-xs font-medium text-slate-500">Belum Berkategori</span>
            <p class="text-2xl font-bold text-amber-600 mt-2 tabular-nums">{{ number_format($stats['produk_tanpa_kategori']) }}</p>
            <p class="text-xs text-slate-400 mt-1">Perlu dikelompokkan</p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.categories.index') }}" class="bg-white rounded-xl border border-slate-200/90 p-3.5 flex flex-col md:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kategori, style (Vintage, Punk, Cyberpunk, Koboy)..."
            class="flex-1 rounded-lg border border-slate-200 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">

        <select name="gender" class="rounded-lg border border-slate-200 px-3 py-2 text-sm bg-white text-slate-700">
            <option value="">Semua Gender</option>
            <option value="women" {{ request('gender') === 'women' ? 'selected' : '' }}>Khusus Wanita (Women)</option>
            <option value="men" {{ request('gender') === 'men' ? 'selected' : '' }}>Khusus Pria (Men)</option>
            <option value="unisex" {{ request('gender') === 'unisex' ? 'selected' : '' }}>Unisex</option>
        </select>

        <select name="style" class="rounded-lg border border-slate-200 px-3 py-2 text-sm bg-white text-slate-700">
            <option value="all">Semua Style</option>
            @foreach($stylePresets as $preset)
                <option value="{{ $preset }}" {{ request('style') === $preset ? 'selected' : '' }}>{{ $preset }}</option>
            @endforeach
        </select>

        <select name="recommended" class="rounded-lg border border-slate-200 px-3 py-2 text-sm bg-white text-slate-700">
            <option value="all" {{ request('recommended', 'all') === 'all' ? 'selected' : '' }}>Semua Status Rekomendasi</option>
            <option value="yes" {{ request('recommended') === 'yes' ? 'selected' : '' }}>Direkomendasikan</option>
            <option value="no" {{ request('recommended') === 'no' ? 'selected' : '' }}>Reguler</option>
        </select>

        <button type="submit" class="px-4 py-2 bg-[#0F172A] hover:bg-slate-800 text-white text-xs font-semibold rounded-lg transition">
            Terapkan Filter
        </button>
    </form>

    {{-- Grid Kartu Kategori Style --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse($kategoris as $kat)
            <div class="bg-white rounded-xl border {{ $kat->is_recommended ? 'border-emerald-300/80 ring-1 ring-emerald-500/10' : 'border-slate-200/90' }} p-5 flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                @if($kat->gender === 'men')
                                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200/80 uppercase">
                                        Men (Pria)
                                    </span>
                                @elseif($kat->gender === 'unisex')
                                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-purple-50 text-purple-700 border border-purple-200/80 uppercase">
                                        Unisex
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200/80 uppercase">
                                        Women (Wanita)
                                    </span>
                                @endif
                                <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-[#0F172A] border border-slate-200/80">
                                    {{ $kat->trend_style ?: 'Umum' }}
                                </span>
                                @if($kat->is_recommended)
                                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                        Rekomendasi #{{ $kat->urutan_rekomendasi }}
                                    </span>
                                @endif
                            </div>
                            <h2 class="text-base font-semibold text-[#0F172A] mt-2">{{ $kat->nama_kategori }}</h2>
                        </div>
                        <span class="text-xs font-semibold text-slate-500 bg-slate-50 border border-slate-200/80 px-2.5 py-1 rounded-lg tabular-nums shrink-0">
                            {{ $kat->produks_count }} Produk
                        </span>
                    </div>

                    @if($kat->deskripsi)
                        <p class="text-xs text-slate-500 mt-2 line-clamp-2">{{ $kat->deskripsi }}</p>
                    @endif

                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-3 text-xs text-slate-500">
                        @if($kat->bahan)
                            <span>Bahan: <strong class="text-slate-700">{{ $kat->bahan }}</strong></span>
                        @endif
                        @if((float) $kat->diskon > 0)
                            <span>Diskon: <strong class="text-emerald-700">{{ rtrim(rtrim($kat->diskon, '0'), '.') }}%</strong></span>
                        @endif
                        @if($kat->voucher)
                            <span>Voucher: <strong class="text-[#1B2A4A]">{{ $kat->voucher }}</strong></span>
                        @endif
                    </div>

                    {{-- Preview Produk dalam Kategori --}}
                    @if($kat->produks->isNotEmpty())
                        <div class="mt-4 pt-3 border-t border-slate-100">
                            <p class="text-[11px] font-medium text-slate-400 mb-2">Produk dalam style ini:</p>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($kat->produks as $prod)
                                    <span class="text-[11px] px-2 py-0.5 rounded bg-slate-50 border border-slate-200/70 text-slate-600 truncate max-w-[160px]">
                                        {{ $prod->nama_produk }}
                                    </span>
                                @endforeach
                                @if($kat->produks_count > 6)
                                    <span class="text-[11px] px-2 py-0.5 rounded bg-slate-100 text-slate-500 font-medium">
                                        +{{ $kat->produks_count - 6 }} lainnya
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Footer Aksi --}}
                <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5">
                        <button type="button"
                            @click="openAssignModal({{ $kat->id_kategori }}, @js($kat->nama_kategori), @js($kat->trend_style), @js($kat->produks->pluck('id_produk')->values()))"
                            class="px-3 py-1.5 rounded-lg bg-[#1B2A4A] hover:bg-[#111C33] text-white text-xs font-semibold transition">
                            Kelompokkan Produk
                        </button>
                        <button type="button"
                            @click="openEditModal(@js($kat))"
                            class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                            Edit
                        </button>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <form method="POST" action="{{ route('admin.categories.toggle-recommendation', $kat->id_kategori) }}">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="px-2.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $kat->is_recommended ? 'bg-amber-50 hover:bg-amber-100 text-amber-700' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700' }}">
                                {{ $kat->is_recommended ? 'Lepas Rek.' : 'Rekomendasikan' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.categories.destroy', $kat->id_kategori) }}"
                            onsubmit="return confirm('Hapus kategori ini? Produk di dalamnya tidak akan terhapus.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus Kategori">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 xl:col-span-3 bg-white rounded-xl border border-slate-200/90 p-10 text-center">
                <p class="text-sm font-medium text-slate-600">Belum ada kategori style yang dibuat.</p>
                <p class="text-xs text-slate-400 mt-1">Mulai buat kategori seperti Vintage, Punk, Cyberpunk, atau Koboy untuk mengelompokkan produk Anda.</p>
            </div>
        @endforelse
    </div>

    {{-- Modal Tambah / Edit Kategori Style --}}
    <div x-show="formModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div @click.outside="formModalOpen = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="text-base font-semibold text-[#0F172A]" x-text="isEditing ? 'Edit Kategori Style' : 'Tambah Kategori Style Baru'"></h2>
                <button type="button" @click="formModalOpen = false" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
            </div>
            <form method="POST" :action="formAction" class="space-y-3.5">
                @csrf
                <template x-if="isEditing">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Kategori</label>
                        <input type="text" name="nama_kategori" x-model="form.nama_kategori" required placeholder="Misal: Kemeja Men / Kemeja Women"
                            class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Khusus Gender</label>
                        <select name="gender" x-model="form.gender" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm bg-white">
                            <option value="women">Women (Wanita)</option>
                            <option value="men">Men (Pria)</option>
                            <option value="unisex">Unisex</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Jenis Style</label>
                        <input type="text" name="trend_style" x-model="form.trend_style" list="stylePresetsList" required placeholder="Vintage, Minimalist..."
                            class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                        <datalist id="stylePresetsList">
                            @foreach($stylePresets as $preset)
                                <option value="{{ $preset }}">
                            @endforeach
                        </datalist>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Karakter Bahan</label>
                        <input type="text" name="bahan" x-model="form.bahan" placeholder="Denim, Kulit, Katun"
                            class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Diskon (%)</label>
                        <input type="number" step="0.01" min="0" max="100" name="diskon" x-model="form.diskon"
                            class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Kode Voucher</label>
                        <input type="text" name="voucher" x-model="form.voucher" placeholder="VINTAGE10"
                            class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm uppercase">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Deskripsi Kurasi</label>
                    <textarea name="deskripsi" x-model="form.deskripsi" rows="2" placeholder="Catatan singkat karakter style ini untuk rekomendasi pelanggan..."
                        class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"></textarea>
                </div>

                <div class="flex items-center justify-between gap-4 pt-1 bg-slate-50 p-3 rounded-xl border border-slate-200/70">
                    <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                        <input type="hidden" name="is_recommended" value="0">
                        <input type="checkbox" name="is_recommended" value="1" x-model="form.is_recommended" class="rounded">
                        Tampilkan di Rekomendasi Utama
                    </label>
                    <div class="flex items-center gap-2">
                        <label class="text-xs text-slate-500">Prioritas:</label>
                        <input type="number" name="urutan_rekomendasi" x-model="form.urutan_rekomendasi" min="0" max="999"
                            class="w-20 rounded-lg border border-slate-200 px-2.5 py-1 text-xs text-center">
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="formModalOpen = false" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-[#1B2A4A] text-white text-xs font-semibold" x-text="isEditing ? 'Simpan Perubahan' : 'Buat Kategori'"></button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Kelompokkan Produk ke Kategori Style --}}
    <div x-show="assignModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div @click.outside="assignModalOpen = false" class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-base font-semibold text-[#0F172A]">Kelompokkan Produk</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Kategori: <strong class="text-[#0F172A]" x-text="assignTarget.nama"></strong>
                        (<span x-text="assignTarget.style"></span>)
                    </p>
                </div>
                <button type="button" @click="assignModalOpen = false" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
            </div>

            <input type="text" x-model="productSearch" placeholder="Cari nama produk atau SKU..."
                class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">

            <form method="POST" :action="assignAction" class="space-y-4">
                @csrf
                <div class="max-h-72 overflow-y-auto divide-y divide-slate-100 border border-slate-200/80 rounded-xl">
                    @foreach($allProducts as $prod)
                        <label
                            x-show="!productSearch || @js(strtolower($prod->nama_produk . ' ' . $prod->sku)).includes(productSearch.toLowerCase())"
                            class="flex items-center justify-between gap-3 px-3.5 py-2.5 hover:bg-slate-50 cursor-pointer text-sm">
                            <div class="flex items-center gap-3 min-w-0">
                                <input type="checkbox" name="produk_ids[]" value="{{ $prod->id_produk }}"
                                    :checked="assignTarget.selectedIds.includes({{ $prod->id_produk }})"
                                    @change="toggleProductSelection({{ $prod->id_produk }})"
                                    class="rounded text-[#1B2A4A]">
                                <div class="truncate">
                                    <p class="font-medium text-[#0F172A] truncate">{{ $prod->nama_produk }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $prod->sku }} • Rp{{ number_format($prod->harga_dasar, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>

                <div class="flex items-center justify-between pt-1">
                    <span class="text-xs text-slate-500"><strong x-text="assignTarget.selectedIds.length"></strong> produk dipilih</span>
                    <div class="flex gap-2">
                        <button type="button" @click="assignModalOpen = false" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#1B2A4A] text-white text-xs font-semibold">Simpan Pengelompokan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>

@push('scripts')
<script>
function categoryStyleManager() {
    return {
        formModalOpen: false,
        isEditing: false,
        formAction: '{{ route('admin.categories.store') }}',
        form: {
            nama_kategori: '',
            gender: 'women',
            trend_style: '',
            bahan: '',
            diskon: 0,
            voucher: '',
            deskripsi: '',
            is_recommended: false,
            urutan_rekomendasi: 0,
        },
        assignModalOpen: false,
        assignAction: '',
        productSearch: '',
        assignTarget: {
            id: null,
            nama: '',
            style: '',
            selectedIds: [],
        },
        openCreateModal() {
            this.isEditing = false;
            this.formAction = '{{ route('admin.categories.store') }}';
            this.form = {
                nama_kategori: '',
                gender: 'women',
                trend_style: '',
                bahan: '',
                diskon: 0,
                voucher: '',
                deskripsi: '',
                is_recommended: false,
                urutan_rekomendasi: 0,
            };
            this.formModalOpen = true;
        },
        openEditModal(kat) {
            this.isEditing = true;
            this.formAction = '{{ url('/admin/categories') }}/' + kat.id_kategori;
            this.form = {
                nama_kategori: kat.nama_kategori || '',
                gender: kat.gender || 'women',
                trend_style: kat.trend_style || '',
                bahan: kat.bahan || '',
                diskon: kat.diskon || 0,
                voucher: kat.voucher || '',
                deskripsi: kat.deskripsi || '',
                is_recommended: !!kat.is_recommended,
                urutan_rekomendasi: kat.urutan_rekomendasi || 0,
            };
            this.formModalOpen = true;
        },
        openAssignModal(id, nama, style, selectedIds) {
            this.assignTarget = {
                id,
                nama,
                style: style || 'Umum',
                selectedIds: Array.isArray(selectedIds) ? [...selectedIds] : [],
            };
            this.assignAction = '{{ url('/admin/categories') }}/' + id + '/assign-products';
            this.productSearch = '';
            this.assignModalOpen = true;
        },
        toggleProductSelection(prodId) {
            const idx = this.assignTarget.selectedIds.indexOf(prodId);
            if (idx > -1) {
                this.assignTarget.selectedIds.splice(idx, 1);
            } else {
                this.assignTarget.selectedIds.push(prodId);
            }
        }
    };
}
</script>
@endpush
@endsection

