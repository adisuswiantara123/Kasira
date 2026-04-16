<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Masuk ke Kasira POS</title>
    
    <!-- Theme Script -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-slate-50 dark:bg-slate-950 font-sans antialiased min-h-screen flex items-center justify-center p-4 relative overflow-hidden transition-colors duration-500"
    x-data="{ darkMode: document.documentElement.classList.contains('dark') }">
    
    <!-- Decorative Elements -->
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl dark:bg-indigo-500/5"></div>
    <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl dark:bg-purple-500/5"></div>

    <div class="w-full max-w-md relative z-10 animate-in fade-in zoom-in duration-700">
        
        <!-- Brand -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-indigo-600 text-white shadow-2xl shadow-indigo-600/30 mb-4 transition-transform hover:scale-110 duration-300">
                <i class="fas fa-cash-register text-2xl"></i>
            </div>
            <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">Kasira<span class="text-indigo-600">.</span></h1>
            <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mt-1">Sistem POS Cerdas & Modern</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2rem] shadow-2xl shadow-slate-200/50 dark:shadow-none p-10">
            <div class="mb-8">
                <h2 class="text-xl font-extrabold text-slate-900 dark:text-white leading-tight">Selamat Datang Kembali!</h2>
                <p class="text-sm font-medium text-slate-500 mt-1">Silakan masuk untuk mengelola bisnis Anda.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                
                @if($errors->any())
                <div class="p-4 rounded-xl bg-red-50 border border-red-100 flex items-center gap-3 text-red-600 dark:bg-red-500/10 dark:border-red-500/20">
                    <i class="fas fa-exclamation-circle"></i>
                    <span class="text-xs font-bold uppercase tracking-wider">Email atau password salah</span>
                </div>
                @endif

                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Alamat Email</label>
                    <div class="relative group">
                        <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-500 transition-colors"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-100 rounded-xl text-sm font-semibold focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white transition-all dark:bg-slate-800 dark:border-slate-700 dark:text-white"
                            placeholder="nama@perusahaan.com">
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between items-center px-1">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Kata Sandi</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[11px] font-black text-indigo-600 hover:text-indigo-700 uppercase tracking-widest">Lupa?</a>
                        @endif
                    </div>
                    <div class="relative group">
                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-500 transition-colors"></i>
                        <input type="password" name="password" required
                            class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-100 rounded-xl text-sm font-semibold focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white transition-all dark:bg-slate-800 dark:border-slate-700 dark:text-white"
                            placeholder="••••••••">
                    </div>
                </div>

                <div class="flex items-center">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}
                            class="w-4 h-4 rounded text-indigo-600 border-slate-300 focus:ring-indigo-500 dark:bg-slate-800 dark:border-slate-700">
                        <span class="text-xs font-bold text-slate-500 group-hover:text-slate-700 transition-colors uppercase tracking-widest">Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-4 rounded-2xl bg-indigo-600 text-white font-black uppercase tracking-widest shadow-xl shadow-indigo-600/30 hover:bg-indigo-700 hover:scale-[1.02] active:scale-[0.98] transition-all">
                    Masuk Sekarang <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </form>
        </div>

        <div class="text-center mt-8">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">
                Belum punya akses? <a href="#" class="text-indigo-600 hover:text-indigo-700">Hubungi Admin</a>
            </p>
        </div>
    </div>

    <!-- Theme Switcher (Absolute positioned) -->
    <div class="fixed bottom-6 right-6">
        <button @click="darkMode = !darkMode; if(darkMode) { document.documentElement.classList.add('dark'); localStorage.setItem('theme', 'dark'); } else { document.documentElement.classList.remove('dark'); localStorage.setItem('theme', 'light'); }" 
            class="w-12 h-12 rounded-2xl bg-white dark:bg-slate-800 shadow-xl border border-slate-100 dark:border-slate-700 flex items-center justify-center text-slate-500 hover:scale-110 active:scale-95 transition-all">
            <i :class="darkMode ? 'fas fa-sun' : 'fas fa-moon'"></i>
        </button>
    </div>
</body>
</html>
