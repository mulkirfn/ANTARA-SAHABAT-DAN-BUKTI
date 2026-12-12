@extends('layouts.admin')

@section('title', ($isEdit ? 'Ubah Karakter' : 'Tambah Karakter') . ' — Admin')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-extrabold text-slate-900">{{ $isEdit ? 'Ubah Karakter' : 'Tambah Karakter Baru' }}</h1>
        <a href="{{ route('admin.characters.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.characters.update', $character) : route('admin.characters.store') }}" class="space-y-4">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Nama Tokoh</label>
                <input type="text" name="name" value="{{ old('name', $character->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Peran dalam Cerita</label>
                <input type="text" name="role" value="{{ old('role', $character->role) }}" placeholder="Protagonis / Saksi Kunci" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Karakteristik Singkat</label>
                <input type="text" name="trait_badge" value="{{ old('trait_badge', $character->trait_badge) }}" placeholder="Analitis & Setia" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Warna Aksen</label>
                <select name="accent_color" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white">
                    @foreach (['indigo', 'amber', 'emerald', 'rose', 'violet', 'sky'] as $color)
                        <option value="{{ $color }}" @selected(old('accent_color', $character->accent_color) === $color)>{{ ucfirst($color) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Urutan</label>
                <input type="number" name="sort_order" min="1" value="{{ old('sort_order', $character->sort_order) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Deskripsi Karakter</label>
            <textarea name="description" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $character->description) }}</textarea>
        </div>

        <div class="pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#6344f5] hover:bg-[#5235e0] text-white text-sm font-semibold cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Karakter' }}
            </button>
        </div>
    </form>
</div>
@endsection
