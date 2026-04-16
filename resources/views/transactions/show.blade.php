@extends('layouts.app')
@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('header')
<div class="flex items-center gap-4">
    <a href="{{ route('transactions.index') }}" class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 transition-all dark:bg-slate-800 dark:border-slate-700 active:scale-95">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-xl font-black text-slate-900 dark:text-white leading-none">Invoice #{{ $transaction->invoice_number }}</h1>
        <p class="text-[10px] font-bold text-slate-400 uppercase mt-1 tracking-widest">Detail lengkap riwayat transaksi</p>
    </div>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 max-w-5xl">
    <!-- Main Detail -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Summary Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="card p-4 bg-slate-50/50 dark:bg-slate-800/40 border-dashed">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Kasir</p>
                <p class="text-sm font-bold text-slate-800 dark:text-white truncate">{{ $transaction->user->name }}</p>
            </div>
            <div class="card p-4 bg-slate-50/50 dark:bg-slate-800/40 border-dashed">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Tanggal</p>
                <p class="text-sm font-bold text-slate-800 dark:text-white whitespace-nowrap">{{ $transaction->created_at->format('d M Y') }}</p>
            </div>
            <div class="card p-4 bg-slate-50/50 dark:bg-slate-800/40 border-dashed text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-2">Metode</p>
                <span class="inline-flex px-2 py-0.5 rounded bg-indigo-50 text-indigo-600 font-black text-[10px] uppercase dark:bg-indigo-500/10">{{ $transaction->payment_method }}</span>
            </div>
            <div class="card p-4 bg-slate-50/50 dark:bg-slate-800/40 border-dashed text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-2">Status</p>
                <span class="inline-flex px-2 py-0.5 rounded bg-emerald-50 text-emerald-600 font-black text-[10px] uppercase dark:bg-emerald-500/10">Lunas</span>
            </div>
        </div>

        <!-- Items Table -->
        <div class="card overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700">
                <h3 class="font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fas fa-list text-indigo-500"></i>
                    Rincian Item
                </h3>
            </div>
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 dark:bg-slate-900/40 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                            <th class="px-6 py-4 border-b border-slate-100 dark:border-slate-700">Nama Produk</th>
                            <th class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 text-right">Harga</th>
                            <th class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 text-center">Qty</th>
                            <th class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                        @foreach($transaction->details as $detail)
                        <tr>
                            <td class="px-6 py-4">
                                <span class="text-sm font-bold text-slate-800 dark:text-white">{{ $detail->product_name }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="text-sm font-medium text-slate-500">Rp{{ number_format($detail->price,0,',','.') }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-sm font-black text-slate-900 dark:text-white">{{ $detail->quantity }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="text-sm font-black text-indigo-600 dark:text-indigo-400">Rp{{ number_format($detail->subtotal,0,',','.') }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Payment Summary -->
    <div class="space-y-6">
        <div class="card p-6 bg-white dark:bg-slate-800 shadow-xl border-indigo-100 dark:border-slate-700">
            <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">Ringkasan Pembayaran</h3>
            
            <div class="space-y-3 pb-6 border-b border-slate-100 dark:border-slate-700">
                <div class="flex justify-between items-center text-sm font-bold text-slate-500">
                    <span>Subtotal</span>
                    <span class="text-slate-800 dark:text-white">Rp{{ number_format($transaction->subtotal,0,',','.') }}</span>
                </div>
                <div class="flex justify-between items-center text-sm font-bold text-slate-500">
                    <span>Pajak (PPN 11%)</span>
                    <span class="text-slate-800 dark:text-white">Rp{{ number_format($transaction->tax,0,',','.') }}</span>
                </div>
            </div>
            
            <div class="py-6 space-y-4">
                <div class="flex justify-between items-end">
                    <span class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-widest">Total Akhir</span>
                    <span class="text-2xl font-black text-indigo-600 dark:text-indigo-400 leading-none">Rp{{ number_format($transaction->total_amount,0,',','.') }}</span>
                </div>

                @if($transaction->payment_method === 'cash')
                <div class="p-4 bg-slate-50 rounded-xl space-y-2 dark:bg-slate-900/50">
                    <div class="flex justify-between text-xs font-bold text-slate-400 uppercase">
                        <span>Diterima</span>
                        <span>Rp{{ number_format($transaction->paid_amount,0,',','.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm font-black text-emerald-600 uppercase tracking-wide pt-1 border-t border-slate-200 dark:border-slate-800">
                        <span>Kembalian</span>
                        <span>Rp{{ number_format($transaction->change_amount,0,',','.') }}</span>
                    </div>
                </div>
                @endif
            </div>

            <div class="flex flex-col gap-3">
                <a href="{{ route('transactions.receipt', $transaction) }}" target="_blank" class="w-full py-4 rounded-2xl bg-indigo-600 text-white font-black uppercase tracking-widest shadow-xl shadow-indigo-600/30 hover:bg-indigo-700 hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-print"></i> Cetak Struk
                </a>
                <a href="{{ route('transactions.index') }}" class="w-full py-3.5 rounded-2xl border-2 border-slate-100 text-slate-400 font-bold text-xs uppercase tracking-widest hover:bg-slate-50 hover:text-slate-600 transition-all text-center dark:border-slate-700">
                    Tutup Detail
                </a>
            </div>
        </div>
        
        <!-- Quick Help -->
        <div class="p-6 rounded-3xl bg-indigo-50 border border-indigo-100 dark:bg-indigo-500/5 dark:border-indigo-500/10">
            <h4 class="text-xs font-black text-indigo-600 dark:text-indigo-400 uppercase tracking-widest flex items-center gap-2 mb-2">
                <i class="fas fa-question-circle"></i> Butuh bantuan?
            </h4>
            <p class="text-[11px] font-medium text-indigo-900/60 dark:text-indigo-300/40 leading-relaxed">
                Jika terdapat kesalahan data pada invoice ini, silakan hubungi administrator sistem Kasira untuk melakukan koreksi atau pembatalan.
            </p>
        </div>
    </div>
</div>
@endsection
