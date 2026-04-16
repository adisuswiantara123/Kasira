@extends('layouts.app')
@section('title', 'Produk')
@section('page-title', 'Manajemen Produk')

@section('header')
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl dark:bg-indigo-500/10">
            <i class="fas fa-box-open"></i>
        </div>
        <div>
            <h1 class="text-xl font-black text-slate-900 dark:text-white leading-none">Inventori Barang</h1>
            <p class="text-xs font-bold text-slate-400 uppercase mt-1 tracking-widest">Kelola stok dan harga produk</p>
        </div>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary px-6 py-3 rounded-2xl shadow-xl shadow-indigo-600/20 active:scale-95 transition-all">
        <i class="fas fa-plus"></i> Tambah Produk Baru
    </a>
</div>
@endsection

@section('content')
<!-- Filter Section -->
<div class="card p-4 mb-6 bg-slate-50/50 dark:bg-slate-800/50 border-dashed">
    <form method="GET" class="flex flex-wrap gap-4">
        <div class="flex-1 min-w-[240px] relative group">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-500 transition-colors"></i>
            <input type="text" name="search" value="{{ request('search') }}" 
                class="w-full pl-11 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all dark:bg-slate-900 dark:border-slate-700 dark:text-white"
                placeholder="Cari nama, barcode, atau SKU...">
        </div>
        <div class="w-48">
            <select name="category_id" 
                class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all dark:bg-slate-900 dark:border-slate-700 dark:text-white appearance-none cursor-pointer">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-secondary px-6 rounded-xl font-bold uppercase tracking-widest text-[10px]">
            Terapkan Filter
        </button>
        @if(request()->anyFilled(['search', 'category_id']))
            <a href="{{ route('products.index') }}" class="btn bg-white border border-slate-200 text-slate-400 px-4 rounded-xl hover:bg-slate-50 dark:bg-slate-900 dark:border-slate-700">
                <i class="fas fa-times"></i>
            </a>
        @endif
    </form>
</div>

<!-- Table Card -->
<div class="card overflow-hidden">
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 dark:bg-slate-900/40">
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700">Info Produk</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700">Kategori</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700 text-right">Harga Satuan</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700 text-center">Stok</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                @forelse($products as $product)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            @if($product->image)
                                <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-100 dark:border-slate-700 group">
                                    <img src="{{ Storage::url($product->image) }}" class="w-full h-full object-cover transition-transform group-hover:scale-110">
                                </div>
                            @else
                                <div class="w-12 h-12 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-300">
                                    <i class="fas fa-box"></i>
                                </div>
                            @endif
                            <div class="min-w-0">
                                <h4 class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ $product->name }}</h4>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $product->barcode ?: 'NO BARCODE' }}</span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wide">
                        <span class="inline-flex px-2 py-1 rounded bg-indigo-50 text-indigo-600 dark:bg-indigo-500/10">{{ $product->category->name }}</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <span class="text-sm font-black text-slate-900 dark:text-white">Rp {{ number_format($product->price,0,',','.') }}</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @php
                            $stockClass = 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10';
                            if ($product->stock <= 5) $stockClass = 'bg-red-50 text-red-600 dark:bg-red-500/10';
                            elseif ($product->stock <= 10) $stockClass = 'bg-amber-50 text-amber-600 dark:bg-amber-500/10';
                        @endphp
                        <span class="inline-flex items-center justify-center min-w-[40px] px-2.5 py-1 text-xs font-black rounded-lg {{ $stockClass }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2 text-slate-400">
                            <a href="{{ route('products.edit', $product) }}" class="p-2 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition-colors dark:hover:bg-indigo-500/10">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?')">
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
                            <i class="fas fa-boxes text-5xl mb-4 opacity-10"></i>
                            <p class="text-sm font-bold italic">Belum ada produk yang terdaftar</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
    <div class="px-6 py-6 border-t border-slate-50 dark:border-slate-700 flex items-center justify-between">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
            Menampilkan {{ $products->firstItem() }}-{{ $products->lastItem() }} dari {{ $products->total() }} produk
        </p>
        <div class="custom-pagination">
            {{ $products->appends(request()->query())->links() }}
        </div>
    </div>
    @endif
</div>

<style>
    /* Pagination Overrides to match SaaS theme */
    .custom-pagination nav svg { height: 1.25rem; width: 1.25rem; }
    .custom-pagination nav > div:first-child { display: none; }
    .custom-pagination nav span[aria-current="page"] > span { @apply bg-indigo-600 border-indigo-600 text-white shadow-lg shadow-indigo-600/20 rounded-lg mx-0.5 px-3 py-1.5 text-xs font-black transition-all; }
    .custom-pagination nav a { @apply border border-slate-200 text-slate-500 hover:border-indigo-600 hover:text-indigo-600 dark:border-slate-700 rounded-lg mx-0.5 px-3 py-1.5 text-xs font-bold transition-all; }
</style>
@endsection
