@extends('layouts.admin')

@section('title', 'Kelola FAQ — Admin')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Daftar Pertanyaan Umum (FAQ)</h1>
            <p class="text-sm text-slate-500">Kelola pertanyaan dan jawaban yang muncul pada accordion FAQ landing page.</p>
        </div>
        <a href="{{ route('admin.faqs.create') }}" class="px-4 py-2.5 rounded-xl bg-[#6344f5] hover:bg-[#5235e0] text-white text-sm font-semibold transition">
            + Tambah FAQ
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Urutan</th>
                    <th class="px-5 py-3.5">Pertanyaan &amp; Jawaban</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($faqs as $faq)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-4 font-bold text-slate-500">#{{ $faq->sort_order }}</td>
                        <td class="px-5 py-4">
                            <div class="font-bold text-slate-900">{{ $faq->question }}</div>
                            <div class="text-xs text-slate-600 mt-1">{{ \Illuminate\Support\Str::limit($faq->answer, 120) }}</div>
                        </td>
                        <td class="px-5 py-4">
                            @if ($faq->is_active)
                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">Aktif</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-bold">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.faqs.edit', $faq) }}" class="inline-block px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Ubah</a>
                            <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" class="inline" onsubmit="return confirm('Hapus FAQ ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada data FAQ.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
