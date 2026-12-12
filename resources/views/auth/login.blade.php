@extends('layouts.app')

@section('title', 'Masuk Dashboard — Antara Sahabat dan Bukti')

@section('content')
<section class="py-16 px-4 bg-[radial-gradient(circle_at_top,_#4a0e17_0%,_#121015_65%)]">
    <div class="max-w-md mx-auto bg-[#1b1720] rounded-2xl shadow-2xl border border-[#a88b52]/40 p-8">
        <div class="mb-6 text-center">
            <span class="inline-block px-3 py-1 rounded-full bg-[#4a0e17] text-[#e8cf94] border border-[#c9a96e]/40 text-xs font-semibold mb-3">
                Arsip Manajemen Kasus
            </span>
            <h1 class="text-2xl font-display font-extrabold text-[#f7ebd1]">Masuk ke Dashboard</h1>
            <p class="text-sm text-[#b9ab92] mt-1">Kelola sinopsis, adegan, barcode AR, karakter, dan FAQ.</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-xl bg-rose-950/70 border border-rose-500/40 p-3.5 text-sm text-rose-200">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-[#e5d5b3] mb-1.5">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="admin@antarasahabat.test"
                    class="w-full rounded-xl bg-[#110f14] border border-[#a88b52]/40 px-4 py-2.5 text-sm text-[#f7ebd1] placeholder-[#786c57] focus:border-[#c9a96e] focus:ring-2 focus:ring-[#7a1624] outline-none"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-[#e5d5b3] mb-1.5">Kata Sandi</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    placeholder="••••••••"
                    class="w-full rounded-xl bg-[#110f14] border border-[#a88b52]/40 px-4 py-2.5 text-sm text-[#f7ebd1] placeholder-[#786c57] focus:border-[#c9a96e] focus:ring-2 focus:ring-[#7a1624] outline-none"
                >
            </div>

            <label class="flex items-center gap-2 text-sm text-[#cbbda4]">
                <input type="checkbox" name="remember" class="rounded border-[#a88b52]/50 bg-[#110f14] text-[#7a1624]">
                <span>Ingat sesi masuk saya</span>
            </label>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#7a1624] hover:bg-[#931c2c] text-[#f8ecd0] border border-[#c9a96e]/60 font-bold text-sm shadow-lg transition cursor-pointer">
                Masuk Sekarang
            </button>
        </form>

        <div class="mt-6 rounded-xl bg-[#121015] border border-[#a88b52]/30 p-4 text-xs text-[#cbbda4] space-y-1">
            <p class="font-semibold text-[#e8cf94]">Akun Demo Default (Seeder):</p>
            <p>Email: <code class="font-mono text-amber-300">admin@antarasahabat.test</code></p>
            <p>Sandi: <code class="font-mono text-amber-300">password</code></p>
        </div>
    </div>
</section>
@endsection
