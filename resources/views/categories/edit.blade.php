@extends('layouts.app')
@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')

@section('header')
<div class="flex items-center gap-4">
    <a href="{{ route('categories.index') }}" class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 transition-all dark:bg-slate-800 dark:border-slate-700 active:scale-95">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-xl font-black text-slate-900 dark:text-white leading-none">Edit {{ $category->name }}</h1>
        <p class="text-[10px] font-bold text-slate-400 uppercase mt-1 tracking-widest">Ubah informasi atau deskripsi kategori produk</p>
    </div>
</div>
@endsection

@section('content')
<div class="max-w-xl">
    <div class="card">
        <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="font-bold text-slate-900 dark:text-white flex items-center gap-2 text-sm uppercase tracking-wider">
                <i class="fas fa-edit text-indigo-500 text-base"></i>
                Informasi Kategori
            </h3>
        </div>
        <div class="p-6">
            <form action="{{ route('categories.update', $category) }}" method="POST" class="space-y-6">
                @csrf @method('PUT')
                
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest leading-none">Nama Kategori <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                        class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm font-semibold focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all dark:bg-slate-900 dark:border-slate-700 dark:text-white">
                    @error('name') <p class="text-xs font-bold text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest leading-none">Deskripsi</label>
                    <textarea name="description" rows="4"
                        class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm font-semibold focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all dark:bg-slate-900 dark:border-slate-700 dark:text-white resize-none"
                        placeholder="Detail kategori (opsional)...">{{ old('description', $category->description) }}</textarea>
                </div>

                <div class="flex items-center gap-3 pt-4">
                    <button type="submit" class="flex-1 py-4 rounded-2xl bg-indigo-600 text-white font-black uppercase tracking-widest shadow-xl shadow-indigo-600/30 hover:bg-indigo-700 hover:scale-[1.01] active:scale-[0.99] transition-all">
                        <i class="fas fa-save mr-1"></i> Perbarui Kategori
                    </button>
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary px-8 py-4 rounded-2xl font-black uppercase tracking-widest text-xs">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
