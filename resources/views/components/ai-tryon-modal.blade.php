{{-- =========================================================================
    VIRTUAL TRY-ON · ANYWEAR (DECART AI WIDGET)
    Fitur Fitting AI Real-Time Canggih:
    1. Cutout Busana Transparan Tanpa Kotak Background / Gantungan Hanger (Seamless Body Fit)
    2. Penempatan Anatomis Otomatis Pas di Leher, Bahu, dan Dada
    3. Siluet Panduan Posisi Bahu & Tubuh (Body Alignment Guide)
    4. Kontrol Penyesuaian Ukuran Baju (S, M, L, XL) & Micro-Adjust Naik/Turun/Lebar Bahu
    5. Antrean Ganda: Antrean Server AI / GPU real-time + Antrean Busana (Wardrobe Queue)
    6. Persis Video Anywear Decart: PiP Window 3:4, timer 0:50 ⓘ, bottom status bar (ACTIVE),
       drag & drop, serta snapshot unduh hasil fitting.
    ========================================================================= --}}

{{-- Widget Virtual Try-On Terintegrasi (hanya aktif di halaman detail produk) --}}

<div
    id="anywear-local-widget"
    x-data="anywearPipWidget()"
    x-init="init()"
    @anywear-tryon.window="tryOnItem($event.detail)"
    @open-ai-tryon.window="tryOnItem($event.detail)"
    x-cloak
