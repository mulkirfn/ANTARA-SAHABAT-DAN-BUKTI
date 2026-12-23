@extends('layouts.admin')

@section('title', 'Kelola Karakter — Admin')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Daftar Karakter Novel</h1>
            <p class="text-sm text-slate-500">Kelola tokoh cerita yang tampil di bagian pratinjau AR dan kartu karakter.</p>
        </div>
        <a href="{{ route('admin.characters.create') }}" class="px-4 py-2.5 rounded-xl bg-[#6344f5] hover:bg-[#5235e0] text-white text-sm font-semibold transition">
            + Tambah Karakter
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Urutan</th>
                    <th class="px-5 py-3.5">Foto</th>
                    <th class="px-5 py-3.5">Nama &amp; Peran</th>
                    <th class="px-5 py-3.5">Sifat / Badge</th>
                    <th class="px-5 py-3.5">Warna</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($characters as $character)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-4 font-bold text-slate-500">#{{ $character->sort_order }}</td>
                        <td class="px-5 py-4">
                            @if ($character->card_small_path)
                                <img src="{{ asset($character->card_small_path) }}" alt="{{ $character->name }}" class="w-11 h-14 object-cover rounded-lg border border-slate-200 shadow-xs">
                            @else
                                <div class="w-11 h-14 rounded-lg bg-slate-100 border border-dashed border-slate-300 flex items-center justify-center text-[10px] text-slate-400">No img</div>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <div class="font-bold text-slate-900">{{ $character->name }}</div>
                            <div class="text-xs text-[#6344f5] font-semibold">{{ $character->role }}</div>
                        </td>
                        <td class="px-5 py-4 text-xs text-slate-600">{{ $character->trait_badge ?? '-' }}</td>
                        <td class="px-5 py-4 text-xs font-mono">{{ $character->accent_color }}</td>
                        <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.characters.edit', $character) }}" class="inline-block px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Ubah</a>
                            <form method="POST" action="{{ route('admin.characters.destroy', $character) }}" class="inline" onsubmit="return confirm('Hapus karakter ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada data karakter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
