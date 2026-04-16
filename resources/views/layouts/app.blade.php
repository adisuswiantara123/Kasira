<!DOCTYPE html>
<html lang="id">
<!-- Dark mode class is applied by inline script before render to prevent FOUC -->
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kasira') - {{ config('app.name', 'Kasira POS') }}</title>
    
    <!-- Dark Mode Init: Apply class BEFORE render to prevent flash -->
    <script>
        (function() {
            var theme = localStorage.getItem('theme');
            if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <style>
        [x-cloak] { display: none !important; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; height: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(100, 116, 139, 0.2); border-radius: 4px; }
        .custom-scrollbar:hover::-webkit-scrollbar-thumb { background: rgba(100, 116, 139, 0.4); }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200 antialiased font-sans transition-colors duration-300" 
    x-data="{ 
        darkMode: document.documentElement.classList.contains('dark'),
        sidebarOpen: false,
        toggleDark() {
            this.darkMode = !this.darkMode;
            if (this.darkMode) {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            }
        }
    }">
    <div class="flex min-h-screen overflow-hidden">
        
        <!-- Sidebar Partial -->
        @include('layouts.partials.sidebar')

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden relative">
            
            <!-- Navbar Partial -->
            @include('layouts.partials.navbar')

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto px-4 py-8 sm:px-6 lg:px-8 custom-scrollbar">
                <div class="max-w-7xl mx-auto">
                    <!-- Main Dynamic Content -->
                    <div class="animate-in fade-in duration-500">
                        @yield('content')
                    </div>
                </div>

                <!-- Toast Notifications - fixed, always on top, pointer-events-auto -->
                <div class="fixed bottom-6 right-6 z-[200] flex flex-col gap-3">
                    @if(session('success'))
                        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-full"
                             class="min-w-[300px] max-w-sm p-4 rounded-2xl bg-white border border-emerald-100 shadow-2xl flex items-center gap-4 animate-slide-in dark:bg-slate-800 dark:border-emerald-500/20 cursor-pointer">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg flex-shrink-0 dark:bg-emerald-500/10">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] font-black uppercase tracking-widest text-emerald-600 mb-0.5">Berhasil</p>
                                <p class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ session('success') }}</p>
                            </div>
                            <button @click="show = false" class="flex-shrink-0 w-7 h-7 flex items-center justify-center rounded-lg text-slate-300 hover:text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"><i class="fas fa-times text-xs"></i></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 8000)" x-show="show" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-full"
                             class="min-w-[300px] max-w-sm p-4 rounded-2xl bg-white border border-red-100 shadow-2xl flex items-center gap-4 animate-slide-in dark:bg-slate-800 dark:border-red-500/20 cursor-pointer">
                            <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center text-lg flex-shrink-0 dark:bg-red-500/10">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] font-black uppercase tracking-widest text-red-600 mb-0.5">Kesalahan</p>
                                <p class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ session('error') }}</p>
                            </div>
                            <button @click="show = false" class="flex-shrink-0 w-7 h-7 flex items-center justify-center rounded-lg text-slate-300 hover:text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"><i class="fas fa-times text-xs"></i></button>
                        </div>
                    @endif
                </div>

                <!-- Footer (Optional) -->
                <footer class="mt-12 py-6 border-t border-slate-200 dark:border-slate-800 flex justify-between items-center text-xs text-slate-400 font-medium">
                    <p>&copy; {{ date('Y') }} Kasira POS. All rights reserved.</p>
                    <div class="flex gap-4">
                        <a href="#" class="hover:text-indigo-500 transition-colors">Bantuan</a>
                        <a href="#" class="hover:text-indigo-500 transition-colors">Kebijakan Privasi</a>
                    </div>
                </footer>
            </main>

            <!-- Sidebar Overlay (Mobile Only) -->
            <div x-show="sidebarOpen" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="sidebarOpen = false"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 lg:hidden"
                 x-cloak></div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