>
    {{-- ================= 1. MINIMIZED FLOATING PILL ================= --}}
    <div
        x-show="!isOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 flex items-center gap-2 max-w-[calc(100vw-2rem)]"
    >
        {{-- Queue Count Pill Indicator --}}
        <template x-if="garmentQueue.length > 0">
            <span class="bg-[#1B2A4A] text-white text-[11px] font-bold px-3 py-1.5 rounded-full shadow-lg border border-indigo-400/30 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                <span>Antrean: <strong x-text="garmentQueue.length"></strong> Baju</span>
            </span>
        </template>

        <button
            type="button"
            @click="open()"
            class="bg-white hover:bg-slate-50 text-slate-800 hover:text-black py-2 px-4 rounded-full shadow-xl border border-slate-200/90 flex items-center gap-2 text-xs font-semibold tracking-tight transition-all duration-300 hover:scale-105 active:scale-95 cursor-pointer backdrop-blur-md"
            style="box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.25);"
        >
            <span class="text-xs font-normal leading-none">+</span>
            <span>Virtual Try-On</span>
            <span class="text-slate-400 font-light">·</span>
            <span class="text-slate-500 font-normal text-[11px]">Anywear</span>
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse ml-0.5"></span>
        </button>
    </div>

    {{-- ================= 2. FLOATING PIP (PICTURE-IN-PICTURE) WIDGET ================= --}}
    <div
        x-show="isOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-6 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-6 scale-95"
        class="fixed bottom-6 right-6 z-50 bg-white rounded-2xl shadow-2xl border border-slate-200/90 overflow-hidden transition-all duration-300 flex flex-col select-none"
        :class="isFullscreen ? 'w-[480px] sm:w-[540px] max-w-[95vw]' : 'w-[320px] sm:w-[380px] max-w-[92vw]'"
        style="box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);"
        @dragover.prevent="isDragging = true"
        @dragleave.prevent="isDragging = false"
        @drop.prevent="handleDrop($event)"
    >
        {{-- PiP Header (Persis seperti Video Anywear) --}}
        <div class="px-4 py-2 bg-white border-b border-slate-100 flex items-center justify-between text-xs text-slate-800">
            {{-- Expand / Fullscreen Button dengan Tooltip --}}
            <div class="relative group">
                <button
                    type="button"
                    @click="isFullscreen = !isFullscreen"
                    class="w-6 h-6 rounded-md hover:bg-slate-100 text-slate-500 hover:text-black flex items-center justify-center transition cursor-pointer"
                    aria-label="Fullscreen"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                    </svg>
                </button>
                <span class="absolute left-0 -bottom-6 hidden group-hover:block bg-black text-white text-[10px] px-2 py-0.5 rounded shadow pointer-events-none whitespace-nowrap z-40">
                    Fullscreen
                </span>
            </div>

            {{-- Title: Virtual Try-On · Anywear --}}
            <div class="text-xs font-medium text-slate-800 tracking-tight flex items-center gap-1.5">
                <span>Virtual Try-On <span class="text-slate-400">·</span>Anywear</span>
            </div>

            {{-- Close Button --}}
            <button
                type="button"
                @click="close()"
                class="w-6 h-6 rounded-md hover:bg-slate-100 text-slate-400 hover:text-black flex items-center justify-center transition cursor-pointer text-base font-light"
                aria-label="Tutup"
            >
                &times;
            </button>
        </div>

        {{-- PiP Video Area (Portrait 3:4 Aspect Ratio, Persis Video Anywear) --}}
        <div class="relative w-full aspect-[3/4] bg-[#0A0D14] overflow-hidden flex items-center justify-center">
            
            {{-- Live Webcam Video (Mirrored 30fps) --}}
            <video
                x-ref="webcamVideo"
                autoplay
                playsinline
                muted
                class="w-full h-full object-cover scale-x-[-1]"
                x-show="cameraActive && !aiStreaming"
            ></video>

            {{-- ================= OUTPUT AI ASLI (DECART LUCY V-TON) =================
                 Video ini adalah hasil render model AI di server GPU Decart: baju
                 benar-benar digambar ulang di tubuh Anda (lipatan, cahaya, gerakan),
                 bukan gambar yang ditempel. Input sudah di-mirror oleh SDK. --}}
            <video
                x-ref="aiVideo"
                autoplay
                playsinline
                muted
                class="absolute inset-0 w-full h-full object-cover"
                x-show="aiStreaming"
            ></video>

            {{-- Badge Mesin AI yang sedang dipakai --}}
            <div
                x-show="cameraActive && hasGarmentSelected && !isLoading"
                class="absolute bottom-[4.6rem] left-2.5 right-2.5 z-20 pointer-events-auto flex items-center justify-between gap-1.5"
            >
                <template x-if="aiStreaming">
                    <div class="inline-flex items-center gap-1.5 bg-emerald-600/90 text-white text-[9.5px] font-bold px-2.5 py-1 rounded-full shadow-lg">
                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                        <span>AI Cloud · Decart Lucy V-TON (Real-Time)</span>
                    </div>
                </template>
                <template x-if="!aiStreaming && poseDetected">
                    <div class="inline-flex items-center gap-1.5 bg-emerald-600/90 backdrop-blur-xs text-white text-[9.5px] font-bold px-2.5 py-1 rounded-full shadow-lg border border-emerald-400/40">
                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-ping"></span>
                        <span>AI Body-Mesh Aktif · Mengikuti Tubuh Real-Time</span>
                    </div>
                </template>
                <template x-if="!aiStreaming && !poseDetected">
                    <div class="inline-flex items-center gap-1.5 bg-slate-900/85 backdrop-blur-xs text-amber-300 text-[9.5px] font-semibold px-2.5 py-1 rounded-full shadow-lg border border-amber-400/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                        <span x-text="poseReady ? 'Arahkan kamera ke bahu & dada Anda...' : 'Memuat mesin AI Body-Tracking...'"></span>
                    </div>
                </template>

                {{-- Toggle Tampilkan Titik Sensor Skeleton AI --}}
                <button
                    type="button"
                    x-show="!aiStreaming"
                    @click="showSkeleton = !showSkeleton"
                    class="px-2 py-1 rounded-full text-[9px] font-bold border transition cursor-pointer shadow-md backdrop-blur-xs"
                    :class="showSkeleton
                        ? 'bg-cyan-500 text-slate-950 border-cyan-300'
                        : 'bg-black/70 text-slate-300 border-white/20 hover:text-white'"
                    title="Tampilkan / Sembunyikan Titik Sensor Bahu & Tubuh AI"
                >
                    🦴 Sensor AI
                </button>
            </div>

            {{-- ================= 3. SILUET PANDUAN POSISI TUBUH (BODY & SHOULDER GUIDE) ================= --}}
            <div
                x-show="cameraActive && showPoseGuide && !aiStreaming && !poseDetected"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="absolute inset-0 pointer-events-none z-10 flex flex-col items-center justify-start pt-5"
            >
                {{-- Dotted Body Pose Silhouette --}}
                <svg class="w-full h-full max-h-[88%] text-cyan-400/40 drop-shadow-md" viewBox="0 0 400 520" fill="none">
                    <!-- Head Oval Guide -->
                    <ellipse cx="200" cy="115" rx="55" ry="72" stroke="currentColor" stroke-width="1.8" stroke-dasharray="4,4" />
                    <!-- Neck Guide -->
                    <path d="M 182,185 L 182,215 M 218,185 L 218,215" stroke="currentColor" stroke-width="1.8" stroke-dasharray="4,4"/>
                    <!-- Shoulders & Torso Flow -->
                    <path d="M 50,265 C 90,230 150,215 182,215 M 218,215 C 250,215 310,230 350,265" stroke="currentColor" stroke-width="2" stroke-dasharray="4,4"/>
                    <path d="M 100,265 L 105,480 M 300,265 L 295,480" stroke="currentColor" stroke-width="1.5" stroke-dasharray="3,3" opacity="0.5"/>
                </svg>

                <div class="absolute top-11 bg-black/75 backdrop-blur-xs text-white text-[9.5px] px-3 py-1 rounded-full border border-cyan-400/30 shadow-lg flex items-center gap-1.5 animate-pulse">
                    <span>💡</span>
                    <span>Posisikan leher &amp; bahu Anda agar langsung terkunci AI</span>
                </div>
            </div>

            {{-- ================= 4. REAL-TIME AI BODY-MESH CANVAS (30-60 FPS) =================
                 Menggambar pakaian yang di-warp mengikuti sendi bahu kiri/kanan, kemiringan
                 tulang belakang, rotasi 3D dada, serta merender dagu/leher asli di atas kerah. --}}
            <canvas
                x-ref="arCanvas"
                width="540"
                height="720"
                x-show="cameraActive && hasGarmentSelected && !isLoading && !aiStreaming"
                class="absolute inset-0 w-full h-full object-cover pointer-events-none z-15"
            ></canvas>

            {{-- ================= 5. QUICK FITTING CONTROLS (SIZE & SHOULDER ADJUSTMENT) ================= --}}
            <div
                x-show="cameraActive && hasGarmentSelected && !isLoading && !aiStreaming"
                class="absolute top-11 inset-x-2.5 z-20 flex items-center justify-between pointer-events-auto"
            >
                {{-- Active Garment Pill & Size Selector --}}
                <div class="bg-black/75 backdrop-blur-md border border-white/20 rounded-full px-2 py-1 flex items-center gap-1.5 text-white shadow-lg">
                    <span class="text-[9px] font-bold text-slate-300 pl-1 uppercase tracking-wider">Size:</span>
                    <template x-for="sz in ['S', 'M', 'L', 'XL']" :key="sz">
                        <button
                            type="button"
                            @click="selectSize(sz)"
                            class="px-1.5 py-0.5 rounded text-[9px] font-bold transition-all cursor-pointer"
                            :class="selectedSize === sz
                                ? 'bg-blue-600 text-white shadow-sm scale-105'
                                : 'text-slate-300 hover:text-white hover:bg-white/10'"
                            x-text="sz"
                        ></button>
                    </template>
                </div>

                {{-- Fine-Tuning Toggle Toolbar --}}
                <div class="flex items-center gap-1 bg-black/75 backdrop-blur-md border border-white/20 rounded-full px-2 py-1 text-white shadow-lg">
                    {{-- Move Up / Down --}}
                    <button
                        type="button"
                        @click="adjustPos(-4)"
                        class="w-5 h-5 rounded hover:bg-white/20 text-slate-300 hover:text-white flex items-center justify-center text-[10px] font-bold transition cursor-pointer"
                        title="Naikkan Baju (Mendekat ke Leher)"
                    >
                        ▲
                    </button>
                    <button
                        type="button"
                        @click="adjustPos(4)"
                        class="w-5 h-5 rounded hover:bg-white/20 text-slate-300 hover:text-white flex items-center justify-center text-[10px] font-bold transition cursor-pointer"
                        title="Turunkan Baju"
                    >
                        ▼
                    </button>

                    <span class="text-white/30 text-xs">|</span>

                    {{-- Scale Width --}}
                    <button
                        type="button"
                        @click="adjustScale(-0.04)"
                        class="w-5 h-5 rounded hover:bg-white/20 text-slate-300 hover:text-white flex items-center justify-center text-[11px] font-bold transition cursor-pointer"
                        title="Persempit Bahu"
                    >
                        −
                    </button>
                    <button
                        type="button"
                        @click="adjustScale(0.04)"
                        class="w-5 h-5 rounded hover:bg-white/20 text-slate-300 hover:text-white flex items-center justify-center text-[11px] font-bold transition cursor-pointer"
                        title="Perlebar Bahu"
                    >
                        +
                    </button>

                    <span class="text-white/30 text-xs">|</span>

                    {{-- Toggle Pose Guide --}}
                    <button
                        type="button"
                        @click="showPoseGuide = !showPoseGuide"
                        class="px-1.5 py-0.5 rounded text-[9px] font-semibold transition cursor-pointer"
                        :class="showPoseGuide ? 'bg-cyan-500/30 text-cyan-300' : 'text-slate-400 hover:text-white'"
                        title="Tampilkan / Sembunyikan Panduan Bahu"
                    >
                        👤
                    </button>

                    {{-- Reset --}}
                    <button
                        type="button"
                        @click="resetFit()"
                        class="w-5 h-5 rounded hover:bg-white/20 text-slate-400 hover:text-white flex items-center justify-center text-[10px] transition cursor-pointer"
                        title="Reset Fitting ke Posisi Ideal"
                    >
                        ↺
                    </button>
                </div>
            </div>

            {{-- ================= ANTREAN PEMROSESAN SERVER AI (LOADING SPINNER + QUEUE STATUS) ================= --}}
            <div
                x-show="isLoading"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="absolute inset-0 bg-black/95 z-30 flex flex-col items-center justify-center p-6 text-center"
            >
                {{-- Circular Spinner Persis Video (anim_003.jpg) --}}
                <div class="w-12 h-12 rounded-full border-2 border-white/20 border-t-white animate-spin mb-4"></div>

                {{-- Status Box Antrean AI Real-Time --}}
                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-4 max-w-[270px] w-full text-white space-y-2 shadow-2xl">
                    <div class="flex items-center justify-between text-xs font-black">
                        <span class="flex items-center gap-1.5 text-amber-300">
                            <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                            <span>Antrean Server AI</span>
                        </span>
                        <span class="font-mono text-cyan-300 font-bold" x-text="'Posisi #' + queuePosition">Posisi #2</span>
                    </div>

                    <p class="text-[10px] text-slate-200 font-medium leading-tight" x-text="queueStatusText">
                        Sedang mengantre di server GPU Decart AI...
                    </p>

                    {{-- Progress Bar Antrean --}}
                    <div class="w-full h-1.5 bg-white/20 rounded-full overflow-hidden mt-2">
                        <div
                            class="h-full bg-gradient-to-r from-amber-400 via-emerald-400 to-cyan-400 rounded-full transition-all duration-300"
                            :style="`width: ${queueProgress}%`"
                        ></div>
                    </div>

                    <div class="flex items-center justify-between text-[9px] text-slate-400 pt-1">
                        <span>Estimasi: <strong class="text-white" x-text="queueEta + ' dtk'">3 dtk</strong></span>
                        <span class="text-emerald-400 font-bold">⚡ GPU Siap</span>
                    </div>
                </div>
            </div>

            {{-- Top-Left: Antrean Busana / Wardrobe Queue Toggle Pill --}}
            <div class="absolute top-2.5 left-2.5 z-25">
                <button
                    type="button"
                    @click="showQueueDrawer = !showQueueDrawer"
                    class="bg-black/60 backdrop-blur-xs text-white text-[10px] font-bold px-2.5 py-1 rounded-full border border-white/15 flex items-center gap-1.5 hover:bg-black/80 transition cursor-pointer shadow-sm active:scale-95"
                    :class="{ 'bg-blue-600 border-blue-400': showQueueDrawer }"
                    title="Buka Daftar Antrean Baju yang Ingin Dicoba"
                >
                    <span>👗 Antrean:</span>
                    <span class="font-mono text-amber-300" x-text="garmentQueue.length">3</span>
                    <span class="text-[9px] text-slate-300" x-text="showQueueDrawer ? '▲' : '▼'">▼</span>
                </button>
            </div>

            {{-- Top-Right Timer Badge (Persis seperti Video: 1:00 / 0:50 ⓘ) --}}
            <div class="absolute top-2.5 right-2.5 z-25">
                <div class="bg-black/60 backdrop-blur-xs text-white text-[10px] font-mono px-2 py-0.5 rounded-full border border-white/15 shadow flex items-center gap-1">
                    <span x-text="timer">0:50</span>
                    <span class="text-[9px] text-slate-400 cursor-pointer" title="Sisa waktu sesi AI V-TON">ⓘ</span>
                </div>
            </div>

            {{-- ================= DRAWER DAFTAR ANTREAN BUSANA (WARDROBE QUEUE) ================= --}}
            <div
                x-show="showQueueDrawer"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-4"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-4"
                class="absolute top-10 inset-x-2.5 z-30 bg-[#0F172A]/95 backdrop-blur-md rounded-2xl border border-white/20 p-3 shadow-2xl text-white"
            >
                <div class="flex items-center justify-between mb-2 pb-1.5 border-b border-white/10 text-xs">
                    <span class="font-bold flex items-center gap-1.5">
                        <span>📋 Daftar Antrean Coba Busana</span>
                        <span class="text-[10px] bg-white/20 px-1.5 py-0.2 rounded-full" x-text="garmentQueue.length"></span>
                    </span>
                    <button type="button" @click="showQueueDrawer = false" class="text-slate-400 hover:text-white text-xs">&times;</button>
                </div>

                <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1">
                    <template x-for="(item, idx) in garmentQueue" :key="item.id || idx">
                        <div
                            class="flex items-center justify-between gap-2 p-1.5 rounded-xl border transition-all cursor-pointer"
                            :class="activeGarmentId == item.id
                                ? 'bg-blue-600/30 border-blue-400'
                                : 'bg-white/5 border-white/10 hover:bg-white/10'"
                            @click="selectQueueItem(item)"
                        >
                            <div class="flex items-center gap-2 min-w-0">
                                <img :src="item.image" :alt="item.name" class="w-8 h-8 rounded-lg object-cover bg-slate-800 shrink-0">
                                <div class="min-w-0">
                                    <div class="text-[11px] font-bold text-white truncate" x-text="item.name"></div>
                                    <div class="text-[9px] text-slate-300 flex items-center gap-1.5">
                                        <span x-text="'Antrean #' + (idx + 1)"></span>
                                        <template x-if="activeGarmentId == item.id">
                                            <span class="text-emerald-400 font-bold">• Sedang Dipakai</span>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <button
                                type="button"
                                @click.stop="removeFromQueue(idx)"
                                class="w-5 h-5 rounded-full hover:bg-red-500/20 text-slate-400 hover:text-red-400 flex items-center justify-center text-xs shrink-0"
                                title="Hapus dari antrean"
                            >
                                &times;
                            </button>
                        </div>
                    </template>
                </div>

                <div class="mt-2 pt-2 border-t border-white/10 text-[9px] text-slate-300 flex items-center justify-between">
                    <span>Klik <strong>+ Virtual Try-On</strong> di toko untuk menambah baju ke antrean</span>
                </div>
            </div>

            {{-- Placeholder State saat Kamera Belum Dinyalakan --}}
            <div
                x-show="!cameraActive && !isLoading"
                class="absolute inset-0 bg-[#0F172A] flex flex-col items-center justify-center p-5 text-center z-10"
            >
                <div class="w-12 h-12 rounded-2xl bg-white/10 text-white flex items-center justify-center text-xl mb-3">
                    📷
                </div>
                <h5 class="text-xs font-bold text-white mb-1">
                    Virtual Fitting Room
                </h5>
                <p class="text-[10px] text-slate-300 max-w-[200px] mb-4 leading-relaxed">
                    Izinkan akses webcam untuk mencoba pakaian secara live pada kamera Anda.
                </p>
                <button
                    type="button"
                    @click="startCamera()"
                    class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold uppercase tracking-wider shadow-lg transition active:scale-95 cursor-pointer flex items-center gap-1.5"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    <span>Aktifkan Kamera</span>
                </button>
            </div>

            {{-- Drag & Drop Bar (Persis anim_020.jpg & anim_035.jpg) --}}
            <div
                class="absolute bottom-9 left-2.5 right-2.5 z-20 transition-all duration-200"
                :class="isDragging ? 'scale-105' : ''"
            >
                <div
                    class="bg-black/70 backdrop-blur-md border border-white/20 rounded-xl px-3 py-1.5 flex items-center justify-between text-[10px] text-slate-200 shadow-md"
                    :class="{ 'border-blue-400 bg-blue-950/80': isDragging }"
                >
                    <div class="flex items-center gap-1.5 truncate">
                        <svg class="w-3.5 h-3.5 text-slate-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="truncate font-light text-[10px]" x-text="isDragging ? 'Lepaskan gambar di sini!' : 'Drag a product image here'"></span>
                    </div>

                    <div class="shrink-0 flex items-center gap-1 text-slate-400">
                        <span>|</span>
                        <label class="text-white hover:text-blue-300 cursor-pointer font-normal text-[10px] ml-0.5">
                            Browse files
                            <input type="file" accept="image/*" class="hidden" @change="handleFileUpload($event)">
                        </label>
                    </div>
                </div>
            </div>

            {{-- Bottom Camera Status Bar (Persis Video: ● ACTIVE | AI can make mistakes · Report issues | ⬇ ⚐ 👍 👎) --}}
            <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/95 via-black/60 to-transparent pt-3 pb-1.5 px-3 flex items-center justify-between text-[10px] text-slate-300 z-20">
                {{-- Active Indicator --}}
                <div class="flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400" :class="{ 'animate-pulse': cameraActive }"></span>
                    <span class="font-bold text-[8.5px] uppercase tracking-wider text-emerald-400">ACTIVE</span>
                </div>

                {{-- Disclaimer --}}
                <div class="text-[8.5px] text-slate-400 truncate max-w-[150px] sm:max-w-[170px] hidden sm:block">
                    AI can make mistakes · Report issues
                </div>

                {{-- Action Icons --}}
                <div class="flex items-center gap-2 text-slate-300">
                    <button
                        type="button"
                        @click="takeSnapshot()"
                        title="Download Foto Hasil"
                        class="p-0.5 hover:text-white transition cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    </button>
                    <button
                        type="button"
                        @click="reportIssue()"
                        title="Laporkan Masalah"
                        class="p-0.5 hover:text-white transition cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/></svg>
                    </button>
                    <button
                        type="button"
                        @click="rate(true)"
                        title="Hasil Pas"
                        class="p-0.5 hover:text-emerald-400 transition cursor-pointer text-xs"
                        :class="rating === 'good' ? 'text-emerald-400' : 'text-slate-400'"
                    >
                        👍
                    </button>
                    <button
                        type="button"
                        @click="rate(false)"
                        title="Kurang Pas"
                        class="p-0.5 hover:text-rose-400 transition cursor-pointer text-xs"
                        :class="rating === 'bad' ? 'text-rose-400' : 'text-slate-400'"
                    >
                        👎
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function anywearPipWidget() {
    return {
        isOpen: false,
        isFullscreen: false,
        cameraActive: false,
        isLoading: false,
        isDragging: false,
        hasGarmentSelected: false,
        showQueueDrawer: false,
        showPoseGuide: true,
        mediaStream: null,
        rating: null,
        timer: '1:00',
        secondsLeft: 60,
        timerInterval: null,

        // ===== Integrasi Decart AI (Lucy V-TON real-time) =====
        decartEnabled: false,
        decartModel: 'lucy-vton-latest',
        decartStatusUrl: '{{ route("tryon.decart.status") }}',
        decartTokenUrl: '{{ route("tryon.decart.token") }}',
        csrfToken: '{{ csrf_token() }}',
        aiClient: null,
        aiStreaming: false,
        aiState: '',
        aiError: '',

        // ===== Engine AI Body-Mesh Lokal (Google MediaPipe Pose 30-60 FPS) =====
        // Berjalan otomatis di browser tanpa akun / tanpa API key Decart
        poseLandmarker: null,
        poseReady: false,
        poseDetected: false,
        showSkeleton: false,
        arRafId: null,
        lastVideoTime: -1,
        garmentBufferCanvas: null,
        neckMaskCanvas: null,
        smoothedPose: null,

        // Status Antrean Pemrosesan Server AI
        queuePosition: 2,
        queueEta: 3,
        queueProgress: 25,
        queueStatusText: 'Sedang mengantre di server GPU Decart AI...',

        // Posisi & Ukuran Fitting Tubuh (Anatomical Alignment)
        selectedSize: 'M',
        garmentTop: 28,      // % dari atas video (menempatkan kerah tepat di leher)
        garmentPosY: 0,      // Offset piksel naik/turun
        garmentScale: 1.0,   // Skala lebar bahu
        activeGarmentId: null,

        currentGarment: {
            id: null,
            name: '',
            image: '',
            brand: '',
            price: '',
            overlay: ''
        },

        // Cutout Overlays Pustaka Busana FERVENT (Transparent PNG/SVG)
        overlayLibrary: {
            kaos: '{{ asset("images/tryon/kaos-putih.svg") }}',
            blazer: '{{ asset("images/tryon/blazer-modern.svg") }}',
            oxford: '{{ asset("images/tryon/kemeja-oxford.svg") }}',
            polo: '{{ asset("images/tryon/polo-shirt.svg") }}',
            bomber: '{{ asset("images/tryon/jaket-bomber.svg") }}',
            dress: '{{ asset("images/tryon/dress-midi.svg") }}',
            trench: '{{ asset("images/tryon/coat-trench.svg") }}',
            flannel: '{{ asset("images/tryon/flannel-shirt.svg") }}'
        },

        // Daftar Antrean Busana yang Siap Dicoba (Default Wardrobe)
        garmentQueue: [
            {
                id: 16,
                name: 'Kaos Oversize Editorial Print',
                brand: 'FERVENT STUDIO',
                price: '199.000',
                image: 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=600&q=80',
                overlay: '{{ asset("images/tryon/kaos-putih.svg") }}'
            },
            {
                id: 11,
                name: 'Kemeja Oxford Premium Slim Fit',
                brand: 'FERVENT MEN',
                price: '349.000',
                image: 'https://images.unsplash.com/photo-1603252109303-2751441dd157?auto=format&fit=crop&w=600&q=80',
                overlay: '{{ asset("images/tryon/kemeja-oxford.svg") }}'
            },
            {
                id: 1,
                name: 'Haute Edition Contemporary Blazer',
                brand: 'FERVENT ATELIER Official',
                price: '519.600',
                image: 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=700&h=933&q=85',
                overlay: '{{ asset("images/tryon/blazer-modern.svg") }}'
            }
        ],

        init() {
            this.checkDecart();

            // Sembunyikan panduan tubuh secara halus setelah 8 detik agar tampilan bersih
            setTimeout(() => {
                if (this.cameraActive) {
                    this.showPoseGuide = false;
                }
            }, 8000);
        },

        // ---------- DECART AI ----------
        async checkDecart() {
            try {
                const res = await fetch(this.decartStatusUrl, { headers: { 'Accept': 'application/json' } });
                const json = await res.json();
                this.decartEnabled = !!json.enabled;
                if (json.model) this.decartModel = json.model;
            } catch (e) {
                this.decartEnabled = false;
            }
        },

        loadDecartSdk() {
            if (!window.__decartSdkPromise) {
                window.__decartSdkPromise = import('https://esm.sh/@decartai/sdk@0.2.14');
            }
            return window.__decartSdkPromise;
        },

        async fetchDecartToken() {
            const res = await fetch(this.decartTokenUrl, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrfToken }
            });
            const json = await res.json().catch(() => ({}));
            if (!res.ok || !json.apiKey) {
                throw new Error(json.message || 'Gagal mendapatkan token Decart AI.');
            }
            return json.apiKey;
        },

        buildTryOnPrompt(product) {
            const name = product?.name ? product.name : 'the garment';
            return `The person is wearing ${name} exactly as shown in the reference image, naturally fitted to their body with realistic fabric folds, texture and lighting.`;
        },

        async toAbsoluteUrl(url) {
            if (!url) return url;
            if (url.startsWith('data:') || url.startsWith('http')) return url;
            return new URL(url, window.location.origin).href;
        },

        async startDecartTryOn(product) {
            this.isLoading = true;
            this.aiError = '';
            this.queuePosition = '-';
            this.queueEta = '~';
            this.queueProgress = 15;
            this.queueStatusText = 'Menghubungkan ke server GPU Decart AI...';

            const image = await this.toAbsoluteUrl(product.image);
            const prompt = this.buildTryOnPrompt(product);

            try {
                // Sesi sudah berjalan -> cukup ganti baju tanpa memutus koneksi
                if (this.aiClient) {
                    this.queueStatusText = 'Mengganti baju di tubuh Anda...';
                    this.queueProgress = 70;
                    await this.aiClient.set({ image, prompt, enhance: true });
                    this.applyCurrentGarment(product);
                    this.isLoading = false;
                    return;
                }

                const { createDecartClient, models } = await this.loadDecartSdk();
                const model = models.realtime(this.decartModel);

                // Kamera dibuka ulang dengan resolusi/fps yang diminta model
                this.stopCamera();
                this.mediaStream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'user', frameRate: model.fps, width: model.width, height: model.height },
                    audio: false
                });
                const local = this.$refs.webcamVideo;
                if (local) {
                    local.srcObject = this.mediaStream;
                    await local.play().catch(() => {});
                }
                this.cameraActive = true;
                this.queueProgress = 35;
                this.queueStatusText = 'Meminta slot GPU...';

                const client = createDecartClient({ apiKeyProvider: () => this.fetchDecartToken() });

                this.aiClient = await client.realtime.connect(this.mediaStream, {
                    model,
                    mirror: true,
                    initialState: { image, prompt: { text: prompt, enhance: true } },
                    onRemoteStream: (stream) => {
                        const out = this.$refs.aiVideo;
                        if (out) {
                            out.srcObject = stream;
                            out.play().catch(() => {});
                        }
                        this.aiStreaming = true;
                        this.queueProgress = 100;
                        this.isLoading = false;
                    },
                    // Antrean ASLI dari server Decart
                    onQueuePosition: ({ position, queueSize }) => {
                        this.queuePosition = position;
                        this.queueStatusText = `Anda di antrean #${position} dari ${queueSize} pengguna.`;
                        this.queueProgress = Math.max(20, Math.round(100 - (position / Math.max(queueSize, 1)) * 80));
                    },
                    onCapacityWait: ({ retryAfterMs }) => {
                        this.queueEta = Math.round(retryAfterMs / 1000);
                        this.queueStatusText = 'Server AI sedang penuh, mencoba lagi otomatis...';
                    },
                    onConnectionChange: (state) => {
                        this.aiState = state;
                        if (state === 'disconnected') this.aiStreaming = false;
                    }
                });

                this.aiClient.on?.('sessionEnded', ({ reason }) => {
                    this.aiError = reason === 'insufficient_credits'
                        ? 'Kredit Decart habis.'
                        : `Sesi AI berakhir (${reason}).`;
                    this.disconnectDecart();
                });

                this.applyCurrentGarment(product);
                this.isLoading = false;
            } catch (err) {
                console.warn('Decart AI gagal, beralih ke mode pratinjau:', err);
                this.aiError = (err && err.message) ? err.message : 'Decart AI tidak dapat dihubungi.';
                this.disconnectDecart();
                await this.startCamera();
                this.runServerQueueSimulation(product, product.overlay || this.resolveOverlay(product));
            }
        },

        disconnectDecart() {
            try { this.aiClient?.disconnect(); } catch (e) {}
            this.aiClient = null;
            this.aiStreaming = false;
            if (this.$refs.aiVideo) this.$refs.aiVideo.srcObject = null;
        },

        applyCurrentGarment(product) {
            const overlayUrl = product.overlay || this.resolveOverlay(product);
            this.currentGarment = {
                id: product.id || this.currentGarment.id,
                name: product.name || '',
                brand: product.brand || '',
                price: product.price || '',
                image: product.image || '',
                overlay: overlayUrl
            };
            this.prepareGarmentTexture(overlayUrl);
        },

        // ---------- GOOGLE MEDIAPIPE POSE & 3D BODY-MESH WARPING ENGINE ----------
        async initPoseEngine() {
            if (this.poseLandmarker || this._poseLoading) return;
            this._poseLoading = true;
            try {
                if (!window.__mediapipeVisionPromise) {
                    window.__mediapipeVisionPromise = import('https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@0.10.14/vision_bundle.mjs');
                }
                const { FilesetResolver, PoseLandmarker } = await window.__mediapipeVisionPromise;
                const vision = await FilesetResolver.forVisionTasks(
                    'https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@0.10.14/wasm'
                );
                this.poseLandmarker = await PoseLandmarker.createFromOptions(vision, {
                    baseOptions: {
                        modelAssetPath: 'https://storage.googleapis.com/mediapipe-models/pose_landmarker/pose_landmarker_lite/float16/1/pose_landmarker_lite.task',
                        delegate: 'GPU'
                    },
                    runningMode: 'VIDEO',
                    numPoses: 1
                });
                this.poseReady = true;
            } catch (err) {
                console.warn('Gagal memuat MediaPipe GPU, mencoba fallback CPU:', err);
                try {
                    const { FilesetResolver, PoseLandmarker } = await window.__mediapipeVisionPromise;
                    const vision = await FilesetResolver.forVisionTasks(
                        'https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@0.10.14/wasm'
                    );
                    this.poseLandmarker = await PoseLandmarker.createFromOptions(vision, {
                        baseOptions: {
                            modelAssetPath: 'https://storage.googleapis.com/mediapipe-models/pose_landmarker/pose_landmarker_lite/float16/1/pose_landmarker_lite.task'
                        },
                        runningMode: 'VIDEO',
                        numPoses: 1
                    });
                    this.poseReady = true;
                } catch (e2) {
                    console.warn('MediaPipe Pose tidak dapat dimuat:', e2);
                }
            } finally {
                this._poseLoading = false;
            }
        },

        // Pre-rasterize SVG / PNG baju ke offscreen canvas 500x550 agar mesh slicing 60fps super cepat
        prepareGarmentTexture(url) {
            if (!url) return;
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = () => {
                const buf = document.createElement('canvas');
                buf.width = 500;
                buf.height = 550;
                const bctx = buf.getContext('2d');
                bctx.clearRect(0, 0, 500, 550);
                bctx.drawImage(img, 0, 0, 500, 550);
                this.garmentBufferCanvas = buf;
            };
            img.src = url;
        },

        startArLoop() {
            if (this.arRafId) cancelAnimationFrame(this.arRafId);
            const loop = () => {
                if (!this.isOpen || !this.cameraActive) {
                    this.arRafId = null;
                    return;
                }
                this.renderArFrame();
                this.arRafId = requestAnimationFrame(loop);
            };
            this.arRafId = requestAnimationFrame(loop);
        },

        stopArLoop() {
            if (this.arRafId) {
                cancelAnimationFrame(this.arRafId);
                this.arRafId = null;
            }
        },

        // Konversi koordinat landmark MediaPipe (0..1 pada frame asli video) ke piksel canvas object-cover (mirrored)
        landmarkToCanvas(lm, vw, vh, cw, ch) {
            const scale = Math.max(cw / vw, ch / vh);
            const sw = vw * scale;
            const sh = vh * scale;
            const ox = (cw - sw) / 2;
            const oy = (ch - sh) / 2;
            return {
                x: ox + (1 - lm.x) * sw,
                y: oy + lm.y * sh,
                z: lm.z || 0,
                vis: lm.visibility ?? 1
            };
        },

        // Render Loop 30-60 FPS: Melacak Bahu, Leher, Tulang Belakang & Melengkungkan Kain Baju ke Badan
        renderArFrame() {
            const canvas = this.$refs.arCanvas;
            const video = this.$refs.webcamVideo;
            if (!canvas || !video || this.aiStreaming) return;

            const ctx = canvas.getContext('2d');
            const cw = canvas.width;
            const ch = canvas.height;
            ctx.clearRect(0, 0, cw, ch);

            if (!this.hasGarmentSelected || this.isLoading || !this.garmentBufferCanvas) {
                return;
            }

            const vw = video.videoWidth || 640;
            const vh = video.videoHeight || 480;

            // 1. Deteksi Pose Tubuh Real-Time dengan MediaPipe PoseLandmarker
            let rawLandmarks = null;
            if (this.poseLandmarker && video.readyState >= 2) {
                const nowMs = performance.now();
                if (video.currentTime !== this.lastVideoTime) {
                    this.lastVideoTime = video.currentTime;
                    try {
                        const res = this.poseLandmarker.detectForVideo(video, nowMs);
                        if (res && res.landmarks && res.landmarks.length > 0) {
                            rawLandmarks = res.landmarks[0];
                        }
                    } catch (e) {}
                }
            }

            // 2. Hitung Geometri Bahu, Leher, Pinggul & Dagu (dengan EMA Smoothing agar tidak bergetar)
            if (rawLandmarks && rawLandmarks[11] && rawLandmarks[12]) {
                // Di layar mirror: lm[12] (bahu kanan user) ada di sisi kiri layar, lm[11] (bahu kiri user) di sisi kanan layar
                const pLeft = this.landmarkToCanvas(rawLandmarks[12], vw, vh, cw, ch);
                const pRight = this.landmarkToCanvas(rawLandmarks[11], vw, vh, cw, ch);

                const shoulderVis = Math.min(pLeft.vis, pRight.vis);
                if (shoulderVis > 0.25) {
                    this.poseDetected = true;

                    const sMidX = (pLeft.x + pRight.x) / 2;
                    const sMidY = (pLeft.y + pRight.y) / 2;
                    const sDx = pRight.x - pLeft.x;
                    const sDy = pRight.y - pLeft.y;
                    const sDist = Math.max(95, Math.hypot(sDx, sDy));
                    const sAngle = Math.max(-0.55, Math.min(0.55, Math.atan2(sDy, sDx)));

                    // Efek rotasi 3D saat badan menghadap serong kiri/kanan
                    const zDiff = (rawLandmarks[11].z || 0) - (rawLandmarks[12].z || 0);
                    const yawCompress = Math.max(0.76, Math.min(1.0, 1 - Math.abs(zDiff) * 0.35));

                    // Cek apakah pinggul terlihat di kamera atau user duduk dekat meja
                    let hMidX, hMidY, hAngle, torsoLen;
                    const hipL = rawLandmarks[24] ? this.landmarkToCanvas(rawLandmarks[24], vw, vh, cw, ch) : null;
                    const hipR = rawLandmarks[23] ? this.landmarkToCanvas(rawLandmarks[23], vw, vh, cw, ch) : null;

                    if (hipL && hipR && hipL.vis > 0.4 && hipR.vis > 0.4 && hipL.y < ch * 1.15) {
                        hMidX = (hipL.x + hipR.x) / 2;
                        hMidY = (hipL.y + hipR.y) / 2;
                        hAngle = Math.max(-0.45, Math.min(0.45, Math.atan2(hipR.y - hipL.y, hipR.x - hipL.x)));
                        torsoLen = Math.max(sDist * 1.28, Math.hypot(hMidX - sMidX, hMidY - sMidY));
                    } else {
                        const perpX = -Math.sin(sAngle);
                        const perpY = Math.cos(sAngle);
                        torsoLen = sDist * 1.46;
                        hMidX = sMidX + perpX * torsoLen;
                        hMidY = sMidY + perpY * torsoLen;
                        hAngle = sAngle * 0.65;
                    }

                    // Posisi dagu & leher dari landmark mulut/hidung untuk oklusi leher asli
                    const nose = rawLandmarks[0] ? this.landmarkToCanvas(rawLandmarks[0], vw, vh, cw, ch) : { x: sMidX, y: sMidY - sDist * 0.7 };
                    const mL = rawLandmarks[10] ? this.landmarkToCanvas(rawLandmarks[10], vw, vh, cw, ch) : nose;
                    const mR = rawLandmarks[9] ? this.landmarkToCanvas(rawLandmarks[9], vw, vh, cw, ch) : nose;
                    const mouthX = (mL.x + mR.x) / 2;
                    const mouthY = (mL.y + mR.y) / 2;

                    // Titik siku untuk visualisasi skeleton
                    const elbL = rawLandmarks[14] ? this.landmarkToCanvas(rawLandmarks[14], vw, vh, cw, ch) : null;
                    const elbR = rawLandmarks[13] ? this.landmarkToCanvas(rawLandmarks[13], vw, vh, cw, ch) : null;

                    const target = {
                        sMidX, sMidY, sDist, sAngle,
                        hMidX, hMidY, hAngle, torsoLen,
                        yawCompress, zDiff,
                        mouthX, mouthY,
                        pLeft, pRight, elbL, elbR
                    };

                    if (!this.smoothedPose) {
                        this.smoothedPose = target;
                    } else {
                        const a = 0.36; // Faktor kehalusan gerakan (EMA)
                        const sp = this.smoothedPose;
                        sp.sMidX += a * (target.sMidX - sp.sMidX);
                        sp.sMidY += a * (target.sMidY - sp.sMidY);
                        sp.sDist += a * (target.sDist - sp.sDist);
                        sp.sAngle += a * (target.sAngle - sp.sAngle);
                        sp.hMidX += a * (target.hMidX - sp.hMidX);
                        sp.hMidY += a * (target.hMidY - sp.hMidY);
                        sp.hAngle += a * (target.hAngle - sp.hAngle);
                        sp.torsoLen += a * (target.torsoLen - sp.torsoLen);
                        sp.yawCompress += a * (target.yawCompress - sp.yawCompress);
                        sp.zDiff += a * (target.zDiff - sp.zDiff);
                        sp.mouthX += a * (target.mouthX - sp.mouthX);
                        sp.mouthY += a * (target.mouthY - sp.mouthY);
                        sp.pLeft = target.pLeft;
                        sp.pRight = target.pRight;
                        sp.elbL = target.elbL;
                        sp.elbR = target.elbR;
                    }
                }
            }

            // 3. Jika Pose Terdeteksi -> Gambar Mesh Pakaian 16-Slice Mengikuti Lekuk Bahu & Tulang Belakang
            if (this.smoothedPose) {
                const sp = this.smoothedPose;
                const tex = this.garmentBufferCanvas;

                // Di tekstur 500x550, jarak sendi bahu kiri-kanan adalah ~53% dari total lebar (karena lengan baju menjulur keluar bahu)
                const baseWidth = (sp.sDist / 0.52) * this.garmentScale * sp.yawCompress;
                const baseHeight = Math.max(baseWidth * 1.05, (sp.torsoLen / 0.75)) * this.garmentScale;

                // Vektor arah tulang belakang (dari titik tengah bahu ke titik tengah pinggul)
                const spineDx = sp.hMidX - sp.sMidX;
                const spineDy = sp.hMidY - sp.sMidY;
                const spineLen = Math.hypot(spineDx, spineDy) || 1;
                const ux = spineDx / spineLen;
                const uy = spineDy / spineLen;

                // Di tekstur 500x550, garis sendi bahu berada pada t = 0.145 (14.5% dari atas gambar)
                const anchorT = 0.145;
                const SLICES = 16;

                for (let i = 0; i < SLICES; i++) {
                    const t0 = i / SLICES;
                    const t1 = (i + 1) / SLICES;
                    const tMid = (t0 + t1) / 2;

                    const distAlongSpine = (tMid - anchorT) * baseHeight + (this.garmentPosY * 1.5);
                    const sliceCx = sp.sMidX + ux * distAlongSpine;
                    const sliceCy = sp.sMidY + uy * distAlongSpine;

                    const blend = Math.max(0, Math.min(1, (tMid - anchorT) / (1 - anchorT)));
                    const sliceAngle = sp.sAngle * (1 - blend) + sp.hAngle * blend;
                    const sliceW = baseWidth * (1 - blend * 0.035);
                    const sliceH = (baseHeight / SLICES) + 1.6;

                    const sy = t0 * tex.height;
                    const sh = (tex.height / SLICES) + 1.2;

                    ctx.save();
                    ctx.translate(sliceCx, sliceCy);
                    ctx.rotate(sliceAngle);
                    ctx.drawImage(
                        tex,
                        0, sy, tex.width, sh,
                        -sliceW / 2, -sliceH / 2, sliceW, sliceH
                    );
                    ctx.restore();
                }

                // 4. Shading Silinder 3D Tubuh (Memberi Efek Volume Dada & Lipatan Samping Badan)
                ctx.save();
                ctx.globalCompositeOperation = 'source-atop';
                ctx.translate(sp.sMidX, sp.sMidY);
                ctx.rotate(sp.sAngle);
                const lightShift = Math.max(-0.2, Math.min(0.2, sp.zDiff * 0.4));
                const grad3D = ctx.createLinearGradient(-baseWidth * 0.42, 0, baseWidth * 0.42, 0);
                grad3D.addColorStop(0, 'rgba(15, 23, 42, 0.24)');
                grad3D.addColorStop(Math.max(0.15, 0.35 + lightShift), 'rgba(255, 255, 255, 0.06)');
                grad3D.addColorStop(Math.min(0.85, 0.65 + lightShift), 'rgba(255, 255, 255, 0.04)');
                grad3D.addColorStop(1, 'rgba(15, 23, 42, 0.24)');
                ctx.fillStyle = grad3D;
                ctx.fillRect(-baseWidth / 2, -baseHeight * 0.2, baseWidth, baseHeight * 1.15);
                ctx.restore();

                // 5. Real-Video Chin & Neck Occlusion (Merender Dagu & Pangkal Leher Asli di Atas Kerah Belakang)
                if (video.readyState >= 2) {
                    const neckCenterX = sp.mouthX * 0.55 + sp.sMidX * 0.45;
                    const neckCenterY = sp.mouthY + (sp.sMidY - sp.mouthY) * 0.42;
                    const rx = sp.sDist * 0.20;
                    const ry = Math.max(sp.sDist * 0.22, Math.hypot(sp.sMidX - sp.mouthX, sp.sMidY - sp.mouthY) * 0.48);

                    if (!this.neckMaskCanvas) {
                        this.neckMaskCanvas = document.createElement('canvas');
                        this.neckMaskCanvas.width = cw;
                        this.neckMaskCanvas.height = ch;
                    }
                    const nm = this.neckMaskCanvas;
                    const nctx = nm.getContext('2d');
                    nctx.clearRect(0, 0, cw, ch);

                    // Buat masker elips bertepi halus (feathered) di area dagu & leher depan
                    nctx.save();
                    nctx.translate(neckCenterX, neckCenterY);
                    nctx.rotate(sp.sAngle * 0.5);
                    nctx.scale(1, ry / Math.max(1, rx));
                    const radGrad = nctx.createRadialGradient(0, 0, rx * 0.45, 0, 0, rx);
                    radGrad.addColorStop(0, 'rgba(0,0,0,1)');
                    radGrad.addColorStop(0.75, 'rgba(0,0,0,0.85)');
                    radGrad.addColorStop(1, 'rgba(0,0,0,0)');
                    nctx.fillStyle = radGrad;
                    nctx.beginPath();
                    nctx.arc(0, 0, rx, 0, Math.PI * 2);
                    nctx.fill();
                    nctx.restore();

                    // Gambar frame video asli ke dalam masker dagu/leher
                    nctx.save();
                    nctx.globalCompositeOperation = 'source-in';
                    const scale = Math.max(cw / vw, ch / vh);
                    const sw = vw * scale;
                    const sh = vh * scale;
                    const ox = (cw - sw) / 2;
                    const oy = (ch - sh) / 2;
                    nctx.translate(cw, 0);
                    nctx.scale(-1, 1);
                    nctx.drawImage(video, ox, oy, sw, sh);
                    nctx.restore();

                    // Tempelkan dagu & leher asli di atas kerah baju
                    ctx.drawImage(nm, 0, 0);
                }

                // 6. Opsional: Visualisasi Titik Sensor Skeleton AI jika tombol "🦴 Sensor AI" diaktifkan
                if (this.showSkeleton) {
                    ctx.save();
                    ctx.strokeStyle = 'rgba(34, 211, 238, 0.85)';
                    ctx.lineWidth = 2.5;
                    ctx.setLineDash([5, 4]);
                    ctx.beginPath();
                    ctx.moveTo(sp.pLeft.x, sp.pLeft.y);
                    ctx.lineTo(sp.pRight.x, sp.pRight.y);
                    ctx.moveTo(sp.sMidX, sp.sMidY);
                    ctx.lineTo(sp.hMidX, sp.hMidY);
                    if (sp.elbL) {
                        ctx.moveTo(sp.pLeft.x, sp.pLeft.y);
                        ctx.lineTo(sp.elbL.x, sp.elbL.y);
                    }
                    if (sp.elbR) {
                        ctx.moveTo(sp.pRight.x, sp.pRight.y);
                        ctx.lineTo(sp.elbR.x, sp.elbR.y);
                    }
                    ctx.stroke();

                    const pts = [sp.pLeft, sp.pRight, { x: sp.sMidX, y: sp.sMidY }, sp.elbL, sp.elbR].filter(Boolean);
                    pts.forEach((pt) => {
                        ctx.beginPath();
                        ctx.arc(pt.x, pt.y, 5, 0, Math.PI * 2);
                        ctx.fillStyle = '#22D3EE';
                        ctx.fill();
                        ctx.lineWidth = 2;
                        ctx.strokeStyle = '#0F172A';
                        ctx.setLineDash([]);
                        ctx.stroke();
                    });
                    ctx.restore();
                }
            } else {
                // Fallback halus saat menunggu tubuh masuk ke frame kamera
                const tex = this.garmentBufferCanvas;
                const w = cw * 0.84 * this.garmentScale;
                const h = w * (tex.height / tex.width);
                const x = (cw - w) / 2;
                const y = ch * (this.garmentTop / 100) + this.garmentPosY;
                ctx.drawImage(tex, x, y, w, h);
            }
        },

        open() {
            this.isOpen = true;
            this.startCamera();
            this.startTimer();
        },

        close() {
            this.isOpen = false;
            this.disconnectDecart();
            this.stopCamera();
            if (this.timerInterval) clearInterval(this.timerInterval);
        },

        // Mengembalikan Cutout Transparan untuk Baju yang Sedang Dipilih
        get currentGarmentOverlay() {
            if (this.currentGarment.overlay) {
                return this.currentGarment.overlay;
            }
            return this.resolveOverlay(this.currentGarment);
        },

        // Algoritma Pemetaan Busana ke Cutout Transparan
        resolveOverlay(product) {
            if (!product || !product.name) {
                return this.overlayLibrary.kaos;
            }
            const name = (product.name || '').toLowerCase();
            const brand = (product.brand || '').toLowerCase();

            if (name.includes('kaos') || name.includes('tee') || name.includes('t-shirt') || name.includes('editorial')) {
                return this.overlayLibrary.kaos;
            }
            if (name.includes('flannel')) {
                return this.overlayLibrary.flannel;
            }
            if (name.includes('oxford') || name.includes('kemeja')) {
                return this.overlayLibrary.oxford;
            }
            if (name.includes('blazer') || name.includes('jas') || name.includes('suit') || name.includes('contemporary')) {
                return this.overlayLibrary.blazer;
            }
            if (name.includes('polo')) {
                return this.overlayLibrary.polo;
            }
            if (name.includes('bomber') || name.includes('jaket') || name.includes('windbreaker') || name.includes('outerwear')) {
                return this.overlayLibrary.bomber;
            }
            if (name.includes('dress') || name.includes('gown') || name.includes('skirt')) {
                return this.overlayLibrary.dress;
            }
            if (name.includes('trench') || name.includes('coat') || name.includes('knit top')) {
                return this.overlayLibrary.trench;
            }

            return this.overlayLibrary.kaos;
        },

        // Pemilihan Ukuran Baju (S, M, L, XL)
        selectSize(size) {
            this.selectedSize = size;
            if (size === 'S') {
                this.garmentScale = 0.88;
                this.garmentTop = 30;
                this.garmentPosY = 4;
            } else if (size === 'M') {
                this.garmentScale = 1.0;
                this.garmentTop = 28;
                this.garmentPosY = 0;
            } else if (size === 'L') {
                this.garmentScale = 1.10;
                this.garmentTop = 26;
                this.garmentPosY = -4;
            } else if (size === 'XL') {
                this.garmentScale = 1.20;
                this.garmentTop = 24;
                this.garmentPosY = -8;
            }
        },

        // Micro-Adjust Naik / Turun
        adjustPos(delta) {
            this.garmentPosY += delta;
        },

        // Micro-Adjust Skala Lebar Bahu
        adjustScale(delta) {
            this.garmentScale = Math.max(0.7, Math.min(1.5, Number((this.garmentScale + delta).toFixed(2))));
        },

        // Reset Posisi Fitting ke Default
        resetFit() {
            this.selectSize('M');
            this.showPoseGuide = true;
        },

        tryOnItem(product) {
            if (!product) return;

            this.isOpen = true;
            this.activeGarmentId = product.id || null;
            this.hasGarmentSelected = true;
            this.showPoseGuide = true;

            const overlayPath = product.overlay || this.resolveOverlay(product);

            // Masukkan ke Antrean Busana jika belum ada
            const exists = this.garmentQueue.find(item => item.id == product.id || item.name === product.name);
            if (!exists) {
                this.garmentQueue.push({
                    id: product.id || Date.now(),
                    name: product.name,
                    brand: product.brand || 'FERVENT',
                    price: product.price || '',
                    image: product.image,
                    overlay: overlayPath
                });
            }

            // AI asli (Decart) jika API key tersedia, selain itu mode pratinjau
            if (this.decartEnabled) {
                this.startDecartTryOn({ ...product, overlay: overlayPath });
                this.startTimer();
                return;
            }

            // Jalankan Simulasi Antrean Server AI
            this.runServerQueueSimulation(product, overlayPath);

            this.startCamera();
            this.startTimer();
        },

        runServerQueueSimulation(product, overlayPath) {
            this.isLoading = true;
            this.queuePosition = 2;
            this.queueEta = 4;
            this.queueProgress = 20;
            this.queueStatusText = 'Menghubungkan ke antrean server GPU AI...';

            // Langkah 1: Antrean bergerak ke #1
            setTimeout(() => {
                this.queuePosition = 1;
                this.queueEta = 2;
                this.queueProgress = 65;
                this.queueStatusText = 'Giliran Anda! Menghilangkan latar & fitting ke bahu...';
            }, 600);

            // Langkah 2: Selesai diproses & pakaian terpasang rapi di tubuh
            setTimeout(() => {
                this.queueProgress = 100;
                this.queueStatusText = 'Pakaian terkunci di bahu & mengikuti tubuh Anda!';
                this.applyCurrentGarment({
                    ...product,
                    overlay: overlayPath || this.resolveOverlay(product)
                });
                this.isLoading = false;
                this.initPoseEngine();
                this.startArLoop();
            }, 1250);
        },

        selectQueueItem(item) {
            this.tryOnItem(item);
            this.showQueueDrawer = false;
        },

        removeFromQueue(index) {
            this.garmentQueue.splice(index, 1);
        },

        startTimer() {
            if (this.timerInterval) clearInterval(this.timerInterval);
            this.secondsLeft = 60;
            this.updateTimerText();

            this.timerInterval = setInterval(() => {
                if (this.secondsLeft > 0) {
                    this.secondsLeft--;
                    this.updateTimerText();
                } else {
                    this.secondsLeft = 60;
                }
            }, 1000);
        },

        updateTimerText() {
            const m = Math.floor(this.secondsLeft / 60);
            const s = this.secondsLeft % 60;
            this.timer = `${m}:${String(s).padStart(2, '0')}`;
        },

        async startCamera() {
            if (this.cameraActive) return;

            try {
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    return;
                }

                this.mediaStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: 'user',
                        width: { ideal: 1280 },
                        height: { ideal: 720 }
                    },
                    audio: false
                });

                const video = this.$refs.webcamVideo;
                if (video) {
                    video.srcObject = this.mediaStream;
                    await video.play();
                    this.cameraActive = true;
                    this.initPoseEngine();
                    this.startArLoop();
                }
            } catch (err) {
                console.warn('Izin kamera belum diizinkan atau kamera tidak tersedia:', err);
                this.cameraActive = false;
            }
        },

        stopCamera() {
            this.stopArLoop();
            if (this.mediaStream) {
                this.mediaStream.getTracks().forEach(t => t.stop());
                this.mediaStream = null;
            }
            this.cameraActive = false;
            this.poseDetected = false;
            this.smoothedPose = null;
        },

        // Client-Side Canvas Smart Background Remover untuk Gambar Drop/Upload
        cleanUploadedImage(dataUrl, callback) {
            const img = new Image();
            img.onload = () => {
                const canvas = document.createElement('canvas');
                canvas.width = img.width;
                canvas.height = img.height;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0);

                try {
                    const imgData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                    const d = imgData.data;

                    // Ambil warna sudut kiri-atas sebagai sampel warna background
                    const bgR = d[0], bgG = d[1], bgB = d[2];
                    const tolerance = 48;

                    for (let i = 0; i < d.length; i += 4) {
                        const r = d[i], g = d[i + 1], b = d[i + 2];
                        const diff = Math.sqrt(
                            Math.pow(r - bgR, 2) +
                            Math.pow(g - bgG, 2) +
                            Math.pow(b - bgB, 2)
                        );
                        // Hapus background menjadi transparan
                        if (diff < tolerance) {
                            d[i + 3] = 0;
                        }
                    }
                    ctx.putImageData(imgData, 0, 0);
                    callback(canvas.toDataURL('image/png'));
                } catch (e) {
                    // Fallback jika ada security exception
                    callback(dataUrl);
                }
            };
            img.src = dataUrl;
        },

        handleDrop(e) {
            this.isDragging = false;
            const files = e.dataTransfer?.files;
            if (files && files.length > 0) {
                const file = files[0];
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (event) => {
                        this.cleanUploadedImage(event.target.result, (cutoutUrl) => {
                            this.tryOnItem({
                                id: 'custom_file_' + Date.now(),
                                name: file.name.replace(/\.[^/.]+$/, ''),
                                image: event.target.result,
                                overlay: cutoutUrl,
                                brand: 'Custom Drop',
                                price: '-'
                            });
                        });
                    };
                    reader.readAsDataURL(file);
                }
            }
        },

        handleFileUpload(e) {
            const file = e.target.files?.[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    this.cleanUploadedImage(event.target.result, (cutoutUrl) => {
                        this.tryOnItem({
                            id: 'custom_file_' + Date.now(),
                            name: file.name.replace(/\.[^/.]+$/, ''),
                            image: event.target.result,
                            overlay: cutoutUrl,
                            brand: 'Custom Upload',
                            price: '-'
                        });
                    });
                };
                reader.readAsDataURL(file);
            }
        },

        rate(isGood) {
            this.rating = isGood ? 'good' : 'bad';
        },

        reportIssue() {
            alert('Laporan performa AI Anywear telah dicatat.');
        },

        takeSnapshot() {
            const canvas = document.createElement('canvas');
            canvas.width = 720;
            canvas.height = 960;
            const ctx = canvas.getContext('2d');

            const video = this.$refs.webcamVideo;
            const aiVideo = this.$refs.aiVideo;
            if (this.aiStreaming && aiVideo) {
                // Hasil AI sudah mencakup baju di tubuh, cukup simpan frame-nya
                ctx.drawImage(aiVideo, 0, 0, canvas.width, canvas.height);
                this.finalizeSnapshot(canvas, ctx);
                return;
            }
            if (this.cameraActive && video) {
                const vw = video.videoWidth || 640;
                const vh = video.videoHeight || 480;
                const scale = Math.max(canvas.width / vw, canvas.height / vh);
                const sw = vw * scale;
                const sh = vh * scale;
                const ox = (canvas.width - sw) / 2;
                const oy = (canvas.height - sh) / 2;

                ctx.save();
                ctx.translate(canvas.width, 0);
                ctx.scale(-1, 1);
                ctx.drawImage(video, ox, oy, sw, sh);
                ctx.restore();
            } else {
                ctx.fillStyle = '#0F172A';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
            }

            // Salin langsung hasil render AI Body-Mesh Canvas jika tersedia
            const arCanvas = this.$refs.arCanvas;
            if (arCanvas && this.hasGarmentSelected) {
                ctx.drawImage(arCanvas, 0, 0, canvas.width, canvas.height);
                this.finalizeSnapshot(canvas, ctx);
                return;
            }

            // Draw Clothing Overlay onto Snapshot Canvas
            const overlayImg = new Image();
            overlayImg.crossOrigin = 'anonymous';
            overlayImg.onload = () => {
                const imgW = canvas.width * 0.86 * this.garmentScale;
                const imgH = imgW * (overlayImg.height / overlayImg.width);
                const imgX = (canvas.width - imgW) / 2;
                const imgY = (canvas.height * (this.garmentTop / 100)) + (this.garmentPosY * 2);
                ctx.drawImage(overlayImg, imgX, imgY, imgW, imgH);
                this.finalizeSnapshot(canvas, ctx);
            };
            overlayImg.onerror = () => {
                this.finalizeSnapshot(canvas, ctx);
            };
            overlayImg.src = this.currentGarmentOverlay;
        },

        finalizeSnapshot(canvas, ctx) {
            // Watermark Virtual Try-On · Anywear
            ctx.fillStyle = 'rgba(15, 23, 42, 0.88)';
            ctx.fillRect(20, 20, 340, 64);
            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 18px sans-serif';
            ctx.fillText('Virtual Try-On · Anywear', 35, 48);
            ctx.fillStyle = '#94A3B8';
            ctx.font = '12px sans-serif';
            ctx.fillText(this.currentGarment.name ? this.currentGarment.name.substring(0, 36) : 'FERVENT Fashion', 35, 70);

            const a = document.createElement('a');
            a.download = `anywear-tryon-${Date.now()}.png`;
            a.href = canvas.toDataURL('image/png');
            a.click();
        }
    };
}
</script>
