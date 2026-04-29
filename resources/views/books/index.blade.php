@extends('layouts.app')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-semibold text-white">Daftar Buku</h1>
        <p class="text-sm text-slate-400">Semua buku yang kamu tambahkan tersimpan di sini.</p>
    </div>
    <a href="{{ route('books.create') }}" class="rounded-xl bg-indigo-500 px-4 py-2 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-indigo-400">+ Tambah Buku</a>
</div>

@if ($books->isEmpty())
    <div class="rounded-2xl border border-dashed border-slate-700 bg-slate-900 p-10 text-center text-slate-400">
        Belum ada buku. Tambahkan buku pertamamu sekarang.
    </div>
@else
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($books as $book)
            <div class="group rounded-2xl border border-slate-800 bg-slate-900 p-4 transition duration-200 hover:-translate-y-1 hover:border-indigo-400/40">
                <img src="{{ $book->cover ? asset('storage/' . $book->cover) : 'https://placehold.co/600x400/0f172a/e2e8f0?text=No+Cover' }}"
                    alt="{{ $book->judul }}"
                    class="h-40 w-full rounded-xl object-cover">
                <h2 class="mt-4 line-clamp-1 text-lg font-semibold text-white">{{ $book->judul }}</h2>
                <p class="text-sm text-slate-400">{{ $book->penulis }} • {{ $book->tahun_terbit }}</p>
                <p class="mt-1 inline-block rounded-full bg-slate-800 px-2 py-1 text-xs text-slate-300">{{ $book->kategori }}</p>
                <div class="mt-4 flex items-center gap-2">
                    <a href="{{ route('books.show', $book) }}" class="rounded-lg bg-slate-800 px-3 py-1.5 text-xs text-slate-200 transition hover:bg-slate-700">Detail</a>
                    <a href="{{ route('books.edit', $book) }}" class="rounded-lg bg-amber-500/20 px-3 py-1.5 text-xs text-amber-300 transition hover:bg-amber-500/30">Edit</a>
                    <form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-lg bg-rose-500/20 px-3 py-1.5 text-xs text-rose-300 transition hover:bg-rose-500/30">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $books->links() }}</div>
@endif
@endsection
