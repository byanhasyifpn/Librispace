@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl rounded-2xl border border-slate-800 bg-slate-900 p-6">
    <h1 class="text-2xl font-semibold text-white">Edit Buku</h1>
    <p class="mt-1 text-sm text-slate-400">Perbarui informasi buku dengan cepat.</p>

    <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data" class="mt-6">
        @include('books._form', ['book' => $book])
    </form>
</div>
@endsection
