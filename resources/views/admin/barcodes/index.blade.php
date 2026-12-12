@extends('layouts.admin')

@section('title', 'Kelola Barcode AR — Admin')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Daftar Barcode AR</h1>
            <p class="text-sm text-slate-500">Setiap barcode terhubung ke satu adegan cerita dan memicu aset animasi AR.</p>
        </div>
        <a href="{{ route('admin.barcodes.create') }}" class="px-4 py-2.5 rounded-xl bg-[#6344f5] hover:bg-[#5235e0] text-white text-sm font-semibold transition">
            + Tambah Barcode
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Kode Barcode</th>
                    <th class="px-5 py-3.5">Label &amp; Adegan</th>
                    <th class="px-5 py-3.5">Aset Animasi</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($barcodes as $barcode)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-4 font-mono font-bold text-slate-900">{{ $barcode->code }}</td>
                        <td class="px-5 py-4">
                            <div class="font-bold text-slate-900">{{ $barcode->label }}</div>
                            <div class="text-xs text-slate-500">Adegan: {{ $barcode->scene?->title ?? '-' }}</div>
                        </td>
                        <td class="px-5 py-4 text-xs">
                            <div class="font-semibold text-[#6344f5]">{{ $barcode->animation_type }}</div>
                            <div class="font-mono text-slate-500">{{ $barcode->ar_asset_name }}</div>
                        </td>
                        <td class="px-5 py-4">
                            @if ($barcode->is_active)
                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">Aktif</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-bold">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.barcodes.edit', $barcode) }}" class="inline-block px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Ubah</a>
                            <form method="POST" action="{{ route('admin.barcodes.destroy', $barcode) }}" class="inline" onsubmit="return confirm('Hapus barcode ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada data barcode.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
