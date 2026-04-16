@php
    use App\Models\Product;
    try {
        $lowStockItems = Product::where('stock', '>', 0)->where('stock', '<=', 10)->orderBy('stock')->take(8)->get();
        $notifCount = $lowStockItems->count();
    } catch (Exception $e) {
        $lowStockItems = collect([]);
        $notifCount = 0;
    }
@endphp

<header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-40 px-4 flex items-center justify-between dark:bg-slate-800 dark:border-slate-700 transition-colors duration-300">

    <!-- Left: Mobile menu + Page title -->
    <div class="flex items-center gap-4">
        <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
            <i class="fas fa-bars"></i>
        </button>
        <div>
            <h1 class="text-lg font-bold text-slate-900 dark:text-white leading-none">@yield('page-title', 'Dashboard')</h1>
            <nav class="flex text-xs font-medium text-slate-500 dark:text-slate-400 mt-1" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1">
                    <li>Kasira</li>
                    <li class="flex items-center gap-1">
                        <i class="fas fa-chevron-right text-[10px]"></i>
                        @yield('page-title', 'Dashboard')
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Right: Search, Dark Mode, Notif -->
    <div class="flex items-center gap-2 sm:gap-3">

        <!-- Search Bar (Desktop) -->
        <div class="hidden md:flex relative group">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-500 transition-colors"></i>
            <input type="text" placeholder="Cari..."
                class="pl-10 pr-4 py-2 bg-slate-100 border-none rounded-xl text-sm w-56 focus:ring-2 focus:ring-indigo-500/20 focus:bg-white transition-all dark:bg-slate-900 dark:text-slate-200 dark:focus:bg-slate-800">
        </div>

        <!-- Dark Mode Toggle -->
        <button @click="toggleDark()"
            class="p-2.5 rounded-xl text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all active:scale-95"
            :title="darkMode ? 'Light Mode' : 'Dark Mode'">
            <template x-if="!darkMode"><i class="fas fa-moon"></i></template>
            <template x-if="darkMode"><i class="fas fa-sun text-amber-400"></i></template>
        </button>

        <!-- Date & Time -->
        <div class="hidden sm:flex flex-col items-end">
            <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ now()->format('d M Y') }}</span>
            <span class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">{{ now()->format('H:i') }}</span>
        </div>

        <div class="h-8 w-px bg-slate-200 dark:bg-slate-700 mx-1"></div>

        <!-- Notification Bell — functional low-stock alerts -->
        <div x-data="{ open: false }" class="relative" @click.outside="open = false">
            <button @click="open = !open"
                class="p-2 relative rounded-xl text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                <i class="fas fa-bell"></i>
                @if($notifCount > 0)
                <span class="absolute top-1.5 right-1.5 min-w-[16px] h-4 px-1 bg-red-500 border-2 border-white dark:border-slate-800 rounded-full text-white text-[9px] font-black flex items-center justify-center leading-none">
                    {{ $notifCount }}
                </span>
                @endif
            </button>

            <!-- Dropdown -->
            <div x-show="open"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                x-cloak
                class="notif-dropdown">

                <!-- Dropdown Header -->
                <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100 dark:border-slate-700">
                    <div>
                        <p class="text-xs font-black text-slate-800 dark:text-white">Notifikasi</p>
                        <p class="text-[10px] text-slate-400 font-semibold mt-0.5">Peringatan stok rendah</p>
                    </div>
                    @if($notifCount > 0)
                    <span class="px-2 py-0.5 bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-400 text-[10px] font-black rounded-full uppercase tracking-wider">
                        {{ $notifCount }} item
                    </span>
                    @endif
                </div>

                <!-- Notification Items -->
                @if($notifCount > 0)
                    @foreach($lowStockItems as $item)
                    <a href="{{ route('products.edit', $item) }}" class="notif-item" @click="open=false">
                        <!-- Stock indicator -->
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 text-sm"
                            style="{{ $item->stock <= 3 ? 'background:#fef2f2;color:#ef4444;' : ($item->stock <= 7 ? 'background:#fffbeb;color:#d97706;' : 'background:#f0fdf4;color:#16a34a;') }}">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-slate-800 dark:text-white truncate">{{ $item->name }}</p>
                            <p class="text-[10px] font-semibold"
                                style="{{ $item->stock <= 3 ? 'color:#ef4444;' : ($item->stock <= 7 ? 'color:#d97706;' : 'color:#16a34a;') }}">
                                Sisa {{ $item->stock }} unit
                            </p>
                        </div>
                        <i class="fas fa-chevron-right text-[10px] text-slate-300 dark:text-slate-600 flex-shrink-0"></i>
                    </a>
                    @endforeach

                    <!-- Footer action -->
                    <a href="{{ route('products.index') }}"
                        class="flex items-center justify-center gap-2 px-4 py-3 text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-500/10 transition-colors"
                        @click="open=false">
                        Kelola Inventori <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                @else
                    <div class="flex flex-col items-center justify-center py-10 px-4 text-center">
                        <i class="fas fa-check-circle text-3xl text-emerald-400 mb-3"></i>
                        <p class="text-sm font-bold text-slate-600 dark:text-slate-300">Semua stok aman</p>
                        <p class="text-xs text-slate-400 mt-1">Tidak ada produk yang hampir habis</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</header>
