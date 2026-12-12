@extends('layouts.admin')

@section('title', ($isEdit ? 'Ubah Barcode AR' : 'Tambah Barcode AR') . ' — Admin')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-extrabold text-slate-900">{{ $isEdit ? 'Ubah Barcode AR' : 'Tambah Barcode AR Baru' }}</h1>
        <a href="{{ route('admin.barcodes.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.barcodes.update', $barcode) : route('admin.barcodes.store') }}" class="space-y-4">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Hubungkan ke Adegan</label>
            <select name="scene_id" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white">
                @foreach ($scenes as $scene)
                    <option value="{{ $scene->id }}" @selected(old('scene_id', $barcode->scene_id) == $scene->id)>
                        Bab {{ $scene->chapter_number }} ({{ $scene->scene_code }}) — {{ $scene->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Kode Barcode Unik</label>
                <input type="text" name="code" value="{{ old('code', $barcode->code) }}" placeholder="ASB-SC05-A" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Label Marker</label>
                <input type="text" name="label" value="{{ old('label', $barcode->label) }}" placeholder="Marker Dialog Penutup" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Nama File Aset 3D / AR</label>
                <input type="text" name="ar_asset_name" value="{{ old('ar_asset_name', $barcode->ar_asset_name) }}" placeholder="anim_bab5_dialog.glb" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Tipe Animasi AR</label>
                <input type="text" name="animation_type" value="{{ old('animation_type', $barcode->animation_type ?? 'Animasi Dialog 3D') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Deskripsi Animasi</label>
            <textarea name="description" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $barcode->description) }}</textarea>
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $barcode->is_active)) class="rounded border-slate-300 text-[#6344f5]">
            <span>Barcode aktif dan tampil di website serta API scan</span>
        </label>

        <div class="pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#6344f5] hover:bg-[#5235e0] text-white text-sm font-semibold cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Barcode' }}
            </button>
        </div>
    </form>
</div>
@endsection
