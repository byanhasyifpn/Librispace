@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl rounded-2xl border border-slate-800 bg-slate-900 p-6">
    <div class="grid gap-6 md:grid-cols-2">
        <img src="{{ $book->cover ? asset('storage/' . $book->cover) : 'https://placehold.co/800x600/0f172a/e2e8f0?text=No+Cover' }}"
            alt="{{ $book->judul }}"
            class="h-80 w-full rounded-xl object-cover">
        <div>
            <h1 class="text-3xl font-semibold text-white">{{ $book->judul }}</h1>
            <div class="mt-4 space-y-2 text-sm text-slate-300">
                <p><span class="text-slate-400">Penulis:</span> {{ $book->penulis }}</p>
                <p><span class="text-slate-400">Tahun Terbit:</span> {{ $book->tahun_terbit }}</p>
                <p><span class="text-slate-400">Kategori:</span> {{ $book->kategori }}</p>
            </div>
            <div class="mt-6 flex gap-3">
                <a href="{{ route('books.edit', $book) }}" class="rounded-xl bg-amber-500/20 px-4 py-2 text-sm text-amber-300 transition hover:bg-amber-500/30">Edit</a>
                <a href="{{ route('books.index') }}" class="rounded-xl border border-slate-700 px-4 py-2 text-sm text-slate-200 transition hover:bg-slate-800">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
