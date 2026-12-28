<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Antara Sahabat dan Bukti — Novel Misteri Berbasis AR')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-[#121015] text-[#efe3c8] antialiased font-sans">
    <!-- Navbar -->
    <header class="sticky top-0 z-40 bg-[#121015]/95 backdrop-blur border-b border-[#a88b52]/25">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('landing') }}" class="flex items-center gap-2 font-display font-extrabold tracking-wider text-[#f5e7c9] text-base sm:text-lg">
                <span>SAHABAT</span>
                <span class="text-[#c83344]">&amp; BUKTI</span>
            </a>

            <nav class="hidden lg:flex items-center gap-6 text-sm font-medium text-[#cbbda4]">
                <a href="{{ route('landing') }}#tentang" class="hover:text-[#e8cf94] transition">Tentang</a>
                <a href="{{ route('landing') }}#cara-membaca" class="hover:text-[#e8cf94] transition">Prolog &amp; Cara Baca</a>
                <a href="{{ route('landing') }}#adegan" class="hover:text-[#e8cf94] transition">Adegan &amp; Barcode</a>
                <a href="{{ route('landing') }}#karakter" class="hover:text-[#e8cf94] transition">Karakter</a>
                <a href="{{ route('landing') }}#aplikasi-ar" class="hover:text-[#e8cf94] transition">Aplikasi AR</a>
                <a href="{{ route('landing') }}#ulasan" class="hover:text-[#e8cf94] transition">Ulasan</a>
                <a href="{{ route('landing') }}#faq" class="hover:text-[#e8cf94] transition">FAQ</a>
            </nav>

            <div class="hidden sm:flex items-center gap-2.5">
                <a href="{{ route('guidebook') }}" class="px-4 py-2 rounded-lg bg-[#7a1624] hover:bg-[#931c2c] text-[#f8ecd0] border border-[#c9a96e]/50 text-sm font-semibold shadow-sm transition">
                    Guidebook
                </a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-lg bg-[#231d26] hover:bg-[#2f2632] text-[#e5c98b] border border-[#a88b52]/40 text-sm font-semibold transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-[#231d26] hover:bg-[#2f2632] text-[#e5c98b] border border-[#a88b52]/40 text-sm font-semibold transition">
                        Masuk
                    </a>
                @endauth
            </div>

            <button id="mobile-menu-btn" type="button" class="lg:hidden p-2 rounded-lg text-[#e5c98b] hover:bg-[#231d26]" aria-label="Buka menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-[#a88b52]/20 bg-[#17141b] px-4 py-4 space-y-2 text-sm font-medium text-[#d8cab0]">
            <a href="{{ route('landing') }}#tentang" class="block py-1.5 hover:text-[#e8cf94]">Tentang</a>
            <a href="{{ route('landing') }}#cara-membaca" class="block py-1.5 hover:text-[#e8cf94]">Prolog &amp; Cara Baca</a>
            <a href="{{ route('landing') }}#adegan" class="block py-1.5 hover:text-[#e8cf94]">Adegan &amp; Barcode</a>
            <a href="{{ route('landing') }}#karakter" class="block py-1.5 hover:text-[#e8cf94]">Karakter</a>
            <a href="{{ route('landing') }}#aplikasi-ar" class="block py-1.5 hover:text-[#e8cf94]">Aplikasi AR</a>
            <a href="{{ route('landing') }}#ulasan" class="block py-1.5 hover:text-[#e8cf94]">Ulasan</a>
            <a href="{{ route('landing') }}#faq" class="block py-1.5 hover:text-[#e8cf94]">FAQ</a>
            <div class="pt-2 flex gap-2">
                <a href="{{ route('guidebook') }}" class="flex-1 text-center px-4 py-2 rounded-lg bg-[#7a1624] text-[#f8ecd0] border border-[#c9a96e]/50 font-semibold">Guidebook</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="flex-1 text-center px-4 py-2 rounded-lg bg-[#231d26] text-[#e5c98b] border border-[#a88b52]/40 font-semibold">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2 rounded-lg bg-[#231d26] text-[#e5c98b] border border-[#a88b52]/40 font-semibold">Masuk</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#0d0b0f] border-t border-[#a88b52]/25 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-[#9c8e75]">
            <div>
                <span class="font-display font-bold text-[#efe3c8]">Antara Sahabat dan Bukti</span>
                <span class="mx-2">•</span>
                <span>Novel Thriller Misteri Berbasis Augmented Reality</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('guidebook') }}" class="hover:text-[#e8cf94]">Guidebook</a>
                <a href="/api/novel" target="_blank" class="hover:text-[#e8cf94]">REST API JSON</a>
                <a href="{{ route('login') }}" class="hover:text-[#e8cf94]">Admin CRUD</a>
            </div>
        </div>
    </footer>

    <!-- Floating Back to Top Button -->
    <button
        id="back-to-top"
        type="button"
        aria-label="Kembali ke atas"
        class="hidden fixed bottom-6 right-6 z-40 w-11 h-11 rounded-full bg-[#7a1624] hover:bg-[#961c2d] text-[#f8ecd0] border border-[#c9a96e]/70 shadow-xl items-center justify-center transition cursor-pointer"
    >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 15l7-7 7 7" />
        </svg>
    </button>
</body>
</html>
