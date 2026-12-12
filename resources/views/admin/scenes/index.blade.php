@extends('layouts.admin')

@section('title', 'Kelola Adegan — Admin')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Daftar Adegan Novel</h1>
            <p class="text-sm text-slate-500">Tambah, ubah, atau hapus adegan dan cuplikan dialog novel.</p>
        </div>
        <a href="{{ route('admin.scenes.create') }}" class="px-4 py-2.5 rounded-xl bg-[#6344f5] hover:bg-[#5235e0] text-white text-sm font-semibold transition">
            + Tambah Adegan
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Bab / Kode</th>
                    <th class="px-5 py-3.5">Judul Adegan</th>
                    <th class="px-5 py-3.5">Animasi AR</th>
                    <th class="px-5 py-3.5">Barcode</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($scenes as $scene)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="font-bold text-[#6344f5]">Bab {{ $scene->chapter_number }}</span>
                            <div class="text-xs font-mono text-slate-500">{{ $scene->scene_code }}</div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="font-bold text-slate-900">{{ $scene->title }}</div>
                            <div class="text-xs text-slate-500">{{ $scene->location }}</div>
                        </td>
                        <td class="px-5 py-4 text-xs text-slate-600">
                            <div class="font-semibold text-slate-800">{{ $scene->animation_title }}</div>
                            <div>{{ $scene->animation_duration_seconds }} detik</div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-[#6344f5] text-xs font-bold">
                                {{ $scene->barcodes_count }} marker
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.scenes.edit', $scene) }}" class="inline-block px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Ubah</a>
                            <form method="POST" action="{{ route('admin.scenes.destroy', $scene) }}" class="inline" onsubmit="return confirm('Hapus adegan ini beserta barcodenya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada data adegan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
