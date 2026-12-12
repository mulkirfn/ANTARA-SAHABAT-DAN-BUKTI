@extends('layouts.admin')

@section('title', ($isEdit ? 'Ubah Adegan' : 'Tambah Adegan') . ' — Admin')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-extrabold text-slate-900">{{ $isEdit ? 'Ubah Adegan' : 'Tambah Adegan Baru' }}</h1>
        <a href="{{ route('admin.scenes.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.scenes.update', $scene) : route('admin.scenes.store') }}" class="space-y-4">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Nomor Bab</label>
                <input type="number" name="chapter_number" min="1" value="{{ old('chapter_number', $scene->chapter_number) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Kode Adegan</label>
                <input type="text" name="scene_code" value="{{ old('scene_code', $scene->scene_code) }}" placeholder="BAB-05-SC-01" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Urutan Tampil</label>
                <input type="number" name="sort_order" min="1" value="{{ old('sort_order', $scene->sort_order) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Judul Adegan</label>
                <input type="text" name="title" value="{{ old('title', $scene->title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Lokasi Kejadian</label>
                <input type="text" name="location" value="{{ old('location', $scene->location) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Cuplikan Dialog</label>
            <textarea name="dialogue_excerpt" rows="2" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('dialogue_excerpt', $scene->dialogue_excerpt) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Ringkasan Cerita Adegan</label>
            <textarea name="story_summary" rows="3" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('story_summary', $scene->story_summary) }}</textarea>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Judul Animasi AR</label>
                <input type="text" name="animation_title" value="{{ old('animation_title', $scene->animation_title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Durasi Animasi (detik)</label>
                <input type="number" name="animation_duration_seconds" min="1" value="{{ old('animation_duration_seconds', $scene->animation_duration_seconds) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#6344f5] hover:bg-[#5235e0] text-white text-sm font-semibold cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Adegan' }}
            </button>
        </div>
    </form>
</div>
@endsection
