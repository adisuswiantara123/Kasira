@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')

@section('header')
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl dark:bg-emerald-500/10">
            <i class="fas fa-receipt"></i>
        </div>
        <div>
            <h1 class="text-xl font-black text-slate-900 dark:text-white leading-none">Log Transaksi</h1>
            <p class="text-xs font-bold text-slate-400 uppercase mt-1 tracking-widest">Pantau semua aktivitas penjualan Kasira</p>
        </div>
    </div>
    <div class="flex items-center gap-2">
        <button class="btn bg-white border border-slate-200 text-slate-600 px-4 py-2.5 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-slate-50 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300">
            <i class="fas fa-file-export mr-2 text-indigo-500"></i> Ekspor Laporan
        </button>
    </div>
</div>
@endsection

@section('content')
<!-- Filter Section -->
<div class="card p-4 mb-6 bg-slate-50/50 dark:bg-slate-800/50 border-dashed">
    <form method="GET" class="flex flex-wrap gap-4">
        <div class="w-full md:w-48 space-y-1">
            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Tanggal</label>
            <input type="date" name="date" value="{{ request('date') }}" 
                class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all dark:bg-slate-900 dark:border-slate-700 dark:text-white">
        </div>
        <div class="w-full md:w-48 space-y-1">
            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Metode Bayar</label>
            <select name="payment_method" 
                class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all dark:bg-slate-900 dark:border-slate-700 dark:text-white appearance-none cursor-pointer">
                <option value="">Semua Metode</option>
                <option value="cash" {{ request('payment_method')==='cash'?'selected':'' }}>Tunai (Cash)</option>
                <option value="card" {{ request('payment_method')==='card'?'selected':'' }}>Kartu Kredit/Debit</option>
                <option value="qris" {{ request('payment_method')==='qris'?'selected':'' }}>QRIS / E-Wallet</option>
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="btn btn-primary px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-indigo-600/20 active:scale-95 transition-all">
                Cari Transaksi
            </button>
            @if(request()->anyFilled(['date', 'payment_method']))
                <a href="{{ route('transactions.index') }}" class="btn bg-white border border-slate-200 text-slate-400 px-3.5 py-2.5 rounded-xl hover:bg-slate-50 dark:bg-slate-900 dark:border-slate-700">
                    <i class="fas fa-times"></i>
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="card overflow-hidden">
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 dark:bg-slate-900/40">
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700">Invoice</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700 leading-tight">Kasir &<br>Waktu</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700 text-center">Items</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700 text-right">Subtotal</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700 text-right">Tax (11%)</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700 text-right">Total Akhir</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700 text-center">Metode</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700 text-center">Status</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                @forelse($transactions as $trx)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition-colors">
                    <td class="px-6 py-4">
                        <a href="{{ route('transactions.show', $trx) }}" class="text-sm font-black text-indigo-600 hover:underline decoration-2 underline-offset-4">
                            #{{ $trx->invoice_number }}
                        </a>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center text-[10px] font-black text-slate-500">
                                {{ substr($trx->user->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-700 dark:text-slate-300 leading-none">{{ $trx->user->name }}</p>
                                <p class="text-[10px] text-slate-400 mt-1">{{ $trx->created_at->format('d M, H:i') }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex px-2 py-0.5 rounded-md bg-slate-100 text-slate-500 font-bold text-[10px] dark:bg-slate-700 dark:text-slate-400 uppercase tracking-widest">
                            {{ $trx->details->count() }} Pcs
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <span class="text-[13px] font-semibold text-slate-500">Rp{{ number_format($trx->subtotal,0,',','.') }}</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <span class="text-[13px] font-semibold text-slate-400 italic">Rp{{ number_format($trx->tax,0,',','.') }}</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <span class="text-sm font-black text-slate-900 dark:text-white">Rp {{ number_format($trx->total_amount,0,',','.') }}</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex px-2 py-1 text-[10px] font-black uppercase tracking-wider rounded-md bg-indigo-50 text-indigo-600 dark:bg-indigo-500/10">
                            {{ $trx->payment_method }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($trx->status==='completed')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-black uppercase tracking-wider rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 transition-all">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Selesai
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-black uppercase tracking-wider rounded-lg bg-red-50 text-red-600 dark:bg-red-500/10 transition-all">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Batal
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('transactions.receipt', $trx) }}" target="_blank" 
                            class="p-2.5 rounded-xl bg-slate-50 text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 active:scale-90 transition-all dark:bg-slate-900 dark:hover:bg-indigo-500/10">
                            <i class="fas fa-print"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-6 py-20 text-center text-slate-400">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-inbox text-5xl mb-4 opacity-10"></i>
                            <p class="text-sm font-bold italic">Data transaksi tidak ditemukan</p>
                            @if(request()->anyFilled(['date', 'payment_method']))
                                <a href="{{ route('transactions.index') }}" class="text-xs text-indigo-500 font-bold mt-2 hover:underline">Reset pencarian</a>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($transactions->hasPages())
    <div class="px-6 py-6 border-t border-slate-50 dark:border-slate-700 flex items-center justify-between">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
            Halaman {{ $transactions->currentPage() }} dari {{ $transactions->lastPage() }}
        </p>
        <div class="custom-pagination">
            {{ $transactions->appends(request()->query())->links() }}
        </div>
    </div>
    @endif
</div>

<style>
    /* Pagination Overrides */
    .custom-pagination nav svg { height: 1.25rem; width: 1.25rem; }
    .custom-pagination nav > div:first-child { display: none; }
    .custom-pagination nav span[aria-current="page"] > span { @apply bg-indigo-600 border-indigo-600 text-white shadow-lg shadow-indigo-600/20 rounded-lg mx-0.5 px-3 py-1.5 text-xs font-black transition-all; }
    .custom-pagination nav a { @apply border border-slate-200 text-slate-500 hover:border-indigo-600 hover:text-indigo-600 dark:border-slate-700 rounded-lg mx-0.5 px-3 py-1.5 text-xs font-bold transition-all; }
</style>
@endsection
