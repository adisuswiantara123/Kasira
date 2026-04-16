@extends('layouts.app')
@section('title', 'Kategori')
@section('page-title', 'Manajemen Kategori')

@section('header')
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl dark:bg-indigo-500/10">
            <i class="fas fa-tags"></i>
        </div>
        <div>
            <h1 class="text-xl font-black text-slate-900 dark:text-white leading-none">Kategori Produk</h1>
            <p class="text-xs font-bold text-slate-400 uppercase mt-1 tracking-widest">Organisir produk ke dalam kelompok</p>
        </div>
    </div>
    <a href="{{ route('categories.create') }}" class="btn btn-primary px-6 py-3 rounded-2xl shadow-xl shadow-indigo-600/20 active:scale-95 transition-all">
        <i class="fas fa-plus"></i> Tambah Kategori Baru
    </a>
</div>
@endsection

@section('content')
<div class="card overflow-hidden">
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 dark:bg-slate-900/40">
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700 w-16">#</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700">Nama Kategori</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700">Deskripsi</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700 text-center">Total Produk</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                @forelse($categories as $i => $category)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition-colors">
                    <td class="px-6 py-4 text-xs font-bold text-slate-400">{{ $i + 1 }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-slate-800 dark:text-white">{{ $category->name }}</td>
                    <td class="px-6 py-4 text-xs font-medium text-slate-500 dark:text-slate-400 max-w-xs truncate">
                        {{ $category->description ?: 'Tidak ada deskripsi' }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex px-3 py-1 rounded-lg bg-indigo-50 text-indigo-600 font-bold text-[10px] uppercase tracking-wider dark:bg-indigo-500/10">
                            {{ $category->products_count }} Produk
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2 text-slate-400">
                            <a href="{{ route('categories.edit', $category) }}" class="p-2 rounded-lg hover:bg-amber-50 hover:text-amber-500 transition-colors dark:hover:bg-amber-500/10">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini? Semua produk di dalamnya mungkin terpengaruh.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg hover:bg-red-50 hover:text-red-500 transition-colors dark:hover:bg-red-500/10">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-16 text-center text-slate-400">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-tags text-5xl mb-4 opacity-10"></i>
                            <p class="text-sm font-bold italic">Belum ada kategori terdaftar</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
