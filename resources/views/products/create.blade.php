@extends('layouts.app')
@section('title', 'Tambah Produk')
@section('page-title', 'Produk Baru')

@section('header')
<div class="flex items-center gap-4">
    <a href="{{ route('products.index') }}" class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 transition-all dark:bg-slate-800 dark:border-slate-700 active:scale-95">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-xl font-black text-slate-900 dark:text-white leading-none">Tambah Produk</h1>
        <p class="text-[10px] font-bold text-slate-400 uppercase mt-1 tracking-widest">Input informasi produk baru ke dalam sistem</p>
    </div>
</div>
@endsection

@section('content')
<div class="max-w-3xl">
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        
        <div class="card">
            <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                <h3 class="font-bold text-slate-900 dark:text-white flex items-center gap-2 text-sm uppercase tracking-wider">
                    <i class="fas fa-info-circle text-indigo-500 text-base"></i>
                    Informasi Dasar
                </h3>
            </div>
            <div class="p-6 space-y-5">
                <!-- Name -->
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest leading-none">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm font-semibold focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all dark:bg-slate-900 dark:border-slate-700 dark:text-white"
                        placeholder="Contoh: Kopi Susu Gula Aren">
                    @error('name') <p class="text-xs font-bold text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Category -->
                    <div class="space-y-2 text-left">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest leading-none">Kategori <span class="text-red-500">*</span></label>
                        <select name="category_id" required
                            class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm font-semibold focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all dark:bg-slate-900 dark:border-slate-700 dark:text-white appearance-none cursor-pointer">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-xs font-bold text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Barcode -->
                    <div class="space-y-2">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest leading-none">Barcode / SKU</label>
                        <input type="text" name="barcode" value="{{ old('barcode') }}"
                            class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm font-semibold focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all dark:bg-slate-900 dark:border-slate-700 dark:text-white"
                            placeholder="Scan atau ketik kode...">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Price -->
                    <div class="space-y-2">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest leading-none">Harga Jual (Rp) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xs font-black text-slate-400">Rp</span>
                            <input type="number" name="price" value="{{ old('price') }}" required min="0"
                                class="w-full pl-12 pr-4 py-3 bg-white border border-slate-200 rounded-xl text-sm font-black focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all dark:bg-slate-900 dark:border-slate-700 dark:text-white"
                                placeholder="0">
                        </div>
                        @error('price') <p class="text-xs font-bold text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Stock -->
                    <div class="space-y-2">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest leading-none">Stok Awal <span class="text-red-500">*</span></label>
                        <input type="number" name="stock" value="{{ old('stock', 0) }}" required min="0"
                            class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm font-black focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all dark:bg-slate-900 dark:border-slate-700 dark:text-white"
                            placeholder="0">
                        @error('stock') <p class="text-xs font-bold text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Description -->
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest leading-none">Deskripsi Singkat</label>
                    <textarea name="description" rows="3"
                        class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm font-semibold focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all dark:bg-slate-900 dark:border-slate-700 dark:text-white resize-none"
                        placeholder="Detail produk (opsional)...">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Media Card -->
        <div class="card">
            <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                <h3 class="font-bold text-slate-900 dark:text-white flex items-center gap-2 text-sm uppercase tracking-wider">
                    <i class="fas fa-image text-indigo-500 text-base"></i>
                    Media Produk
                </h3>
            </div>
            <div class="p-6">
                <div class="flex flex-col md:flex-row gap-6 items-start">
                    <div id="preview" class="w-40 h-40 rounded-2xl bg-slate-50 border-2 border-dashed border-slate-200 flex items-center justify-center overflow-hidden dark:bg-slate-900 dark:border-slate-700 transition-all">
                        <img id="previewImg" class="w-full h-full object-cover hidden">
                        <div id="previewPlaceholder" class="flex flex-col items-center gap-2 text-slate-300">
                            <i class="fas fa-camera text-3xl"></i>
                            <span class="text-[10px] uppercase font-black">No Preview</span>
                        </div>
                    </div>
                    <div class="flex-1 space-y-4">
                        <div class="space-y-2">
                            <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest leading-none">Unggah Foto</label>
                            <input type="file" name="image" id="imageInput" accept="image/*"
                                class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 cursor-pointer dark:file:bg-indigo-500/10">
                            <p class="text-[10px] font-bold text-slate-400 italic">Format: JPG, PNG, WEBP. Maks: 2MB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3 pt-4">
            <button type="submit" class="flex-1 py-4 rounded-2xl bg-indigo-600 text-white font-black uppercase tracking-widest shadow-xl shadow-indigo-600/30 hover:bg-indigo-700 hover:scale-[1.01] active:scale-[0.99] transition-all">
                <i class="fas fa-save mr-1"></i> Simpan Produk
            </button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary px-8 py-4 rounded-2xl font-black uppercase tracking-widest text-xs">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const input = document.getElementById('imageInput');
    const preview = document.getElementById('previewImg');
    const placeholder = document.getElementById('previewPlaceholder');
    const container = document.getElementById('preview');

    input.onchange = evt => {
        const [file] = input.files;
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
            container.classList.remove('border-dashed');
            container.classList.add('border-solid', 'border-indigo-200');
        }
    }
</script>
@endpush
