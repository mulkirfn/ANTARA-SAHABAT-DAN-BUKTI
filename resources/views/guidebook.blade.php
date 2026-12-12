@extends('layouts.app')

@section('title', 'Guidebook — ' . ($novel->title ?? 'Antara Sahabat dan Bukti'))

@section('content')
<section class="bg-[radial-gradient(circle_at_top,_#5c111d_0%,_#181216_75%)] border-b border-[#a88b52]/35 py-14 px-4">
    <div class="max-w-5xl mx-auto">
        <span class="inline-block px-3.5 py-1 rounded-full bg-[#3d0c14] border border-[#c9a96e]/50 text-xs font-semibold text-[#e8cf94] mb-4">
            Dossier &amp; Guidebook Resmi Novel AR
        </span>
        <h1 class="text-3xl sm:text-4xl font-display font-extrabold tracking-wide text-[#f7ebd1]">
            {{ $novel->title ?? 'Antara Sahabat dan Bukti' }}
        </h1>
        <p class="mt-3 text-[#d7c6a5] max-w-2xl text-base">
            Panduan lengkap membaca sinopsis, prolog tragedi ruang arsip, profil tokoh, serta indeks barcode di setiap adegan.
        </p>
    </div>
</section>

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    <!-- Sinopsis & Prolog (Aged Parchment Cards) -->
    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-[#efe3c8] text-[#241714] rounded-2xl p-7 shadow-xl border-2 border-[#a88b52]">
            <span class="text-xs font-bold uppercase tracking-wider text-[#7a1624]">Sinopsis Kasus</span>
            <h2 class="text-xl font-display font-extrabold text-[#1e1210] mt-1 mb-3">Ringkasan Utama</h2>
            <p class="text-[#3a2720] text-sm leading-relaxed whitespace-pre-line">
                {{ $novel->synopsis ?? '-' }}
            </p>
        </div>

        <div class="bg-[#e8d7b4] text-[#241714] rounded-2xl p-7 shadow-xl border-2 border-[#a88b52]">
            <span class="text-xs font-bold uppercase tracking-wider text-[#7a1624]">Prolog Pembuka</span>
            <h2 class="text-xl font-display font-extrabold text-[#1e1210] mt-1 mb-3">Malam Pukul 23.40</h2>
            <div class="text-[#2f1e18] text-sm leading-relaxed whitespace-pre-line italic bg-[#dfd0ae] rounded-xl p-4 border border-[#9d7f46]/50">
                {{ $novel->prologue ?? '-' }}
            </div>
        </div>
    </div>

    <!-- Langkah Pakai AR -->
    <div class="bg-[#1b1720] rounded-2xl p-7 border border-[#a88b52]/35">
        <h2 class="text-xl font-display font-extrabold text-[#f5e7c9] mb-5">Langkah Memindai Barcode di Buku</h2>
        <div class="grid sm:grid-cols-3 gap-4 text-sm">
            <div class="rounded-xl bg-[#121015] p-4 border border-[#a88b52]/25">
                <span class="inline-flex w-7 h-7 rounded-lg bg-[#7a1624] border border-[#c9a96e]/50 text-[#f8ecd0] font-bold items-center justify-center mb-2">1</span>
                <p class="font-bold text-[#f5e7c9]">Buka Halaman Adegan</p>
                <p class="text-[#b9ab92] mt-1">Baca narasi dan dialog hingga menemukan penanda barcode di sudut halaman.</p>
            </div>
            <div class="rounded-xl bg-[#121015] p-4 border border-[#a88b52]/25">
                <span class="inline-flex w-7 h-7 rounded-lg bg-[#7a1624] border border-[#c9a96e]/50 text-[#f8ecd0] font-bold items-center justify-center mb-2">2</span>
                <p class="font-bold text-[#f5e7c9]">Arahkan Kamera {{ $novel->ar_app_name ?? 'ASB AR' }}</p>
                <p class="text-[#b9ab92] mt-1">Buka aplikasi mobile AR di ponsel lalu arahkan kamera dengan jarak 20–30 cm.</p>
            </div>
            <div class="rounded-xl bg-[#121015] p-4 border border-[#a88b52]/25">
                <span class="inline-flex w-7 h-7 rounded-lg bg-[#7a1624] border border-[#c9a96e]/50 text-[#f8ecd0] font-bold items-center justify-center mb-2">3</span>
                <p class="font-bold text-[#f5e7c9]">Saksikan Rekonstruksi AR</p>
                <p class="text-[#b9ab92] mt-1">Animasi adegan, petunjuk bukti, dan dialog kunci muncul tepat di atas kertas buku.</p>
            </div>
        </div>
    </div>

    <!-- Daftar Indeks Adegan & Barcode -->
    <div class="bg-[#1b1720] rounded-2xl p-7 border border-[#a88b52]/35">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
            <h2 class="text-xl font-display font-extrabold text-[#f5e7c9]">Indeks Adegan &amp; Barcode</h2>
            <a href="{{ route('landing') }}#adegan" class="text-sm font-semibold text-[#e8cf94] hover:underline">Kembali ke Pratinjau Interaktif &rarr;</a>
        </div>
        <div class="space-y-4">
            @foreach ($scenes as $scene)
                <div class="rounded-xl bg-[#121015] border border-[#a88b52]/25 p-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold text-[#d45764]">Bab {{ $scene->chapter_number }} • {{ $scene->scene_code }}</span>
                        <h3 class="font-bold text-[#f5e7c9] text-base">{{ $scene->title }}</h3>
                        <p class="text-xs text-[#a89b84] mt-0.5">{{ $scene->location }} • Animasi: {{ $scene->animation_title }} ({{ $scene->animation_duration_seconds }} dtk)</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($scene->barcodes as $barcode)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#4a0e17] border border-[#c9a96e]/40 text-[#f3e3bf] text-xs font-mono font-semibold">
                                {{ $barcode->code }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
