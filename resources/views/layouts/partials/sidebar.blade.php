<aside 
    class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-300 transition-transform duration-300 transform lg:translate-x-0 lg:static lg:inset-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>
    <!-- Branding -->
    <div class="flex items-center justify-between h-16 px-6 bg-slate-950/50 border-b border-slate-800">
        <div class="flex items-center gap-3">
            <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-500 text-white shadow-lg shadow-indigo-500/20">
                <i class="fas fa-cash-register text-xs"></i>
            </div>
            <span class="text-xl font-bold tracking-tight text-white">Kasira<span class="text-indigo-400">.</span></span>
        </div>
        <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto custom-scrollbar">
        <div class="px-3 mb-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Menu Utama</div>
        
        <a href="{{ route('dashboard') }}" 
           class="flex items-center gap-3 px-3 py-2 rounded-lg transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800 hover:text-white' }}">
            <i class="fas fa-chart-pie w-5"></i>
            <span class="text-sm font-medium">Dashboard</span>
        </a>

        <a href="{{ route('pos.index') }}" 
           class="flex items-center gap-3 px-3 py-2 rounded-lg transition-all duration-200 {{ request()->routeIs('pos.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800 hover:text-white' }}">
            <i class="fas fa-cash-register w-5"></i>
            <span class="text-sm font-medium">Kasir (POS)</span>
        </a>

        <a href="{{ route('transactions.index') }}" 
           class="flex items-center gap-3 px-3 py-2 rounded-lg transition-all duration-200 {{ request()->routeIs('transactions.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800 hover:text-white' }}">
            <i class="fas fa-receipt w-5"></i>
            <span class="text-sm font-medium">Riwayat Transaksi</span>
        </a>

        <div class="pt-6 px-3 mb-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Manajemen</div>

        <a href="{{ route('products.index') }}" 
           class="flex items-center gap-3 px-3 py-2 rounded-lg transition-all duration-200 {{ request()->routeIs('products.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800 hover:text-white' }}">
            <i class="fas fa-box-open w-5"></i>
            <span class="text-sm font-medium">Manajamen Produk</span>
        </a>

        <a href="{{ route('categories.index') }}" 
           class="flex items-center gap-3 px-3 py-2 rounded-lg transition-all duration-200 {{ request()->routeIs('categories.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800 hover:text-white' }}">
            <i class="fas fa-tags w-5"></i>
            <span class="text-sm font-medium">Kategori Produk</span>
        </a>
    </nav>

    <!-- Sidebar Footer -->
    <div class="p-4 border-t border-slate-800 bg-slate-950/20">
        <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-800/50">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-lg shadow-lg">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-slate-500 truncate">{{ ucfirst(auth()->user()->role) }}</p>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" class="flex items-center justify-center w-full gap-2 px-4 py-2 text-sm font-semibold text-red-400 hover:text-red-300 hover:bg-red-400/10 rounded-lg transition-all duration-200">
                <i class="fas fa-sign-out-alt"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
