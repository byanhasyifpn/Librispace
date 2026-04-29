@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl rounded-2xl border border-slate-800 bg-slate-900 p-6">
    <h1 class="text-2xl font-semibold text-white">Tambah Buku</h1>
    <p class="mt-1 text-sm text-slate-400">Isi detail buku di bawah ini.</p>

    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="mt-6">
        @include('books._form')
    </form>
</div>
@endsection
