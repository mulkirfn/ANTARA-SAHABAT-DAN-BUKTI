<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin — Antara Sahabat dan Bukti')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans min-h-screen flex flex-col">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="font-extrabold text-slate-900 text-base sm:text-lg tracking-tight">
                    ADMIN <span class="text-[#6344f5]">SAHABAT &amp; BUKTI</span>
                </a>
                <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                    <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-[#6344f5] font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">Ringkasan</a>
                    <a href="{{ route('admin.scenes.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.scenes.*') ? 'bg-indigo-50 text-[#6344f5] font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">Adegan</a>
                    <a href="{{ route('admin.barcodes.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.barcodes.*') ? 'bg-indigo-50 text-[#6344f5] font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">Barcode AR</a>
                    <a href="{{ route('admin.characters.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.characters.*') ? 'bg-indigo-50 text-[#6344f5] font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">Karakter</a>
                    <a href="{{ route('admin.faqs.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.faqs.*') ? 'bg-indigo-50 text-[#6344f5] font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">FAQ</a>
                    <a href="{{ route('admin.reviews.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.reviews.*') ? 'bg-indigo-50 text-[#6344f5] font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">Ulasan</a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('landing') }}" class="text-sm font-medium text-slate-600 hover:text-[#6344f5]">Lihat Web</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-sm font-semibold transition cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
        <!-- Mobile Subnav -->
        <div class="md:hidden border-t border-slate-100 px-4 py-2 flex gap-2 overflow-x-auto text-xs font-medium">
            <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-[#6344f5]' : 'text-slate-600' }}">Ringkasan</a>
            <a href="{{ route('admin.scenes.index') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('admin.scenes.*') ? 'bg-indigo-50 text-[#6344f5]' : 'text-slate-600' }}">Adegan</a>
            <a href="{{ route('admin.barcodes.index') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('admin.barcodes.*') ? 'bg-indigo-50 text-[#6344f5]' : 'text-slate-600' }}">Barcode AR</a>
            <a href="{{ route('admin.characters.index') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('admin.characters.*') ? 'bg-indigo-50 text-[#6344f5]' : 'text-slate-600' }}">Karakter</a>
            <a href="{{ route('admin.faqs.index') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('admin.faqs.*') ? 'bg-indigo-50 text-[#6344f5]' : 'text-slate-600' }}">FAQ</a>
            <a href="{{ route('admin.reviews.index') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('admin.reviews.*') ? 'bg-indigo-50 text-[#6344f5]' : 'text-slate-600' }}">Ulasan</a>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('status'))
            <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                <p class="font-semibold mb-1">Periksa kembali data yang Anda masukkan:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
