@extends('layouts.guest')

@section('content')
<div class="mx-auto w-full max-w-md rounded-2xl border border-slate-800 bg-slate-900/80 p-8 shadow-2xl shadow-indigo-900/20 transition duration-300 hover:-translate-y-1">
    <h1 class="text-2xl font-semibold tracking-tight text-white">Masuk ke Librispace</h1>
    <p class="mt-2 text-sm text-slate-400">Kelola koleksi bukumu dengan antarmuka yang cepat dan rapi.</p>

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="username" class="mb-1 block text-sm text-slate-300">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white outline-none transition focus:border-indigo-400">
            @error('username') <p class="mt-1 text-xs text-rose-300">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="mb-1 block text-sm text-slate-300">Password</label>
            <input id="password" name="password" type="password" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white outline-none transition focus:border-indigo-400">
            @error('password') <p class="mt-1 text-xs text-rose-300">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-400">
            <input type="checkbox" name="remember" class="rounded border-slate-600 bg-slate-800 text-indigo-500 focus:ring-indigo-500">
            Ingat saya
        </label>

        <button type="submit" class="w-full rounded-xl bg-indigo-500 px-4 py-2.5 text-sm font-semibold text-white transition duration-200 hover:-translate-y-0.5 hover:bg-indigo-400">
            Login
        </button>
    </form>

    <p class="mt-5 text-center text-sm text-slate-400">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-medium text-indigo-300 transition hover:text-indigo-200">Register</a>
    </p>
</div>
@endsection
