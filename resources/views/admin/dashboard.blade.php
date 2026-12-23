@extends('layouts.admin')

@section('title', 'Dashboard Admin — Antara Sahabat dan Bukti')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Dashboard Manajemen Novel AR</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola isi landing page, adegan cerita, barcode AR, karakter, dan endpoint REST API.</p>
        </div>
        <a href="{{ route('admin.scenes.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-[#6344f5] hover:bg-[#5235e0] text-white text-sm font-semibold shadow-sm transition">
            + Tambah Adegan
        </a>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <a href="{{ route('admin.scenes.index') }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-indigo-300 transition">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Adegan</div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $stats['scenes'] }}</div>
            <div class="text-xs font-semibold text-[#6344f5] mt-2">Kelola Adegan &rarr;</div>
        </a>
        <a href="{{ route('admin.barcodes.index') }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-indigo-300 transition">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Barcode AR</div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $stats['barcodes'] }}</div>
            <div class="text-xs font-semibold text-[#6344f5] mt-2">Kelola Barcode &rarr;</div>
        </a>
        <a href="{{ route('admin.characters.index') }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-indigo-300 transition">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Karakter</div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $stats['characters'] }}</div>
            <div class="text-xs font-semibold text-[#6344f5] mt-2">Kelola Karakter &rarr;</div>
        </a>
        <a href="{{ route('admin.faqs.index') }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-indigo-300 transition">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">FAQ</div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $stats['faqs'] }}</div>
            <div class="text-xs font-semibold text-[#6344f5] mt-2">Kelola FAQ &rarr;</div>
        </a>
        <a href="{{ route('admin.reviews.index') }}" class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-indigo-300 transition">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Ulasan</div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $stats['reviews'] }}</div>
            <div class="text-xs font-semibold text-[#6344f5] mt-2">Kelola Ulasan &rarr;</div>
        </a>
    </div>

    <!-- Main Novel Info Form + API Info -->
    <div class="grid lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="text-lg font-extrabold text-slate-900 mb-4">Profil Utama Novel &amp; Guidebook</h2>
            @if ($novel)
                <form method="POST" action="{{ route('admin.novel.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Judul Novel</label>
                            <input type="text" name="title" value="{{ old('title', $novel->title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Genre</label>
                            <input type="text" name="genre" value="{{ old('genre', $novel->genre) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Subjudul Hero</label>
                        <input type="text" name="subtitle" value="{{ old('subtitle', $novel->subtitle) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Sinopsis</label>
                        <textarea name="synopsis" rows="3" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('synopsis', $novel->synopsis) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Prolog</label>
                        <textarea name="prologue" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('prologue', $novel->prologue) }}</textarea>
                    </div>

                    <div class="grid sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nama Aplikasi AR</label>
                            <input type="text" name="ar_app_name" value="{{ old('ar_app_name', $novel->ar_app_name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Versi Aplikasi</label>
                            <input type="text" name="ar_app_version" value="{{ old('ar_app_version', $novel->ar_app_version) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Total Bab</label>
                            <input type="number" name="total_chapters" min="1" value="{{ old('total_chapters', $novel->total_chapters) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Tautan Unduh Aplikasi AR</label>
                        <input type="text" name="ar_app_url" value="{{ old('ar_app_url', $novel->ar_app_url) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>

                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#6344f5] hover:bg-[#5235e0] text-white text-sm font-semibold transition cursor-pointer">
                        Simpan Perubahan Novel
                    </button>
                </form>
            @endif
        </div>

        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
                <h2 class="text-lg font-extrabold text-slate-900">Endpoint REST API (JSON)</h2>
                <p class="text-xs text-slate-500">Gunakan endpoint berikut untuk integrasi aplikasi mobile AR dan pengujian CRUD API:</p>
                <div class="space-y-2 text-xs font-mono">
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200"><span class="text-emerald-700 font-bold">GET</span> /api/novel</div>
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200"><span class="text-emerald-700 font-bold">GET/POST</span> /api/scenes</div>
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200"><span class="text-amber-700 font-bold">PUT/DELETE</span> /api/scenes/{id}</div>
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200"><span class="text-emerald-700 font-bold">GET/POST</span> /api/barcodes</div>
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200"><span class="text-emerald-700 font-bold">GET</span> /api/barcodes/scan/{code}</div>
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200"><span class="text-emerald-700 font-bold">GET/POST</span> /api/characters</div>
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200"><span class="text-emerald-700 font-bold">GET/POST</span> /api/faqs</div>
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200"><span class="text-emerald-700 font-bold">GET/POST</span> /api/reviews</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
                <h2 class="text-lg font-extrabold text-slate-900">Adegan Terbaru</h2>
                <div class="space-y-2">
                    @foreach ($recentScenes as $scene)
                        <div class="flex items-center justify-between text-sm py-2 border-b border-slate-100 last:border-0">
                            <div>
                                <div class="font-bold text-slate-900">{{ $scene->title }}</div>
                                <div class="text-xs text-slate-500">{{ $scene->scene_code }} • {{ $scene->barcodes_count }} barcode</div>
                            </div>
                            <a href="{{ route('admin.scenes.edit', $scene) }}" class="text-xs font-semibold text-[#6344f5] hover:underline">Ubah</a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
