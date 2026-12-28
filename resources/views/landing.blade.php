@extends('layouts.app')

@section('title', ($novel->title ?? 'Antara Sahabat dan Bukti') . ' — Novel Thriller Misteri Berbasis AR')

@push('head')
    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js"></script>
@endpush

@section('content')
<!-- 1. HERO SECTION — TKP GUDANG OLAHRAGA & PRATINJAU BUKTI AR -->
<section class="relative overflow-hidden border-b border-[#a88b52]/35 bg-[#121015]">
    <!-- Atmospheric TKP Warehouse Backdrop -->
    <div class="absolute inset-0 pointer-events-none">
        <img src="{{ asset('assets/Gudangg.jpeg') }}" alt="" class="w-full h-full object-cover opacity-20">
        <div class="absolute inset-0 bg-gradient-to-r from-[#121015] via-[#2b0910]/90 to-[#121015]/95"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20 grid lg:grid-cols-12 gap-10 items-center relative">
        <!-- Left Hero Copy -->
        <div class="lg:col-span-6 space-y-6">
            <div class="relative max-w-md">
                <img src="{{ asset('assets/hehei.png') }}" alt="Pita Ornamen Novel" class="w-full h-12 sm:h-14 object-fill rounded-md shadow-xl">
                <div class="absolute inset-0 flex items-center justify-center px-6">
                    <span class="font-display text-[10px] sm:text-xs font-extrabold uppercase tracking-[0.2em] text-[#f5e6c3] drop-shadow">
                        {{ $novel->genre ?? 'Thriller Misteri Sekolah' }}
                    </span>
                </div>
            </div>

            <div class="space-y-2">
                <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.35rem] font-extrabold tracking-tight leading-[1.08] text-[#f7ebd1]">
                    ANTARA SAHABAT
                    <span class="block text-[#d94656]">&amp; BUKTI</span>
                </h1>
            </div>

            <p class="text-[#e0d2b8] text-base sm:text-lg leading-relaxed max-w-xl">
                {{ $novel->subtitle ?? 'Satu sahabat ternyata pembunuh. Telusuri TKP Gudang Olahraga, analisis titik buta CCTV, dan pindai barcode di setiap halaman untuk mengungkap pelakunya.' }}
            </p>

            <div class="flex flex-wrap gap-3 pt-1">
                <a href="#papan-bukti" class="px-6 py-3 rounded-xl bg-[#7a1624] hover:bg-[#961c2d] text-[#f8ecd0] border border-[#c9a96e]/75 font-bold text-sm shadow-lg shadow-black/50 transition">
                    Periksa Papan Bukti
                </a>
                <a href="{{ route('guidebook') }}" class="px-6 py-3 rounded-xl bg-[#1e1922]/90 hover:bg-[#2a222f] text-[#e8cf94] border border-[#a88b52]/55 font-bold text-sm transition">
                    Baca Guidebook
                </a>
            </div>

            <!-- 4 Highlight Stat Boxes -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                <div class="rounded-2xl bg-[#17131b]/90 border border-[#a88b52]/40 px-4 py-3">
                    <div class="text-xl font-display font-extrabold text-[#f5e7c9]">{{ $novel->total_chapters ?? 5 }}</div>
                    <div class="text-xs text-[#b9ab92] mt-0.5">Bab Kasus</div>
                </div>
                <div class="rounded-2xl bg-[#17131b]/90 border border-[#a88b52]/40 px-4 py-3">
                    <div class="text-xl font-display font-extrabold text-[#f5e7c9]">{{ $scenes->count() }}</div>
                    <div class="text-xs text-[#b9ab92] mt-0.5">Adegan AR</div>
                </div>
                <div class="rounded-2xl bg-[#17131b]/90 border border-[#a88b52]/40 px-4 py-3">
                    <div class="text-xl font-display font-extrabold text-[#f5e7c9]">{{ $barcodesCount }}</div>
                    <div class="text-xs text-[#b9ab92] mt-0.5">Barcode Bukti</div>
                </div>
                <div class="rounded-2xl bg-[#17131b]/90 border border-[#a88b52]/40 px-4 py-3">
                    <div class="text-xl font-display font-extrabold text-[#d94656]">{{ $characters->count() }}</div>
                    <div class="text-xs text-[#b9ab92] mt-0.5">Profil Tokoh</div>
                </div>
            </div>
        </div>

        <!-- Right Interactive AR Evidence Frame -->
        <div class="lg:col-span-6">
            <div class="relative rounded-3xl border border-dashed border-[#c9a96e]/55 bg-[#19141d]/95 backdrop-blur-md p-5 sm:p-7 shadow-2xl hover:border-[#c9a96e]/80 transition duration-300">
                <div class="rounded-2xl bg-[#110e14] border border-[#a88b52]/45 overflow-hidden">
                    <div class="h-56 sm:h-64 bg-[#19151e] relative flex items-center justify-center overflow-hidden">
                        <img
                            id="hero-evidence-img"
                            src="{{ asset('assets/Gudangg.jpeg') }}"
                            alt="TKP Gudang Olahraga"
                            class="w-full h-full object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-[#110e14] via-transparent to-transparent"></div>
                        <span id="hero-evidence-tag" class="absolute bottom-3 left-4 px-3 py-1 rounded-full bg-[#4a0e17]/95 border border-[#c9a96e]/50 text-[11px] font-bold uppercase tracking-wider text-[#f3e3bf]">
                            Bukti TKP • Bab 1
                        </span>
                    </div>
                    <div class="p-5 space-y-1.5">
                        <h2 id="hero-evidence-title" class="text-lg sm:text-xl font-display font-extrabold text-[#f7ebd1]">
                            TKP Gudang Olahraga
                        </h2>
                        <p id="hero-evidence-desc" class="text-xs sm:text-sm text-[#cbbda4] leading-relaxed">
                            Bercak darah di meja kayu, rak besi roboh, dan korek api zippo berlogo tengkorak menjadi petunjuk pertama.
                        </p>
                    </div>
                </div>

                <!-- 4 Evidence Switcher Tabs -->
                <div class="mt-4">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <button
                            type="button"
                            data-evidence-tab
                            data-evidence-img="{{ asset('assets/Gudangg.jpeg') }}"
                            data-evidence-tag="Bukti TKP • Bab 1"
                            data-evidence-title="TKP Gudang Olahraga"
                            data-evidence-desc="Bercak darah di meja kayu, rak besi roboh, dan korek api zippo berlogo tengkorak menjadi petunjuk pertama."
                            class="flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl text-xs font-bold border border-[#a88b52]/45 transition cursor-pointer bg-[#7a1624] text-[#f6ead0] ring-2 ring-[#d4af63] shadow-lg"
                        >
                            <span>TKP Gudang</span>
                        </button>
                        <button
                            type="button"
                            data-evidence-tab
                            data-evidence-img="{{ asset('assets/denah.jpeg') }}"
                            data-evidence-tag="Analisis Rute • Bab 2"
                            data-evidence-title="Denah Titik Buta CCTV"
                            data-evidence-desc="Rute tersembunyi pelaku melalui koridor belakang tanpa terekam kamera CCTV-01, CCTV-02, maupun CCTV-03."
                            class="flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl text-xs font-bold border border-[#a88b52]/45 transition cursor-pointer bg-[#1b171f] hover:bg-[#2a212b] text-[#e8d9b8]"
                        >
                            <span>Denah CCTV</span>
                        </button>
                        <button
                            type="button"
                            data-evidence-tab
                            data-evidence-img="{{ asset('assets/gembok.png') }}"
                            data-evidence-tag="Barang Bukti • Gembok"
                            data-evidence-title="Gembok Gudang Olahraga"
                            data-evidence-desc="Gembok kuningan pintu gudang olahraga yang menyimpan kunci pembuka misteri ruang kejadian."
                            class="flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl text-xs font-bold border border-[#a88b52]/45 transition cursor-pointer bg-[#1b171f] hover:bg-[#2a212b] text-[#e8d9b8]"
                        >
                            <span>Gembok</span>
                        </button>
                        <button
                            type="button"
                            data-evidence-tab
                            data-evidence-img="{{ asset('assets/chat_fudo.png') }}"
                            data-evidence-tag="Bukti Digital • Bab 3"
                            data-evidence-title="Chat Alibi Sakit Fudo"
                            data-evidence-desc="Alibi izin ke dokter Ling yang bertentangan dengan aktivitas online ponsel di jam kejadian."
                            class="flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl text-xs font-bold border border-[#a88b52]/45 transition cursor-pointer bg-[#1b171f] hover:bg-[#2a212b] text-[#e8d9b8]"
                        >
                            <span>Chat Alibi</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. KARAKTER UTAMA — GALERI KARTU PROFIL ASLI -->
<section id="karakter" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
    <div class="text-center max-w-3xl mx-auto mb-12 space-y-3">
        <span class="inline-block px-4 py-1.5 rounded-full bg-[#4a0e17] text-[#e8cf94] text-xs font-bold border border-[#c9a96e]/50">
            Kartu Profil Karakter &amp; Tersangka
        </span>
        <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-[#f7ebd1] tracking-tight">
            Empat Sosok di Balik Misteri Sekolah
        </h2>
        <p class="text-sm sm:text-base text-[#cbbda4]">
            Klik kartu tokoh di bawah ini untuk membuka dossier karakteristik lengkap dari buku novel AR.
        </p>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($characters as $character)
            <article class="bg-[#1b1720] rounded-2xl border-2 border-[#a88b52]/65 shadow-2xl overflow-hidden flex flex-col group hover:-translate-y-1 hover:border-[#d4af63] transition duration-300">
                <button
                    type="button"
                    data-char-card-large="{{ asset($character->card_large_path ?? 'assets/Card_Besar_Irfan.jpeg') }}"
                    data-char-name="{{ $character->name }}"
                    class="relative overflow-hidden bg-[#121015] aspect-[3/4] cursor-pointer text-left"
                >
                    <img
                        src="{{ asset($character->card_small_path ?? 'assets/Card_Kecil_Irfan.jpeg') }}"
                        alt="Kartu {{ $character->name }}"
                        class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-300"
                    >
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-lg bg-black/75 border border-[#c9a96e]/60 text-[10px] font-bold text-[#f5e7c9]">
                        Lihat Profil
                    </span>
                </button>

                <div class="p-5 flex-1 flex flex-col justify-between gap-3 bg-[#efe3c8] text-[#241714] border-t-2 border-[#a88b52]">
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-display text-lg font-extrabold text-[#6e111f]">{{ $character->name }}</h3>
                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-[#7a1624] text-[#f7ebd1]">
                                {{ $character->role }}
                            </span>
                        </div>
                        @if ($character->trait_badge)
                            <p class="text-xs font-bold text-[#7a1624]">{{ $character->trait_badge }}</p>
                        @endif
                        <p class="text-xs text-[#3a2720] leading-relaxed">{{ $character->description }}</p>
                    </div>

                    <button
                        type="button"
                        data-char-card-large="{{ asset($character->card_large_path ?? 'assets/Card_Besar_Irfan.jpeg') }}"
                        data-char-name="{{ $character->name }}"
                        class="w-full py-2 rounded-lg bg-[#7a1624] hover:bg-[#931c2c] text-[#f8ecd0] border border-[#a88b52] text-xs font-bold transition cursor-pointer"
                    >
                        Buka Kartu Profil
                    </button>
                </div>
            </article>
        @endforeach
    </div>

    <!-- Pratinjau 3D Interaktif Karakter Utama (Irfan, Fudo, Galing) -->
    @php
        $models3d = [
            [
                'key' => 'irfan',
                'name' => 'Irfan',
                'role' => 'Tokoh Utama • Penyelidik',
                'desc' => 'Model 3D interaktif Irfan. Seret untuk memutar 360° dan perbesar untuk melihat detail karakter yang tampil di AR.',
                'src' => asset('assets/models/irfan.glb'),
                'poster' => asset('assets/Card_Kecil_Irfan.jpeg'),
                'dot' => 'bg-rose-500',
            ],
            [
                'key' => 'fudo',
                'name' => 'Fudo',
                'role' => 'Tokoh Utama • Analis',
                'desc' => 'Model 3D interaktif Fudo dalam pose menyapa. Putar sudut pandang 360° langsung dari browser.',
                'src' => asset('assets/models/fudo.glb'),
                'poster' => asset('assets/Card_Kecil_Fudo.jpeg'),
                'dot' => 'bg-amber-400',
            ],
            [
                'key' => 'galing',
                'name' => 'Galing',
                'role' => 'Tokoh Utama • Sahabat Loyal',
                'desc' => 'Model 3D interaktif Galing. Jelajahi tampilan 3D karakter utama yang terhubung dengan buku AR.',
                'src' => asset('assets/models/galing.glb'),
                'poster' => asset('assets/Card_Kecil_Galing.jpeg'),
                'dot' => 'bg-sky-400',
            ],
        ];
        $initialModel = $models3d[0];
    @endphp

    <div class="mt-12 rounded-3xl border-2 border-[#a88b52]/65 bg-[#1b1720] shadow-2xl overflow-hidden grid lg:grid-cols-12">
        <!-- 3D Stage -->
        <div class="lg:col-span-8 relative bg-[radial-gradient(circle_at_center,_#5a121e_0%,_#1e1218_55%,_#110e14_100%)] min-h-[380px] sm:min-h-[460px] flex items-center justify-center">
            <span class="absolute top-4 left-4 z-10 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-black/60 border border-[#c9a96e]/50 text-[11px] font-bold uppercase tracking-wider text-[#f3e3bf]">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Mode 3D Interaktif
            </span>
            <span class="absolute bottom-4 left-1/2 -translate-x-1/2 z-10 px-3.5 py-1 rounded-full bg-black/60 border border-[#a88b52]/40 text-[11px] font-medium text-[#dfd2b7] whitespace-nowrap">
                Seret untuk putar 360° • Scroll / cubit untuk zoom
            </span>

            <model-viewer
                id="character-3d-viewer"
                src="{{ $initialModel['src'] }}"
                poster="{{ $initialModel['poster'] }}"
                alt="Model 3D {{ $initialModel['name'] }}"
                auto-rotate
                rotation-per-second="18deg"
                camera-controls
                shadow-intensity="1"
                exposure="1.05"
                loading="eager"
                style="width: 100%; height: 460px; background: transparent;"
            ></model-viewer>
        </div>

        <!-- Character 3D Controls -->
        <div class="lg:col-span-4 p-6 sm:p-8 flex flex-col justify-between gap-6 border-t lg:border-t-0 lg:border-l border-[#a88b52]/35 bg-[#16121a]">
            <div class="space-y-3">
                <span class="inline-block px-3 py-1 rounded-full bg-[#4a0e17] text-[#e8cf94] text-[11px] font-bold border border-[#c9a96e]/40">
                    Pratinjau 3D Karakter Utama
                </span>
                <h3 id="model-3d-name" class="font-display text-2xl sm:text-3xl font-extrabold text-[#f7ebd1]">
                    {{ $initialModel['name'] }}
                </h3>
                <p id="model-3d-role" class="text-xs font-bold uppercase tracking-wider text-[#d94656]">
                    {{ $initialModel['role'] }}
                </p>
                <p id="model-3d-desc" class="text-sm text-[#cbbda4] leading-relaxed">
                    {{ $initialModel['desc'] }}
                </p>
            </div>

            <div class="space-y-2.5">
                <div class="text-[11px] font-bold uppercase tracking-wider text-[#c9a96e]">
                    Pilih Karakter 3D
                </div>
                <div class="grid gap-2">
                    @foreach ($models3d as $index => $m)
                        <button
                            type="button"
                            data-model-tab
                            data-model-src="{{ $m['src'] }}"
                            data-model-poster="{{ $m['poster'] }}"
                            data-model-name="{{ $m['name'] }}"
                            data-model-role="{{ $m['role'] }}"
                            data-model-desc="{{ $m['desc'] }}"
                            class="w-full px-4 py-3 rounded-xl border border-[#a88b52]/45 flex items-center justify-between gap-3 text-left transition cursor-pointer {{ $index === 0 ? 'bg-[#7a1624] text-[#f6ead0] ring-2 ring-[#d4af63] shadow-lg' : 'bg-[#1b171f] hover:bg-[#2a212b] text-[#e8d9b8]' }}"
                        >
                            <span class="flex items-center gap-3">
                                <span class="w-2.5 h-2.5 rounded-full shrink-0 {{ $m['dot'] }}"></span>
                                <span>
                                    <span class="block text-sm font-bold leading-tight">{{ $m['name'] }}</span>
                                    <span class="block text-[11px] opacity-80">{{ $m['role'] }}</span>
                                </span>
                            </span>
                            <span class="text-xs font-mono opacity-80">3D</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. PAPAN BUKTI INVESTIGASI (GUDANG, DENAH CCTV, GEMBOK, CHAT ALIBI) -->
<section id="papan-bukti" class="bg-[#18141c] border-y border-[#a88b52]/30 py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center max-w-3xl mx-auto space-y-3">
            <span class="inline-block px-4 py-1.5 rounded-full bg-[#4a0e17] text-[#e8cf94] text-xs font-bold border border-[#c9a96e]/50">
                Papan Bukti &amp; Rekonstruksi AR
            </span>
            <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-[#f7ebd1] tracking-tight">
                Jejak Bukti yang Dihidupkan Lewat Barcode
            </h2>
            <p class="text-sm sm:text-base text-[#cbbda4]">
                Setiap barang bukti di bawah ini muncul sebagai objek dan adegan animasi ketika barcode di halaman buku dipindai.
            </p>
        </div>

        <div class="grid lg:grid-cols-12 gap-6">
            <!-- Bukti 1: Denah Sekolah CCTV Blind Spot -->
            <div class="lg:col-span-7 bg-[#121015] rounded-2xl border border-[#a88b52]/40 overflow-hidden shadow-xl flex flex-col">
                <div class="px-6 py-4 border-b border-[#a88b52]/25 flex items-center justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#d94656]">Bukti #01 • Analisis Lokasi</span>
                        <h3 class="font-display text-lg font-extrabold text-[#f7ebd1]">Denah Sekolah &amp; Titik Buta CCTV</h3>
                    </div>
                    <button
                        type="button"
                        data-zoom-img="{{ asset('assets/denah.jpeg') }}"
                        data-zoom-caption="Denah Sekolah — Rute Titik Buta CCTV menuju Gudang Olahraga"
                        class="px-3 py-1.5 rounded-lg bg-[#7a1624] hover:bg-[#931c2c] text-[#f8ecd0] text-xs font-bold border border-[#c9a96e]/50 cursor-pointer"
                    >
                        Perbesar Denah
                    </button>
                </div>
                <div class="p-4 bg-[#efe3c8]">
                    <img
                        src="{{ asset('assets/denah.jpeg') }}"
                        alt="Denah Sekolah Analisis Jalur Titik Buta CCTV"
                        data-zoom-img="{{ asset('assets/denah.jpeg') }}"
                        data-zoom-caption="Denah Sekolah — Rute Titik Buta CCTV menuju Gudang Olahraga"
                        class="w-full rounded-xl border border-[#a88b52] cursor-zoom-in"
                    >
                </div>
                <div class="p-5 text-sm text-[#cbbda4] leading-relaxed">
                    Pelaku memanfaatkan celah <strong class="text-[#f5e7c9]">Blind Spot</strong> koridor belakang antara <strong class="text-[#f5e7c9]">CCTV-01</strong>, <strong class="text-[#f5e7c9]">CCTV-02</strong>, dan <strong class="text-[#f5e7c9]">CCTV-03</strong> untuk menyelinap menuju Gudang Olahraga tanpa terekam kamera.
                </div>
            </div>

            <!-- Bukti 2 & 3: Gembok Interaktif + Chat Alibi -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Interactive Gembok Card -->
                <div class="bg-[#efe3c8] text-[#241714] rounded-2xl border-2 border-[#a88b52] p-6 shadow-xl">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#7a1624]">Bukti #02 • Simulasi Aset AR</span>
                            <h3 class="font-display text-lg font-extrabold text-[#1e1210]">Gembok Gudang Olahraga</h3>
                            <p id="padlock-status" class="text-xs font-semibold text-[#7a1624] mt-1">TERKUNCI — Klik untuk Membuka Bukti</p>
                        </div>
                        <button
                            id="padlock-toggle-btn"
                            type="button"
                            data-locked="true"
                            data-locked-src="{{ asset('assets/gembok.png') }}"
                            data-unlocked-src="{{ asset('assets/gembokbuka.png') }}"
                            class="px-3.5 py-2 rounded-lg bg-[#7a1624] hover:bg-[#931c2c] text-[#f8ecd0] text-xs font-bold border border-[#a88b52] shrink-0 cursor-pointer"
                        >
                            Buka Gembok Bukti
                        </button>
                    </div>

                    <div class="mt-4 h-44 rounded-xl bg-[#dfd0ae] border border-[#a88b52]/60 flex items-center justify-center p-4">
                        <img id="padlock-img" src="{{ asset('assets/gembok.png') }}" alt="Gembok Gudang Olahraga" class="max-h-36 object-contain transition duration-300">
                    </div>
                    <audio id="padlock-sfx" preload="none">
                        <source src="{{ asset('assets/floraphonic-happy-pop-2-185287.mp3') }}" type="audio/mpeg">
                    </audio>
                </div>

                <!-- Bukti Chat Alibi Fudo & Galing -->
                <div class="bg-[#121015] rounded-2xl border border-[#a88b52]/40 p-5 shadow-xl space-y-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#d94656]">Bukti #03 • Log Pesan Ponsel</span>
                        <h3 class="font-display text-lg font-extrabold text-[#f7ebd1]">Percakapan Galing &amp; Fudo</h3>
                    </div>

                    <div class="rounded-xl bg-[#0b0a0d] border border-[#a88b52]/25 p-3.5 space-y-2.5">
                        <div class="flex justify-end">
                            <img src="{{ asset('assets/chat_galing.png') }}" alt="Chat Galing 1" class="max-h-16 rounded-lg object-contain">
                        </div>
                        <div class="flex justify-start">
                            <img src="{{ asset('assets/chat_fudo.png') }}" alt="Chat Fudo 1" class="max-h-20 rounded-lg object-contain">
                        </div>
                        <div class="flex justify-end">
                            <img src="{{ asset('assets/chat_galing1.png') }}" alt="Chat Galing 2" class="max-h-20 rounded-lg object-contain">
                        </div>
                        <div class="flex justify-start">
                            <img src="{{ asset('assets/chat_fudo1.png') }}" alt="Chat Fudo 2" class="max-h-20 rounded-lg object-contain">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. TENTANG NOVEL & PROLOG KASUS -->
<section id="tentang" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-6 bg-[#efe3c8] text-[#241714] rounded-2xl p-7 border-2 border-[#a88b52] shadow-xl space-y-4">
            <span class="inline-block px-3 py-1 rounded-full bg-[#7a1624] text-[#f8ecd0] text-xs font-bold">
                Tentang Novel AR
            </span>
            <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#1e1210]">
                Sinopsis: {{ $novel->title ?? 'Antara Sahabat dan Bukti' }}
            </h2>
            <p class="text-sm text-[#38251e] leading-relaxed">
                {{ $novel->synopsis ?? '' }}
            </p>
        </div>

        <div id="cara-membaca" class="lg:col-span-6 bg-[#1b1720] rounded-2xl p-7 border border-[#a88b52]/40 shadow-xl space-y-4">
            <span class="inline-block px-3 py-1 rounded-full bg-[#4a0e17] text-[#e8cf94] border border-[#c9a96e]/40 text-xs font-bold">
                Prolog Pembuka
            </span>
            <div class="rounded-xl bg-[#e8d7b4] text-[#241714] border border-[#a88b52] p-5 text-sm leading-relaxed whitespace-pre-line italic">
                {{ $novel->prologue ?? '' }}
            </div>
            <div class="flex items-center justify-between pt-1">
                <a href="{{ route('guidebook') }}" class="text-sm font-bold text-[#e8cf94] hover:underline">
                    Buka Guidebook Lengkap &rarr;
                </a>
                <span class="text-xs text-[#a89b84]">3 langkah baca &amp; scan barcode</span>
            </div>
        </div>
    </div>
</section>

<!-- 5. DAFTAR ADEGAN & BARCODE AR (DINAMIS DARI DATABASE + REST API) -->
<section id="adegan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <span class="inline-block px-3.5 py-1 rounded-full bg-[#4a0e17] text-[#e8cf94] text-xs font-bold border border-[#c9a96e]/40 mb-3">
                Daftar Adegan &amp; Marker AR
            </span>
            <h2 class="font-display text-3xl font-extrabold text-[#f7ebd1] tracking-tight">
                Adegan Cerita &amp; Uji Scan Barcode API
            </h2>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        @forelse ($scenes as $scene)
            <div class="bg-[#1b1720] rounded-2xl border border-[#a88b52]/40 shadow-xl overflow-hidden flex flex-col justify-between">
                @if ($scene->evidence_image)
                    <div class="h-44 bg-[#121015] border-b border-[#a88b52]/30 overflow-hidden relative">
                        <img src="{{ asset($scene->evidence_image) }}" alt="{{ $scene->title }}" class="w-full h-full object-cover opacity-90">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#1b1720] via-transparent to-transparent"></div>
                        <span class="absolute top-3 left-4 px-3 py-1 rounded-full bg-[#4a0e17]/95 border border-[#c9a96e]/50 text-[#f3e3bf] text-xs font-bold">
                            Bab {{ $scene->chapter_number }} • {{ $scene->scene_code }}
                        </span>
                    </div>
                @endif

                <div class="p-6 space-y-4 flex-1 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between text-xs text-[#b9ab92]">
                            <span>{{ $scene->location ?? 'Lokasi Kasus' }}</span>
                            <span>Durasi AR: {{ $scene->animation_duration_seconds }} dtk</span>
                        </div>
                        <h3 class="text-xl font-display font-extrabold text-[#f7ebd1]">{{ $scene->title }}</h3>
                        <p class="text-sm text-[#cbbda4] leading-relaxed">{{ $scene->story_summary }}</p>
                        <blockquote class="rounded-xl bg-[#efe3c8] border-l-4 border-[#7a1624] px-4 py-3 text-sm italic text-[#241714] font-medium">
                            {{ $scene->dialogue_excerpt }}
                        </blockquote>
                    </div>

                    <div class="pt-3 border-t border-[#a88b52]/25 space-y-2">
                        @foreach ($scene->barcodes as $barcode)
                            <div class="rounded-xl bg-[#121015] border border-[#a88b52]/30 p-3 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    @if ($barcode->marker_image)
                                        <button
                                            type="button"
                                            data-zoom-img="{{ asset($barcode->marker_image) }}"
                                            data-zoom-caption="Marker AR {{ $barcode->code }} — Arahkan kamera APK Unity ke gambar ini"
                                            title="Klik untuk memperbesar marker agar mudah di-scan"
                                            class="bg-[#efe3c8] p-1 rounded-md border border-[#a88b52] shrink-0 hover:border-[#f5e7c9] transition cursor-zoom-in"
                                        >
                                            <img src="{{ asset($barcode->marker_image) }}" alt="Marker {{ $barcode->code }}" class="w-12 h-12 object-cover rounded">
                                        </button>
                                    @else
                                        <div class="bg-[#efe3c8] px-2.5 py-1.5 rounded-md border border-[#a88b52] shrink-0" aria-hidden="true">
                                            <div class="flex items-end gap-[2px] h-6">
                                                <span class="w-[2px] h-6 bg-[#1b1110]"></span>
                                                <span class="w-[1px] h-5 bg-[#1b1110]"></span>
                                                <span class="w-[3px] h-6 bg-[#1b1110]"></span>
                                                <span class="w-[1px] h-6 bg-[#1b1110]"></span>
                                                <span class="w-[2px] h-4 bg-[#1b1110]"></span>
                                                <span class="w-[3px] h-6 bg-[#1b1110]"></span>
                                            </div>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="text-xs font-mono font-bold text-[#f5e7c9]">{{ $barcode->code }}</div>
                                        <div class="text-xs text-[#b9ab92]">{{ $barcode->label }}</div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    @if ($barcode->marker_image)
                                        <button
                                            type="button"
                                            data-zoom-img="{{ asset($barcode->marker_image) }}"
                                            data-zoom-caption="Marker AR {{ $barcode->code }} — Arahkan kamera APK Unity ke gambar ini"
                                            class="px-2.5 py-1.5 rounded-lg bg-[#231d26] hover:bg-[#312836] text-[#e8cf94] border border-[#a88b52]/50 text-xs font-semibold transition cursor-pointer"
                                        >
                                            Perbesar Marker
                                        </button>
                                    @endif
                                    <button
                                        type="button"
                                        data-scan-code="{{ $barcode->code }}"
                                        class="px-3 py-1.5 rounded-lg bg-[#7a1624] hover:bg-[#961c2d] text-[#f8ecd0] border border-[#c9a96e]/50 text-xs font-semibold transition cursor-pointer"
                                    >
                                        Uji Scan API
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 bg-[#1b1720] rounded-2xl p-8 text-center text-[#b9ab92] border border-[#a88b52]/30">
                Belum ada data adegan. Tambahkan adegan melalui Dashboard Admin.
            </div>
        @endforelse
    </div>
</section>

<!-- 6. APLIKASI MOBILE AR SHOWCASE -->
<section id="aplikasi-ar" class="bg-[#18141c] border-y border-[#a88b52]/25 py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-5 flex justify-center">
            <div class="w-full max-w-[320px] rounded-[2.6rem] bg-[#0b090d] p-3 shadow-2xl border-2 border-[#a88b52]/60">
                <div class="rounded-[2.1rem] bg-[#161219] overflow-hidden border border-[#a88b52]/30">
                    <div class="bg-gradient-to-br from-[#6e111f] via-[#4a0e17] to-[#1a1318] text-[#f7ebd1] p-5 space-y-3 border-b border-[#a88b52]/40">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-black/30 border border-[#c9a96e]/40 text-[10px] font-semibold text-[#e8cf94]">
                            {{ $novel->ar_app_name ?? 'ASB AR Reader' }}
                        </span>
                        <h3 class="font-display text-lg font-extrabold leading-snug">Pindai Buku, Ungkap Pelaku</h3>
                        <a href="#adegan" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-[#efe3c8] text-[#4a0e17] text-xs font-extrabold">
                            Mulai Scan AR &rarr;
                        </a>
                    </div>

                    <div class="p-4 space-y-3">
                        <div class="grid grid-cols-3 gap-2 text-center">
                            <div class="rounded-xl bg-[#211b26] p-2.5 border border-[#a88b52]/30">
                                <div class="w-8 h-8 mx-auto rounded-lg bg-[#7a1624] text-[#f3e3bf] flex items-center justify-center font-bold text-xs mb-1">AR</div>
                                <div class="text-[11px] font-bold text-[#f5e7c9]">Pindai</div>
                                <div class="text-[10px] text-[#a89b84]">Kamera AR</div>
                            </div>
                            <div class="rounded-xl bg-[#211b26] p-2.5 border border-[#a88b52]/30">
                                <div class="w-8 h-8 mx-auto rounded-lg bg-[#4a0e17] text-[#e8cf94] flex items-center justify-center font-bold text-xs mb-1">CCTV</div>
                                <div class="text-[11px] font-bold text-[#f5e7c9]">Denah</div>
                                <div class="text-[10px] text-[#a89b84]">Titik buta</div>
                            </div>
                            <div class="rounded-xl bg-[#211b26] p-2.5 border border-[#a88b52]/30">
                                <div class="w-8 h-8 mx-auto rounded-lg bg-[#6b5632] text-[#f7ebd1] flex items-center justify-center font-bold text-xs mb-1">3D</div>
                                <div class="text-[11px] font-bold text-[#f5e7c9]">Bukti</div>
                                <div class="text-[10px] text-[#a89b84]">{{ $barcodesCount }} marker</div>
                            </div>
                        </div>

                        <div class="rounded-xl bg-[#efe3c8] text-[#241714] p-3.5 border border-[#a88b52] flex items-center justify-between gap-2">
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-wider text-[#7a1624]">TKP Terakhir</div>
                                <div class="text-xs font-extrabold mt-0.5">BAB-01-SC-01 • Gudang Olahraga</div>
                            </div>
                            <span class="w-8 h-8 rounded-full bg-[#7a1624] text-[#f8ecd0] flex items-center justify-center text-xs font-bold">&rarr;</span>
                        </div>

                        <div class="pt-2 border-t border-[#a88b52]/20 flex justify-around text-[10px] font-semibold text-[#a89b84]">
                            <span class="text-[#e8cf94]">Beranda</span>
                            <span>TKP</span>
                            <span>Bukti</span>
                            <span>Tokoh</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 space-y-6">
            <div>
                <span class="inline-block px-3.5 py-1 rounded-full bg-[#4a0e17] text-[#e8cf94] border border-[#c9a96e]/40 text-xs font-bold mb-3">
                    Aplikasi Pendamping Multimedia Mobile
                </span>
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-[#f7ebd1] tracking-tight">
                    Seluruh bukti kasus muncul di atas halaman buku
                </h2>
                <p class="text-[#cbbda4] text-sm sm:text-base mt-3 leading-relaxed">
                    Aplikasi {{ $novel->ar_app_name ?? 'ASB AR Reader' }} menghubungkan buku novel fisik dengan rekonstruksi 3D Gudang Olahraga, denah titik buta CCTV, gembok gudang, dan petunjuk Pak Bambang.
                </p>
            </div>

            <div class="space-y-3">
                @php
                    $appFeatures = [
                        'Scan barcode di setiap adegan buku dengan kamera HP Android',
                        'Animasi rekonstruksi TKP Gudang Olahraga, gembok, dan korek tengkorak',
                        'Tampilan interaktif Denah CCTV Blind Spot dan bukti chat alibi',
                        'Sinkronisasi data adegan dan marker langsung dari REST API Laravel',
                        'Deteksi marker cepat pada jarak baca 20–30 cm dari kertas novel',
                    ];
                @endphp
                @foreach ($appFeatures as $featText)
                    <div class="flex items-center gap-3.5 rounded-xl bg-[#121015] px-4 py-3.5 border border-[#a88b52]/30">
                        <span class="w-8 h-8 rounded-lg bg-[#7a1624] border border-[#c9a96e]/50 text-[#f8ecd0] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <span class="text-sm font-semibold text-[#efe3c8]">{{ $featText }}</span>
                    </div>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-4 pt-2">
                <a href="{{ $novel->ar_app_url ?? '#adegan' }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#7a1624] hover:bg-[#961c2d] text-[#f8ecd0] border border-[#c9a96e]/60 font-bold text-sm transition">
                    <span>Unduh Aplikasi AR Android</span>
                </a>
                <span class="text-xs font-medium text-[#b9ab92]">
                    Versi saat ini: {{ $novel->ar_app_version ?? 'v1.0.0' }}
                </span>
            </div>
        </div>
    </div>
</section>

<!-- 7. ULASAN PEMBACA -->
<section id="ulasan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
        <div class="space-y-3">
            <span class="inline-block px-4 py-1.5 rounded-full bg-[#4a0e17] text-[#e8cf94] text-xs font-bold border border-[#c9a96e]/50">
                Ulasan Pembaca
            </span>
            <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-[#f7ebd1] tracking-tight">
                Kata Mereka Tentang Misteri Ini
            </h2>
        </div>

        <div class="inline-flex items-center gap-4 rounded-2xl bg-[#1b1720] border border-[#a88b52]/40 px-5 py-3.5 shadow-lg">
            <div class="text-3xl font-display font-extrabold text-[#f5e7c9]">{{ number_format($averageRating, 1) }}</div>
            <div>
                <div class="text-amber-400 text-sm tracking-wider">
                    {{ str_repeat('★', (int) round($averageRating)) }}<span class="text-[#4f4338]">{{ str_repeat('★', max(0, 5 - (int) round($averageRating))) }}</span>
                </div>
                <div class="text-xs text-[#b9ab92]">dari {{ $reviews->count() }} ulasan pembaca</div>
            </div>
        </div>
    </div>

    @if (session('review_status'))
        <div class="mb-6 rounded-xl bg-emerald-950/70 border border-emerald-500/40 px-4 py-3 text-sm font-medium text-emerald-200">
            {{ session('review_status') }}
        </div>
    @endif

    <!-- Grid Kartu Ulasan -->
    <div class="grid md:grid-cols-3 gap-6 mb-10">
        @forelse ($reviews as $review)
            <article class="bg-[#efe3c8] text-[#241714] rounded-2xl border-2 border-[#a88b52] p-6 shadow-xl flex flex-col justify-between gap-4 hover:-translate-y-1 transition duration-300">
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="text-amber-600 text-base tracking-wider" aria-label="Rating {{ $review->rating }} dari 5">
                            {{ str_repeat('★', $review->rating) }}<span class="text-[#c5b38c]">{{ str_repeat('★', 5 - $review->rating) }}</span>
                        </div>
                        <span class="text-[11px] font-bold text-[#7a1624]">{{ $review->created_at?->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-[#322019] leading-relaxed italic">
                        "{{ $review->comment }}"
                    </p>
                </div>

                <div class="pt-3 border-t border-[#a88b52]/40 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-[#7a1624] border border-[#c9a96e] text-[#f8ecd0] font-display font-bold text-sm flex items-center justify-center shrink-0">
                        {{ strtoupper(substr($review->reviewer_name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="text-sm font-extrabold text-[#1e1210]">{{ $review->reviewer_name }}</div>
                        <div class="text-xs font-semibold text-[#7a1624]">{{ $review->reviewer_role ?? 'Pembaca Novel AR' }}</div>
                    </div>
                </div>
            </article>
        @empty
            <div class="md:col-span-3 bg-[#1b1720] rounded-2xl p-8 text-center text-[#b9ab92] border border-[#a88b52]/30">
                Belum ada ulasan. Jadilah pembaca pertama yang menulis ulasan!
            </div>
        @endforelse
    </div>

    <!-- Form Tambah Ulasan Pembaca -->
    <div class="bg-[#1b1720] rounded-2xl border border-[#a88b52]/40 p-6 sm:p-8 shadow-xl max-w-3xl mx-auto">
        <div class="mb-5">
            <h3 class="font-display text-xl font-extrabold text-[#f7ebd1]">Tulis Ulasan Anda</h3>
            <p class="text-xs sm:text-sm text-[#b9ab92] mt-1">Bagikan kesan setelah membaca alur misteri atau mencoba fitur AR kami.</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-rose-950/70 border border-rose-500/40 p-3.5 text-xs text-rose-200">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('reviews.store') }}" class="space-y-4">
            @csrf
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="reviewer_name" class="block text-xs font-bold text-[#e5d5b3] mb-1.5">Nama Anda</label>
                    <input
                        id="reviewer_name"
                        name="reviewer_name"
                        type="text"
                        value="{{ old('reviewer_name') }}"
                        required
                        placeholder="Contoh: Dinda Maharani"
                        class="w-full rounded-xl bg-[#110f14] border border-[#a88b52]/40 px-4 py-2.5 text-sm text-[#f7ebd1] placeholder-[#786c57] focus:border-[#c9a96e] outline-none"
                    >
                </div>
                <div>
                    <label for="reviewer_role" class="block text-xs font-bold text-[#e5d5b3] mb-1.5">Peran / Keterangan (Opsional)</label>
                    <input
                        id="reviewer_role"
                        name="reviewer_role"
                        type="text"
                        value="{{ old('reviewer_role') }}"
                        placeholder="Contoh: Pembaca Beta"
                        class="w-full rounded-xl bg-[#110f14] border border-[#a88b52]/40 px-4 py-2.5 text-sm text-[#f7ebd1] placeholder-[#786c57] focus:border-[#c9a96e] outline-none"
                    >
                </div>
            </div>

            <div>
                <span class="block text-xs font-bold text-[#e5d5b3] mb-1.5">Pilih Rating</span>
                <input type="hidden" id="review-rating-input" name="rating" value="{{ old('rating', 5) }}">
                <div class="flex items-center gap-1.5" role="group" aria-label="Pilih rating bintang">
                    @for ($star = 1; $star <= 5; $star++)
                        <button
                            type="button"
                            data-rating-value="{{ $star }}"
                            class="text-2xl text-amber-400 hover:scale-110 transition cursor-pointer"
                            aria-label="{{ $star }} bintang"
                        >★</button>
                    @endfor
                </div>
            </div>

            <div>
                <label for="review_comment" class="block text-xs font-bold text-[#e5d5b3] mb-1.5">Komentar Ulasan</label>
                <textarea
                    id="review_comment"
                    name="comment"
                    rows="3"
                    required
                    placeholder="Tulis pendapat Anda tentang cerita, tokoh, atau animasi AR..."
                    class="w-full rounded-xl bg-[#110f14] border border-[#a88b52]/40 px-4 py-2.5 text-sm text-[#f7ebd1] placeholder-[#786c57] focus:border-[#c9a96e] outline-none"
                >{{ old('comment') }}</textarea>
            </div>

            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#7a1624] hover:bg-[#961c2d] text-[#f8ecd0] border border-[#c9a96e]/65 font-bold text-sm shadow-lg transition cursor-pointer">
                Kirim Ulasan
            </button>
        </form>
    </div>
</section>

<!-- 8. FAQ ACCORDION -->
<section id="faq" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 lg:pb-20">
    <div class="text-center mb-10">
        <span class="inline-block px-3.5 py-1 rounded-full bg-[#4a0e17] text-[#e8cf94] text-xs font-bold border border-[#c9a96e]/40 mb-3">
            Pertanyaan Umum
        </span>
        <h2 class="font-display text-3xl font-extrabold text-[#f7ebd1] tracking-tight">FAQ Seputar Novel &amp; Aplikasi AR</h2>
    </div>

    <div class="space-y-3.5">
        @foreach ($faqs as $faq)
            <div class="bg-[#1b1720] rounded-xl border border-[#a88b52]/35 shadow-lg overflow-hidden">
                <button
                    type="button"
                    data-faq-toggle="faq-answer-{{ $faq->id }}"
                    class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-bold text-[#f5e7c9] text-sm sm:text-base hover:bg-[#241e2a] transition cursor-pointer"
                >
                    <span>{{ $faq->question }}</span>
                    <span data-faq-icon class="w-7 h-7 rounded-full bg-[#4a0e17] border border-[#c9a96e]/40 text-[#e8cf94] flex items-center justify-center font-bold shrink-0">+</span>
                </button>
                <div id="faq-answer-{{ $faq->id }}" class="hidden px-6 pb-5 pt-2 text-sm text-[#cbbda4] leading-relaxed border-t border-[#a88b52]/20">
                    {{ $faq->answer }}
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- MODAL KARTU PROFIL KARAKTER LENGKAP (Card_Besar_*.jpeg) -->
<div id="character-card-modal" class="hidden fixed inset-0 z-50 bg-black/85 backdrop-blur-xs items-center justify-center p-4">
    <div class="relative max-w-md w-full flex flex-col items-center gap-3">
        <img id="character-modal-img" src="" alt="Kartu Profil Karakter" class="max-h-[82vh] w-auto rounded-2xl border-2 border-[#a88b52] shadow-2xl">
        <button id="character-modal-close" type="button" class="px-6 py-2 rounded-xl bg-[#7a1624] hover:bg-[#961c2d] text-[#f8ecd0] border border-[#c9a96e] font-bold text-sm cursor-pointer">
            Tutup Kartu
        </button>
    </div>
</div>

<!-- MODAL ZOOM GAMBAR BUKTI (DENAH CCTV) -->
<div id="image-zoom-modal" class="hidden fixed inset-0 z-50 bg-black/85 backdrop-blur-xs items-center justify-center p-4">
    <div class="bg-[#1b1720] rounded-2xl max-w-4xl w-full p-4 border-2 border-[#a88b52] space-y-3">
        <div class="flex items-center justify-between">
            <p id="image-zoom-caption" class="text-sm font-bold text-[#f5e7c9]"></p>
            <button id="image-zoom-close" type="button" class="w-8 h-8 rounded-full bg-[#7a1624] text-[#f8ecd0] font-bold cursor-pointer">&times;</button>
        </div>
        <img id="image-zoom-target" src="" alt="Bukti Diperbesar" class="w-full max-h-[78vh] object-contain rounded-xl bg-[#efe3c8]">
    </div>
</div>

<!-- MODAL HASIL UJI SCAN BARCODE REST API -->
<div id="scan-result-modal" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-xs items-center justify-center p-4">
    <div class="bg-[#1b1720] rounded-2xl max-w-md w-full p-6 shadow-2xl border-2 border-[#a88b52] space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="font-display font-extrabold text-[#f7ebd1]">Hasil Simulasi Scan Barcode</h3>
            <button id="scan-result-close" type="button" class="w-8 h-8 rounded-full bg-[#4a0e17] hover:bg-[#6e111f] text-[#f3e3bf] font-bold cursor-pointer">&times;</button>
        </div>
        <div id="scan-result-body"></div>
    </div>
</div>
@endsection
