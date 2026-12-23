@extends('layouts.admin')

@section('title', ($isEdit ? 'Ubah Karakter' : 'Tambah Karakter') . ' — Admin')

@section('content')
<div class="max-w-4xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">{{ $isEdit ? 'Ubah Karakter' : 'Tambah Karakter Baru' }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Isi profil karakter serta pilih atau unggah foto kartu karakter.</p>
        </div>
        <a href="{{ route('admin.characters.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.characters.update', $character) : route('admin.characters.store') }}" enctype="multipart/form-data" class="space-y-6">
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
                <input type="text" name="role" value="{{ old('role', $character->role) }}" placeholder="Tokoh Utama / Pemeran Pembantu" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Karakteristik Singkat</label>
                <input type="text" name="trait_badge" value="{{ old('trait_badge', $character->trait_badge) }}" placeholder="Observatif & Kritis" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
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

        <!-- SECTION SELECT & UPLOAD GAMBAR KARAKTER -->
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 space-y-5">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900">Pilih atau Ganti Foto Karakter</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pilih gambar yang sudah ada di folder <code class="font-mono text-indigo-600">public/assets</code> atau unggah foto baru (JPG/PNG/WebP, maks. 4 MB).</p>
            </div>

            <div class="grid md:grid-cols-2 gap-5">
                <!-- Kartu Kecil (Tampil di Grid Landing Page) -->
                <div class="bg-white rounded-xl border border-slate-200 p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <label for="card_small_path" class="text-xs font-bold text-slate-700">Gambar Kartu Kecil (Grid Utama)</label>
                        <span class="text-[11px] font-medium text-indigo-600">Portrait 3:4</span>
                    </div>

                    <div class="h-44 rounded-lg bg-slate-100 border border-dashed border-slate-300 flex items-center justify-center overflow-hidden">
                        <img
                            id="preview-card-small"
                            src="{{ old('card_small_path', $character->card_small_path) ? asset(old('card_small_path', $character->card_small_path)) : '' }}"
                            alt="Pratinjau Kartu Kecil"
                            class="h-full w-auto object-contain {{ old('card_small_path', $character->card_small_path) ? '' : 'hidden' }}"
                        >
                        <span id="empty-card-small" class="text-xs text-slate-400 {{ old('card_small_path', $character->card_small_path) ? 'hidden' : '' }}">Belum ada gambar dipilih</span>
                    </div>

                    <div>
                        <select id="card_small_path" name="card_small_path" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white" data-preview-target="preview-card-small" data-empty-target="empty-card-small">
                            <option value="">-- Pilih dari aset yang tersedia --</option>
                            @foreach ($availableImages as $imagePath)
                                <option value="{{ $imagePath }}" data-asset-url="{{ asset($imagePath) }}" @selected(old('card_small_path', $character->card_small_path) === $imagePath)>
                                    {{ basename($imagePath) }} ({{ dirname($imagePath) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Atau unggah gambar baru:</label>
                        <input type="file" name="card_small_file" accept="image/jpeg,image/png,image/webp" class="w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100" data-file-preview="preview-card-small" data-file-empty="empty-card-small">
                    </div>
                </div>

                <!-- Kartu Besar (Tampil di Modal Detail Profil) -->
                <div class="bg-white rounded-xl border border-slate-200 p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <label for="card_large_path" class="text-xs font-bold text-slate-700">Gambar Kartu Besar (Modal Profil)</label>
                        <span class="text-[11px] font-medium text-indigo-600">Detail Lengkap</span>
                    </div>

                    <div class="h-44 rounded-lg bg-slate-100 border border-dashed border-slate-300 flex items-center justify-center overflow-hidden">
                        <img
                            id="preview-card-large"
                            src="{{ old('card_large_path', $character->card_large_path) ? asset(old('card_large_path', $character->card_large_path)) : '' }}"
                            alt="Pratinjau Kartu Besar"
                            class="h-full w-auto object-contain {{ old('card_large_path', $character->card_large_path) ? '' : 'hidden' }}"
                        >
                        <span id="empty-card-large" class="text-xs text-slate-400 {{ old('card_large_path', $character->card_large_path) ? 'hidden' : '' }}">Belum ada gambar dipilih</span>
                    </div>

                    <div>
                        <select id="card_large_path" name="card_large_path" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white" data-preview-target="preview-card-large" data-empty-target="empty-card-large">
                            <option value="">-- Pilih dari aset yang tersedia --</option>
                            @foreach ($availableImages as $imagePath)
                                <option value="{{ $imagePath }}" data-asset-url="{{ asset($imagePath) }}" @selected(old('card_large_path', $character->card_large_path) === $imagePath)>
                                    {{ basename($imagePath) }} ({{ dirname($imagePath) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Atau unggah gambar baru:</label>
                        <input type="file" name="card_large_file" accept="image/jpeg,image/png,image/webp" class="w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100" data-file-preview="preview-card-large" data-file-empty="empty-card-large">
                    </div>
                </div>
            </div>

            <!-- Galeri Klik Cepat dari Aset -->
            @if (count($availableImages))
                <div class="pt-2 border-t border-slate-200 space-y-2">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Galeri Aset Cepat (Klik untuk Mengisi Kartu Kecil)</p>
                    <div class="grid grid-cols-4 sm:grid-cols-6 gap-2 max-h-48 overflow-y-auto pr-1">
                        @foreach ($availableImages as $imagePath)
                            <button
                                type="button"
                                data-quick-select="{{ $imagePath }}"
                                data-quick-url="{{ asset($imagePath) }}"
                                title="{{ basename($imagePath) }}"
                                class="group rounded-lg border border-slate-200 bg-white p-1 hover:border-indigo-500 transition cursor-pointer text-left"
                            >
                                <div class="aspect-square rounded overflow-hidden bg-slate-100">
                                    <img src="{{ asset($imagePath) }}" alt="{{ basename($imagePath) }}" class="w-full h-full object-cover">
                                </div>
                                <span class="block text-[9px] text-slate-600 truncate mt-1">{{ basename($imagePath) }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#6344f5] hover:bg-[#5235e0] text-white text-sm font-semibold cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Karakter' }}
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-preview-target]').forEach((select) => {
            select.addEventListener('change', () => {
                const option = select.options[select.selectedIndex];
                const preview = document.getElementById(select.dataset.previewTarget);
                const empty = document.getElementById(select.dataset.emptyTarget);
                const url = option?.dataset?.assetUrl || '';

                if (url) {
                    preview.src = url;
                    preview.classList.remove('hidden');
                    empty?.classList.add('hidden');
                } else {
                    preview.src = '';
                    preview.classList.add('hidden');
                    empty?.classList.remove('hidden');
                }
            });
        });

        document.querySelectorAll('[data-file-preview]').forEach((input) => {
            input.addEventListener('change', () => {
                const file = input.files?.[0];
                const preview = document.getElementById(input.dataset.filePreview);
                const empty = document.getElementById(input.dataset.fileEmpty);
                if (!file || !preview) return;

                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
                empty?.classList.add('hidden');
            });
        });

        const smallSelect = document.getElementById('card_small_path');
        const smallPreview = document.getElementById('preview-card-small');
        const smallEmpty = document.getElementById('empty-card-small');

        document.querySelectorAll('[data-quick-select]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (!smallSelect || !smallPreview) return;
                smallSelect.value = btn.dataset.quickSelect;
                smallPreview.src = btn.dataset.quickUrl;
                smallPreview.classList.remove('hidden');
                smallEmpty?.classList.add('hidden');
            });
        });
    });
</script>
@endsection
