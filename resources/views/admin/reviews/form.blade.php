@extends('layouts.admin')

@section('title', ($isEdit ? 'Ubah Ulasan' : 'Tambah Ulasan') . ' — Admin')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-extrabold text-slate-900">{{ $isEdit ? 'Ubah Ulasan' : 'Tambah Ulasan Baru' }}</h1>
        <a href="{{ route('admin.reviews.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.reviews.update', $review) : route('admin.reviews.store') }}" class="space-y-4">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Nama Pengulas</label>
                <input type="text" name="reviewer_name" value="{{ old('reviewer_name', $review->reviewer_name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Peran / Keterangan</label>
                <input type="text" name="reviewer_role" value="{{ old('reviewer_role', $review->reviewer_role) }}" placeholder="Pembaca Beta / Mahasiswa" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 items-center">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Rating</label>
                <select name="rating" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white">
                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" @selected(old('rating', $review->rating) == $i)>{{ $i }} Bintang ({{ str_repeat('★', $i) }})</option>
                    @endfor
                </select>
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-700 pt-5">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $review->is_published)) class="rounded border-slate-300 text-[#6344f5]">
                <span>Tampilkan ulasan di halaman publik</span>
            </label>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Komentar Ulasan</label>
            <textarea name="comment" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('comment', $review->comment) }}</textarea>
        </div>

        <div class="pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#6344f5] hover:bg-[#5235e0] text-white text-sm font-semibold cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Ulasan' }}
            </button>
        </div>
    </form>
</div>
@endsection
