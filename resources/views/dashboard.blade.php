@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Sales Today -->
    <div class="card p-5 group hover:border-indigo-500 transition-all duration-300">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform duration-300 dark:bg-indigo-500/10">
                <i class="fas fa-coins text-indigo-500"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest leading-none mb-1">Penjualan Hari Ini</p>
                <p class="text-xl font-extrabold text-slate-900 dark:text-white leading-tight">Rp {{ number_format($todaySales,0,',','.') }}</p>
            </div>
        </div>
        <div class="mt-4 flex items-center gap-2 text-[11px] font-bold">
            <span class="text-emerald-500 flex items-center gap-1"><i class="fas fa-arrow-up"></i> 12%</span>
            <span class="text-slate-400 font-medium whitespace-nowrap">dibanding kemarin</span>
        </div>
    </div>

    <!-- Transactions Today -->
    <div class="card p-5 group hover:border-indigo-500 transition-all duration-300">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform duration-300 dark:bg-emerald-500/10">
                <i class="fas fa-shopping-cart text-emerald-500"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest leading-none mb-1">Transaksi Hari Ini</p>
                <p class="text-xl font-extrabold text-slate-900 dark:text-white leading-tight">{{ $todayTransactions }}</p>
            </div>
        </div>
        <div class="mt-4 flex items-center gap-2 text-[11px] font-bold">
            <span class="text-slate-400 font-medium whitespace-nowrap">Volume transaksi aktif</span>
        </div>
    </div>

    <!-- Total Products -->
    <div class="card p-5 group hover:border-indigo-500 transition-all duration-300">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform duration-300 dark:bg-blue-500/10">
                <i class="fas fa-boxes text-blue-500"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest leading-none mb-1">Total SKU Produk</p>
                <p class="text-xl font-extrabold text-slate-900 dark:text-white leading-tight">{{ $totalProducts }}</p>
            </div>
        </div>
        <div class="mt-4 flex items-center gap-2 text-[11px] font-bold">
            <a href="{{ route('products.index') }}" class="text-indigo-500 hover:text-indigo-600 transition-colors">Kelola Inventori <i class="fas fa-arrow-right ml-1"></i></a>
        </div>
    </div>

    <!-- Low Stock Alert -->
    <div class="card p-5 group hover:border-red-500 transition-all duration-300 border-l-4 border-l-red-500">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform duration-300 dark:bg-red-500/10">
                <i class="fas fa-exclamation-triangle text-red-500"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest leading-none mb-1">Stok Menipis</p>
                <p class="text-xl font-extrabold text-slate-900 dark:text-white leading-tight">{{ $lowStock }}</p>
            </div>
        </div>
        <div class="mt-4 flex items-center gap-2 text-[11px] font-bold">
            <span class="text-red-500 font-medium">Butuh restok segera!</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Sales Chart -->
    <div class="lg:col-span-2 card">
        <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fas fa-chart-line text-indigo-500"></i>
                Grafik Penjualan 7 Hari
            </h3>
            <div class="flex items-center gap-2">
                <span class="flex items-center gap-1.5 text-xs text-slate-500 font-medium bg-slate-100 px-3 py-1 rounded-full dark:bg-slate-700">
                    <span class="w-2 h-2 rounded-full bg-indigo-500"></span> Penjualan
                </span>
            </div>
        </div>
        <div class="p-6">
            <canvas id="salesChart" height="280"></canvas>
        </div>
    </div>

    <!-- Top Products -->
    <div class="card">
        <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700">
            <h3 class="font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fas fa-fire text-amber-500"></i>
                Produk Terlaris
            </h3>
        </div>
        <div class="p-4 space-y-1">
            @forelse($topProducts as $i => $item)
            <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors group">
                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs font-bold dark:bg-indigo-500/10 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                    {{ $i + 1 }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-slate-800 dark:text-slate-200 truncate">{{ $item->product_name }}</p>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Fast Moving</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-black text-indigo-600">{{ $item->total_sold }}</p>
                    <p class="text-[10px] text-slate-400 font-bold">Terjual</p>
                </div>
            </div>
            @empty
            <div class="py-12 flex flex-col items-center justify-center text-slate-400">
                <i class="fas fa-shopping-basket text-4xl mb-4 opacity-20"></i>
                <p class="text-sm font-medium">Belum ada data penjualan</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Recent Transactions -->
<div class="card">
    <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
        <h3 class="font-bold text-slate-900 dark:text-white flex items-center gap-2">
            <i class="fas fa-receipt text-emerald-500"></i>
            Transaksi Terbaru
        </h3>
        <a href="{{ route('transactions.index') }}" class="text-xs font-bold text-indigo-500 hover:text-indigo-600 flex items-center gap-1">
            Lihat Semua <i class="fas fa-chevron-right text-[10px]"></i>
        </a>
    </div>
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 dark:bg-slate-900/40">
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700">Invoice No.</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700">Nama Kasir</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700 text-right">Total Transaksi</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700 text-center">Metode</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700 text-center">Status</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                @forelse($recentTransactions as $trx)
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
                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $trx->user->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <span class="text-sm font-black text-slate-900 dark:text-white">Rp {{ number_format($trx->total_amount,0,',','.') }}</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex px-2.5 py-1 text-[10px] font-black uppercase tracking-wider rounded-md bg-indigo-50 text-indigo-600 dark:bg-indigo-500/10">
                            {{ $trx->payment_method }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($trx->status === 'completed')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[10px] font-black uppercase tracking-wider rounded-md bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10">
                                <span class="w-1 h-1 rounded-full bg-emerald-500"></span> Selesai
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[10px] font-black uppercase tracking-wider rounded-md bg-amber-50 text-amber-600 dark:bg-amber-500/10">
                                <span class="w-1 h-1 rounded-full bg-amber-500"></span> Pending
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xs font-semibold text-slate-400">{{ $trx->created_at->diffForHumans() }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-inbox text-4xl mb-4 opacity-20"></i>
                            <p class="text-sm font-semibold italic">Belum ada transaksi terkini</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const isDark = document.documentElement.classList.contains('dark');
    const gridColor = isDark ? '#334155' : '#f1f5f9';
    const textColor = isDark ? '#94a3b8' : '#64748b';

    const ctx = document.getElementById('salesChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(99, 102, 241, 0.2)');
    gradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($labelsChart),
            datasets: [{
                label: 'Penjualan (Rp)',
                data: @json($salesChart),
                borderColor: '#6366f1',
                backgroundColor: gradient,
                borderWidth: 4,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#6366f1',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8,
                tension: 0.4,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { display: false },
                tooltip: {
                    backgroundColor: isDark ? '#1e293b' : '#ffffff',
                    titleColor: isDark ? '#ffffff' : '#0f172a',
                    bodyColor: isDark ? '#cbd5e1' : '#475569',
                    borderColor: isDark ? '#334155' : '#e2e8f0',
                    borderWidth: 1,
                    padding: 12,
                    boxPadding: 4,
                    usePointStyle: true,
                    callbacks: {
                        label: function(context) {
                            return ' ' + context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: gridColor, drawBorder: false },
                    ticks: { 
                        color: textColor,
                        font: { size: 10, weight: '600' },
                        callback: v => 'Rp ' + (v / 1000) + 'k'
                    }
                },
                x: { 
                    grid: { display: false },
                    ticks: { 
                        color: textColor,
                        font: { size: 10, weight: '600' }
                    }
                }
            }
        }
    });
});
</script>
@endpush
