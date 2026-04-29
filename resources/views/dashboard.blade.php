@extends('layouts.app')

@section('content')
<section class="grid gap-6 md:grid-cols-3">
    <div class="md:col-span-2 rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-lg shadow-indigo-950/20">
        <h1 class="text-2xl font-semibold text-white">Halo, {{ auth()->user()->name }} 👋</h1>
        <p class="mt-2 text-slate-300">Selamat datang di Librispace. Kelola daftar buku milikmu dengan cepat, aman, dan nyaman.</p>
        <div class="mt-6 flex gap-3">
            <a href="{{ route('books.index') }}" class="rounded-xl bg-indigo-500 px-4 py-2 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-indigo-400">Lihat Daftar Buku</a>
            <a href="{{ route('books.create') }}" class="rounded-xl border border-slate-700 px-4 py-2 text-sm text-slate-200 transition hover:border-slate-500 hover:bg-slate-800">Tambah Buku</a>
        </div>
    </div>
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
        <h2 class="text-sm font-medium uppercase tracking-wider text-slate-400">Quick Tips</h2>
        <ul class="mt-4 space-y-2 text-sm text-slate-300">
            <li>• Gunakan cover untuk tampilan lebih visual.</li>
            <li>• Edit data kapan saja dari menu buku.</li>
            <li>• Semua data terisolasi per akun.</li>
        </ul>
    </div>
</section>
@endsection
