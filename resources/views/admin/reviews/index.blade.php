@extends('layouts.admin')

@section('title', 'Kelola Ulasan — Admin')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Daftar Ulasan Pembaca</h1>
            <p class="text-sm text-slate-500">Moderasi, tambah, ubah, atau hapus ulasan yang tampil di halaman utama.</p>
        </div>
        <a href="{{ route('admin.reviews.create') }}" class="px-4 py-2.5 rounded-xl bg-[#6344f5] hover:bg-[#5235e0] text-white text-sm font-semibold transition">
            + Tambah Ulasan
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Pengulas</th>
                    <th class="px-5 py-3.5">Rating</th>
                    <th class="px-5 py-3.5">Komentar</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($reviews as $review)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="font-bold text-slate-900">{{ $review->reviewer_name }}</div>
                            <div class="text-xs text-slate-500">{{ $review->reviewer_role ?? 'Pembaca' }}</div>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-amber-500 font-bold">
                            {{ str_repeat('★', $review->rating) }}<span class="text-slate-300">{{ str_repeat('★', 5 - $review->rating) }}</span>
                        </td>
                        <td class="px-5 py-4 text-xs text-slate-600 max-w-md">{{ \Illuminate\Support\Str::limit($review->comment, 120) }}</td>
                        <td class="px-5 py-4">
                            @if ($review->is_published)
                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">Tampil</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-bold">Disembunyikan</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.reviews.edit', $review) }}" class="inline-block px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Ubah</a>
                            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" class="inline" onsubmit="return confirm('Hapus ulasan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada ulasan pembaca.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
