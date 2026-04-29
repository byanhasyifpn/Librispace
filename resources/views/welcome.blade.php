<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Librispace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="mx-auto flex min-h-screen max-w-7xl flex-col px-4 py-8 sm:px-6 lg:px-8">
        <header class="flex items-center justify-between">
            <h1 class="text-xl font-semibold tracking-tight text-indigo-300">Librispace</h1>
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="rounded-lg px-4 py-2 text-sm text-slate-300 transition hover:bg-slate-800 hover:text-white">Login</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-indigo-500 px-4 py-2 text-sm font-medium text-white transition hover:-translate-y-0.5 hover:bg-indigo-400">Register</a>
            </div>
        </header>

        <section class="grid flex-1 items-center gap-10 py-14 lg:grid-cols-2">
            <div class="animate-in fade-in duration-700">
                <p class="mb-3 inline-flex rounded-full border border-indigo-400/30 bg-indigo-500/10 px-3 py-1 text-xs uppercase tracking-wider text-indigo-200">
                    Book Management System
                </p>
                <h2 class="text-4xl font-semibold leading-tight text-white sm:text-5xl">
                    Kelola buku dengan cara yang simpel dan modern.
                </h2>
                <p class="mt-5 max-w-xl text-slate-300">
                Kelola koleksi bukumu dengan mudah. Tambah, edit, dan hapus buku favoritmu kapan saja.
                </p>
                <div class="mt-8 flex gap-3">
                    <a href="{{ route('register') }}" class="rounded-xl bg-indigo-500 px-5 py-3 text-sm font-semibold text-white transition duration-200 hover:-translate-y-0.5 hover:bg-indigo-400">
                        Mulai Sekarang
                    </a>
                    <a href="{{ route('login') }}" class="rounded-xl border border-slate-700 px-5 py-3 text-sm text-slate-200 transition hover:border-slate-500 hover:bg-slate-900">
                        Sudah punya akun
                    </a>
                </div>
            </div>
            <div class="rounded-3xl border border-slate-800 bg-slate-900/70 p-6 shadow-2xl shadow-indigo-950/20">
                <div class="space-y-4">
                    <div class="rounded-2xl border border-slate-800 bg-slate-950/80 p-4 transition hover:border-indigo-400/30">
                        <p class="text-sm text-slate-300">Tambah buku baru</p>
                        <p class="mt-1 text-xs text-slate-500">Input judul, penulis, kategori, tahun, dan cover.</p>
                    </div>
                    <div class="rounded-2xl border border-slate-800 bg-slate-950/80 p-4 transition hover:border-indigo-400/30">
                        <p class="text-sm text-slate-300">Kelola koleksi pribadi</p>
                        <p class="mt-1 text-xs text-slate-500">Setiap user hanya bisa melihat dan mengubah bukunya sendiri.</p>
                    </div>
                    <div class="rounded-2xl border border-slate-800 bg-slate-950/80 p-4 transition hover:border-indigo-400/30">
                        <p class="text-sm text-slate-300">UI touchy dan smooth</p>
                        <p class="mt-1 text-xs text-slate-500">Transisi halus, card modern, dan layout responsif.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
