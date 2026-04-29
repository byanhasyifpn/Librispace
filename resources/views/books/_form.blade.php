@csrf
@if(isset($book))
    @method('PUT')
@endif

<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label class="mb-1 block text-sm text-slate-300">Judul</label>
        <input type="text" name="judul" value="{{ old('judul', $book->judul ?? '') }}" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white outline-none transition focus:border-indigo-400" required>
        @error('judul') <p class="mt-1 text-xs text-rose-300">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="mb-1 block text-sm text-slate-300">Penulis</label>
        <input type="text" name="penulis" value="{{ old('penulis', $book->penulis ?? '') }}" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white outline-none transition focus:border-indigo-400" required>
        @error('penulis') <p class="mt-1 text-xs text-rose-300">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="mb-1 block text-sm text-slate-300">Tahun Terbit</label>
        <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $book->tahun_terbit ?? '') }}" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white outline-none transition focus:border-indigo-400" required>
        @error('tahun_terbit') <p class="mt-1 text-xs text-rose-300">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="mb-1 block text-sm text-slate-300">Kategori</label>
        <input type="text" name="kategori" value="{{ old('kategori', $book->kategori ?? '') }}" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white outline-none transition focus:border-indigo-400" required>
        @error('kategori') <p class="mt-1 text-xs text-rose-300">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="mb-1 block text-sm text-slate-300">Cover (image max 2MB)</label>
        <input type="file" name="cover" accept="image/*" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white">
        @error('cover') <p class="mt-1 text-xs text-rose-300">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex gap-3">
    <button type="submit" class="rounded-xl bg-indigo-500 px-4 py-2 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-indigo-400">
        {{ isset($book) ? 'Update Buku' : 'Simpan Buku' }}
    </button>
    <a href="{{ route('books.index') }}" class="rounded-xl border border-slate-700 px-4 py-2 text-sm text-slate-200 transition hover:bg-slate-800">
        Batal
    </a>
</div>
