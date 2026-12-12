@extends('layouts.admin')

@section('title', ($isEdit ? 'Ubah FAQ' : 'Tambah FAQ') . ' — Admin')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-extrabold text-slate-900">{{ $isEdit ? 'Ubah FAQ' : 'Tambah FAQ Baru' }}</h1>
        <a href="{{ route('admin.faqs.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" class="space-y-4">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Pertanyaan</label>
            <input type="text" name="question" value="{{ old('question', $faq->question) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Jawaban</label>
            <textarea name="answer" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('answer', $faq->answer) }}</textarea>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 items-center">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Urutan</label>
                <input type="number" name="sort_order" min="1" value="{{ old('sort_order', $faq->sort_order) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-700 pt-5">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $faq->is_active)) class="rounded border-slate-300 text-[#6344f5]">
                <span>Tampilkan FAQ di halaman publik</span>
            </label>
        </div>

        <div class="pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#6344f5] hover:bg-[#5235e0] text-white text-sm font-semibold cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan FAQ' }}
            </button>
        </div>
    </form>
</div>
@endsection
