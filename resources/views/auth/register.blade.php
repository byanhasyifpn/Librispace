@extends('layouts.guest')

@section('content')
<div class="mx-auto w-full max-w-md rounded-2xl border border-slate-800 bg-slate-900/80 p-8 shadow-2xl shadow-indigo-900/20 transition duration-300 hover:-translate-y-1">
    <h1 class="text-2xl font-semibold tracking-tight text-white">Buat akun Librispace</h1>
    <p class="mt-2 text-sm text-slate-400">Registrasi cepat, lalu langsung kelola daftar bukumu.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="name" class="mb-1 block text-sm text-slate-300">Nama</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white outline-none transition focus:border-indigo-400">
            @error('name') <p class="mt-1 text-xs text-rose-300">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="username" class="mb-1 block text-sm text-slate-300">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username') }}" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white outline-none transition focus:border-indigo-400">
            @error('username') <p class="mt-1 text-xs text-rose-300">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="mb-1 block text-sm text-slate-300">Password</label>
            <input id="password" name="password" type="password" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white outline-none transition focus:border-indigo-400">
            @error('password') <p class="mt-1 text-xs text-rose-300">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1 block text-sm text-slate-300">Konfirmasi Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white outline-none transition focus:border-indigo-400">
            @error('password_confirmation') <p class="mt-1 text-xs text-rose-300">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="w-full rounded-xl bg-indigo-500 px-4 py-2.5 text-sm font-semibold text-white transition duration-200 hover:-translate-y-0.5 hover:bg-indigo-400">
            Register
        </button>
    </form>

    <p class="mt-5 text-center text-sm text-slate-400">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-medium text-indigo-300 transition hover:text-indigo-200">Login</a>
    </p>
</div>
@endsection
