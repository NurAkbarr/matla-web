<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIAKAD - Dashboard Mahasiswa</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/logo-bulat.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif !important; background-color: #f8fafc; }
        .sidebar-active { background-color: #047857; color: white; } /* emerald-700 */
        .sidebar-active svg { color: white; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="text-slate-800 antialiased" x-data="{ sidebarOpen: false, mobileMenuOpen: false }">

    @php
        $hour = now()->timezone('Asia/Jakarta')->format('H');
        if ($hour >= 5 && $hour < 11) {
            $greeting = 'Selamat Pagi';
        } elseif ($hour >= 11 && $hour < 15) {
            $greeting = 'Selamat Siang';
        } elseif ($hour >= 15 && $hour < 18) {
            $greeting = 'Selamat Sore';
        } else {
            $greeting = 'Selamat Malam';
        }
    @endphp

    <!-- Sidebar -->
    <aside class="fixed inset-y-0 left-0 bg-white shadow-xl w-72 z-50 transform transition-transform duration-300 flex flex-col"
           :class="{'translate-x-0': sidebarOpen, '-translate-x-full lg:translate-x-0': !sidebarOpen}">
        
        <!-- Sidebar Header -->
        <div class="h-[76px] flex items-center px-6 border-b border-slate-100">
            <img src="{{ asset('assets/logo.png') }}" alt="Logo" class="w-10 h-10 object-contain mr-3">
            <div>
                <h1 class="text-lg font-extrabold text-slate-900 leading-tight tracking-tight">Matla Academy</h1>
                <p class="text-[10px] text-slate-500 font-medium">Academic Management</p>
            </div>
            <button @click="sidebarOpen = false" class="ml-auto lg:hidden text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Sidebar Navigation -->
        <div class="flex-1 overflow-y-auto py-5 px-4 space-y-6 no-scrollbar">
            
            <a href="{{ route('backend.mahasiswa.dashboard') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl sidebar-active shadow-lg shadow-emerald-700/20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6m-9 9h6m-6 0v-6"></path></svg>
                <span class="font-bold text-[13px] tracking-wide">Portal Akademik</span>
            </a>

            <div>
                <p class="px-4 text-[10px] font-bold text-slate-400 uppercase tracking-[0.15em] mb-2">Akademik</p>
                <nav class="space-y-1">
                    <a href="{{ route('mahasiswa.profil') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <span class="font-semibold text-[13px]">Biodata</span>
                    </a>
                    <a href="{{ route('mahasiswa.elearning.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="font-semibold text-[13px]">Perkuliahan</span>
                    </a>
                    <a href="{{ route('mahasiswa.assignments.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        <span class="font-semibold text-[13px]">Tugas Saya</span>
                    </a>
                    <a href="{{ route('mahasiswa.ktm') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3z"></path></svg>
                        <span class="font-semibold text-[13px]">KTM Digital</span>
                    </a>
                    <a href="{{ route('backend.mahasiswa.cuti.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="font-semibold text-[13px]">Pengajuan Cuti</span>
                    </a>
                    <a href="{{ route('backend.mahasiswa.pembayaran.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition-colors group">
                        <svg class="w-5 h-5 text-slate-400 group-hover:text-emerald-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-semibold text-[13px]">Pembayaran</span>
                        @if(!empty($billingReminder['has_tunggakan']))
                            <span class="ml-auto inline-flex items-center justify-center px-2 py-0.5 text-[10px] font-bold leading-none text-white {{ $billingReminder['level'] === 'danger' ? 'bg-rose-600' : 'bg-amber-500' }} rounded-full shadow-xs animate-pulse" title="{{ $billingReminder['jumlah_item'] }} tagihan belum diselesaikan">
                                {{ $billingReminder['jumlah_item'] }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('mahasiswa.khs.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span class="font-semibold text-[13px]">Kartu Hasil Studi</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Sidebar Footer / Profile -->
        <div class="p-4 border-t border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ Auth::user()->foto_profil ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name) }}" class="w-10 h-10 rounded-xl border border-slate-200 shadow-sm object-cover" alt="Profile">
                <div>
                    <p class="text-[13px] font-bold text-slate-900 leading-tight">{{ Auth::user()->name }}</p>
                    <p class="text-[11px] text-slate-500 font-medium">{{ Auth::user()->education['program_studi'] ?? 'Teknik Informatika' }}</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Keluar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </button>
            </form>
        </div>
    </aside>

    <!-- Overlay for mobile -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity class="fixed inset-0 bg-slate-900/50 z-40 lg:hidden" style="display: none;"></div>

    <!-- Main Content -->
    <div class="lg:ml-72 min-h-screen flex flex-col transition-all duration-300">
        
        <!-- Top Navbar -->
        <header class="h-[76px] bg-white border-b border-slate-100 flex items-center justify-between px-6 lg:px-8 sticky top-0 z-30">
            <div class="flex items-center gap-4">
                <!-- Hamburger for mobile -->
                <button @click="sidebarOpen = true" class="lg:hidden p-1.5 -ml-1 text-slate-500 hover:text-slate-700 hover:bg-slate-100 rounded-lg transition-colors focus:outline-none" aria-label="Buka Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <h2 class="text-xl font-bold text-slate-800 tracking-tight">Dashboard</h2>
            </div>
            
            <div class="flex items-center gap-4 lg:gap-6">
                <!-- Theme toggle -->
                <button class="text-slate-400 hover:text-emerald-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                </button>
                
                <!-- Notifications Dropdown -->
                <div class="relative" x-data="{ notifOpen: false }">
                    <button @click="notifOpen = !notifOpen" @click.away="notifOpen = false" class="text-slate-400 hover:text-emerald-700 transition-colors relative p-1.5 rounded-lg hover:bg-slate-50 focus:outline-none" title="Notifikasi Akademik">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        @if(!empty($billingReminder['has_tunggakan']))
                            <span class="absolute top-1 right-1 flex h-2.5 w-2.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full {{ $billingReminder['level'] === 'danger' ? 'bg-rose-400' : 'bg-amber-400' }} opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 {{ $billingReminder['level'] === 'danger' ? 'bg-rose-500' : 'bg-amber-500' }} border-2 border-white"></span>
                            </span>
                        @endif
                    </button>

                    <!-- Notification Dropdown Panel -->
                    <div x-show="notifOpen" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                         class="absolute right-0 mt-3 w-80 sm:w-96 bg-white rounded-2xl shadow-xl border border-slate-100 py-3 z-50 text-left" style="display: none;">
                        
                        <div class="px-4 pb-3 border-b border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <h4 class="font-bold text-slate-800 text-sm">Notifikasi</h4>
                                @if(!empty($billingReminder['has_tunggakan']))
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded-full {{ $billingReminder['level'] === 'danger' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                        {{ $billingReminder['jumlah_item'] }} Baru
                                    </span>
                                @endif
                            </div>
                            <a href="{{ route('backend.mahasiswa.pembayaran.index') }}" class="text-[11px] font-semibold text-emerald-600 hover:text-emerald-700">Lihat Pembayaran</a>
                        </div>

                        <div class="max-h-80 overflow-y-auto divide-y divide-slate-50 no-scrollbar">
                            @if(!empty($billingReminder['has_tunggakan']))
                                <a href="{{ route('backend.mahasiswa.pembayaran.index') }}" class="block p-4 hover:bg-slate-50/80 transition-colors group">
                                    <div class="flex items-start gap-3">
                                        <div class="shrink-0 p-2.5 rounded-xl {{ $billingReminder['level'] === 'danger' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between gap-1 mb-0.5">
                                                <p class="text-xs font-bold text-slate-900 group-hover:text-emerald-700 transition-colors truncate">Tagihan Akademik Belum Lunas</p>
                                                <span class="text-[9.5px] font-bold uppercase tracking-wider {{ $billingReminder['level'] === 'danger' ? 'text-rose-600' : 'text-amber-600' }}">Penting</span>
                                            </div>
                                            <p class="text-[11.5px] text-slate-600 leading-snug line-clamp-2">
                                                Terdapat {{ $billingReminder['jumlah_item'] }} tagihan aktif (<span class="font-medium text-slate-800">{{ $billingReminder['daftar_nama_string'] }}</span>) total <strong class="text-slate-900">{{ $billingReminder['total_nominal_formatted'] }}</strong>.
                                            </p>
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 mt-2 group-hover:underline">
                                                Bayar Sekarang →
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            @else
                                <div class="p-6 text-center">
                                    <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <p class="text-xs font-bold text-slate-800">Semua Tagihan Lunas</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Tidak ada tunggakan atau tagihan tertunda saat ini.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Profile Dropdown -->
                <div class="relative pl-4 lg:pl-6 border-l border-slate-200" x-data="{ profileOpen: false }">
                    <button @click="profileOpen = !profileOpen" @click.away="profileOpen = false" class="flex items-center gap-3 text-left focus:outline-none group">
                        <div class="text-right hidden sm:block group-hover:opacity-80 transition-opacity">
                            <p class="text-[13px] font-bold text-slate-800">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] text-slate-500 font-medium">{{ now()->format('l, d F Y') }}</p>
                        </div>
                        <img src="{{ Auth::user()->foto_profil ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name) }}" class="w-9 h-9 rounded-full border-2 border-white shadow-sm object-cover ring-2 ring-transparent group-hover:ring-emerald-500 transition-all" alt="Profile">
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="profileOpen" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                         class="absolute right-0 mt-3 w-64 bg-white rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.1)] border border-slate-100 py-4 z-50" style="display: none;">
                        
                        <div class="px-5 pb-4 border-b border-slate-100 mb-2">
                            <p class="text-[10px] font-bold tracking-widest text-emerald-600 uppercase mb-2">Profil Singkat</p>
                            <h4 class="font-bold text-slate-800 text-sm truncate">{{ Auth::user()->name }}</h4>
                            <p class="text-xs text-slate-500 mt-0.5">{{ Auth::user()->nim ?? 'NIM Belum Diatur' }}</p>
                            <div class="flex items-center gap-2 mt-3">
                                <span class="px-2 py-1 bg-slate-100 text-slate-600 rounded-md text-[10px] font-bold">{{ Auth::user()->education['program_studi'] ?? 'Prodi' }}</span>
                                <span class="px-2 py-1 bg-emerald-50 text-emerald-600 rounded-md text-[10px] font-bold">SMT {{ Auth::user()->semester ?? 1 }}</span>
                            </div>
                        </div>

                        <a href="{{ route('mahasiswa.profil') }}" class="flex items-center px-5 py-2.5 text-sm text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 transition-colors">
                            <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            Lihat Biodata Lengkap
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="block mt-1 border-t border-slate-100 pt-1">
                            @csrf
                            <button type="submit" class="w-full flex items-center px-5 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors text-left">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                Keluar Aplikasi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 p-6 pb-24 lg:p-8">
            <div class="max-w-7xl mx-auto">
                
                <!-- Top Green Header & Stats Section -->
                <div class="bg-emerald-700 text-white rounded-[2rem] p-8 lg:p-10 mb-8 relative shadow-xl shadow-emerald-900/10 overflow-hidden">
                    
                    <!-- Aesthetic Background Elements -->
                    <div class="absolute inset-0 pointer-events-none opacity-[0.15]">
                        <svg class="absolute -top-24 -right-10 w-96 h-96 text-white transform rotate-12" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M 20 100 C 60 20, 140 20, 180 100 C 140 180, 60 180, 20 100 Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            <path d="M 40 100 C 70 50, 130 50, 160 100 C 130 150, 70 150, 40 100 Z" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-dasharray="4 4" />
                            <path d="M 60 100 C 80 70, 120 70, 140 100 C 120 130, 80 130, 60 100 Z" stroke="currentColor" stroke-width="0.5" stroke-linecap="round" />
                            <circle cx="180" cy="100" r="3" fill="currentColor" />
                            <circle cx="20" cy="100" r="3" fill="currentColor" />
                        </svg>
                        <svg class="absolute -bottom-20 -left-20 w-80 h-80 text-white transform -rotate-12" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M -20 150 Q 80 100 180 150 T 380 150" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/>
                            <path d="M -20 170 Q 80 120 180 170 T 380 170" stroke="currentColor" stroke-width="1" stroke-linecap="round" fill="none" stroke-dasharray="6 6"/>
                            <circle cx="180" cy="150" r="2" fill="currentColor" />
                        </svg>
                        <svg class="absolute top-1/2 left-1/3 w-32 h-32 text-white transform -translate-y-1/2 opacity-50" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M 10 50 Q 30 30 50 50 T 90 50" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" fill="none"/>
                        </svg>
                    </div>

                    <!-- Relative wrapper to keep content above background -->
                    <div class="relative z-10">
                        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 mb-10">
                            <div class="max-w-2xl">
                                <p class="text-xs uppercase tracking-[0.35em] text-emerald-200 font-bold mb-3">{{ Auth::user()->name }}</p>
                                <h1 class="text-3xl md:text-4xl font-bold tracking-tight mb-2">{{ $greeting }}!</h1>
                                <p class="text-emerald-100 text-sm opacity-90">Semoga harimu menyenangkan! Berikut adalah ringkasan akademik kamu hari ini.</p>
                            </div>
                            <div class="flex gap-4">
                                <div class="rounded-2xl border border-white/20 bg-white/10 p-4 min-w-[120px] text-center backdrop-blur-sm">
                                    <p class="text-[10px] uppercase tracking-[0.2em] text-emerald-100 font-bold mb-1">Semester</p>
                                    @php $smt = Auth::user()->semester ?: 1; @endphp
                                    <p class="text-lg font-bold">{{ $smt % 2 == 0 ? 'Genap' : 'Ganjil' }} ({{ $smt }})<br><span class="text-sm font-medium opacity-80">{{ now()->format('Y') }}/{{ now()->addYear()->format('Y') }}</span></p>
                                </div>
                                <div class="rounded-2xl border border-white/20 bg-white/10 p-4 min-w-[120px] text-center backdrop-blur-sm">
                                    <p class="text-[10px] uppercase tracking-[0.2em] text-emerald-100 font-bold mb-1">Status</p>
                                    <p class="text-lg font-bold mt-2 uppercase tracking-wide">{{ Auth::user()->status ?? 'Aktif' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- 4 Stat Cards overlaying slightly -->
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-5">
                        <div class="rounded-[1.5rem] bg-emerald-600 border border-emerald-500/50 p-6 shadow-inner text-white">
                            <p class="text-[11px] uppercase tracking-[0.2em] font-bold text-emerald-100 mb-4">IPK Terakhir</p>
                            <h3 class="text-4xl font-bold mb-1">0.00</h3>
                            <p class="text-[11px] text-emerald-200 uppercase tracking-widest">Skala 4.00</p>
                        </div>
                        <div class="rounded-[1.5rem] bg-white p-6 shadow-md border border-slate-100 text-slate-800">
                            <p class="text-[11px] uppercase tracking-[0.2em] font-bold text-slate-400 mb-4">Total Kelas</p>
                            <h3 class="text-4xl font-bold mb-1">{{ $totalMataKuliah ?? 0 }}</h3>
                            <p class="text-[11px] text-slate-500 uppercase tracking-widest">Sedang Diikuti</p>
                        </div>
                        <div class="rounded-[1.5rem] bg-white p-6 shadow-md border border-slate-100 text-slate-800">
                            <p class="text-[11px] uppercase tracking-[0.2em] font-bold text-slate-400 mb-4">Jadwal Hari Ini</p>
                            <h3 class="text-4xl font-bold mb-1">-</h3>
                            <p class="text-[11px] text-slate-500 uppercase tracking-widest">Belum ada jadwal</p>
                        </div>
                        <div class="rounded-[1.5rem] bg-white p-6 shadow-md border border-slate-100 text-slate-800">
                            <p class="text-[11px] uppercase tracking-[0.2em] font-bold text-slate-400 mb-4">Tugas / Kuis</p>
                            <h3 class="text-4xl font-bold mb-1">{{ $pendingTasks ?? 0 }}</h3>
                            <p class="text-[11px] text-emerald-600 uppercase tracking-widest font-semibold">Belum Dikerjakan</p>
                        </div>
                    </div>
                    </div>
                </div>

                <!-- Smart Billing Reminder (Pengingat Tunggakan Dinamis) -->
                @if(!empty($billingReminder['has_tunggakan']))
                <div class="rounded-2xl {{ $billingReminder['level'] === 'danger' ? 'bg-red-50/70 border-red-200/80 border-l-rose-600' : 'bg-amber-50/90 border-amber-200/80 border-l-amber-500' }} border border-l-4 p-4 sm:p-5 mb-8 shadow-xs dark:bg-slate-800/90 dark:border-slate-700 transition-all">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <!-- Bagian Kiri (Ikon & Teks) -->
                        <div class="flex items-start sm:items-center gap-3.5">
                            <div class="shrink-0 p-2.5 rounded-xl {{ $billingReminder['level'] === 'danger' ? 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300' }}">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white leading-tight">
                                    Pemberitahuan Tagihan Akademik
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mt-1 leading-relaxed">
                                    Terdapat <strong class="font-semibold text-slate-900 dark:text-white">{{ $billingReminder['jumlah_item'] }} tagihan aktif</strong> yang melewati batas waktu pembayaran (<span class="font-medium {{ $billingReminder['level'] === 'danger' ? 'text-rose-900 dark:text-rose-200' : 'text-amber-900 dark:text-amber-200' }}">{{ $billingReminder['daftar_nama_string'] }}</span>) dengan total keseluruhan <strong class="font-bold text-slate-900 dark:text-white">{{ $billingReminder['total_nominal_formatted'] }}</strong>. Mohon segera lakukan penyelesaian pembayaran.
                                </p>
                            </div>
                        </div>

                        <!-- Bagian Kanan (Tombol CTA) -->
                        <div class="shrink-0 w-full sm:w-auto">
                            <a href="{{ route('backend.mahasiswa.pembayaran.index') }}" 
                               class="inline-flex items-center justify-center w-full sm:w-auto px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-medium text-sm transition shadow-sm whitespace-nowrap gap-2">
                                <span>Cek & Bayar Tagihan</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
                @endif

                <!-- To-Do List Section -->
                @if(isset($pendingTasks) && $pendingTasks > 0)
                <div class="mb-8">
                    <div class="mb-4">
                        <h2 class="text-xl font-bold text-slate-800 tracking-tight">Daftar Tugas Saya</h2>
                        <p class="text-sm text-slate-500">Tugas atau kuis yang perlu segera Anda kerjakan.</p>
                    </div>
                    <div class="bg-white rounded-[2rem] p-6 shadow-sm border border-slate-200">
                        <div class="space-y-2">
                            @foreach($pendingAssignments as $task)
                                @if(!$task->submission && now()->lte($task->due_date))
                                <a href="{{ route('mahasiswa.assignments.show', $task->id) }}" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-50 transition-colors border border-transparent hover:border-slate-100 group">
                                    <div class="w-14 h-14 rounded-2xl bg-[#E8F8F5] text-emerald-600 flex items-center justify-center shrink-0 shadow-sm">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="text-base font-bold text-slate-800 group-hover:text-emerald-700 transition-colors">{{ $task->title }}</h4>
                                        <p class="text-sm text-slate-500 mt-1 font-medium">Batas Waktu: {{ \Carbon\Carbon::parse($task->due_date)->format('d M Y H:i') }} WIB</p>
                                    </div>
                                    <div class="hidden md:block shrink-0">
                                        <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-100">
                                            {{ $task->mataKuliah->nama ?? 'Umum' }}
                                        </span>
                                    </div>
                                </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Bottom Section -->
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 lg:gap-8">
                    
                    <!-- Menu Akademik (Fitur Cepat) -->
                    <div class="xl:col-span-2 bg-white rounded-[2rem] p-8 shadow-sm border border-slate-200">
                        
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            <!-- Biodata -->
                            <a href="{{ route('mahasiswa.profil') }}" class="flex flex-col items-center p-5 rounded-[1.5rem] border border-slate-100 hover:border-emerald-200 hover:bg-emerald-50/50 hover:shadow-md transition-all group">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center mb-4 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                                <span class="font-bold text-[13px] text-slate-800 group-hover:text-emerald-700">Biodata</span>
                            </a>
                            <!-- Perkuliahan -->
                            <a href="{{ route('mahasiswa.elearning.index') }}" class="flex flex-col items-center p-5 rounded-[1.5rem] border border-slate-100 hover:border-emerald-200 hover:bg-emerald-50/50 hover:shadow-md transition-all group">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center mb-4 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <span class="font-bold text-[13px] text-slate-800 group-hover:text-emerald-700">Perkuliahan</span>
                            </a>
                            <!-- Tugas Saya -->
                            <a href="{{ route('mahasiswa.assignments.index') }}" class="flex flex-col items-center p-5 rounded-[1.5rem] border border-slate-100 hover:border-emerald-200 hover:bg-emerald-50/50 hover:shadow-md transition-all group">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center mb-4 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                </div>
                                <span class="font-bold text-[13px] text-slate-800 group-hover:text-emerald-700">Tugas Saya</span>
                            </a>
                            <!-- KTM Digital -->
                            <a href="{{ route('mahasiswa.ktm') }}" class="flex flex-col items-center p-5 rounded-[1.5rem] border border-slate-100 hover:border-emerald-200 hover:bg-emerald-50/50 hover:shadow-md transition-all group">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center mb-4 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3z"></path></svg>
                                </div>
                                <span class="font-bold text-[13px] text-slate-800 group-hover:text-emerald-700">KTM Digital</span>
                            </a>
                            <!-- KHS -->
                            <a href="{{ route('mahasiswa.khs.index') }}" class="flex flex-col items-center p-5 rounded-[1.5rem] border border-slate-100 hover:border-emerald-200 hover:bg-emerald-50/50 hover:shadow-md transition-all group">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center mb-4 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <span class="font-bold text-[13px] text-slate-800 group-hover:text-emerald-700">Kartu Hasil Studi</span>
                            </a>
                            <!-- Pembayaran -->
                            <a href="{{ route('backend.mahasiswa.pembayaran.index') }}" class="flex flex-col items-center p-5 rounded-[1.5rem] border border-slate-100 hover:border-emerald-200 hover:bg-emerald-50/50 hover:shadow-md transition-all group relative">
                                @if(!empty($billingReminder['has_tunggakan']))
                                    <span class="absolute top-2.5 right-2.5 inline-flex items-center px-2 py-0.5 text-[9.5px] font-bold rounded-full {{ $billingReminder['level'] === 'danger' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $billingReminder['jumlah_item'] }} Tagihan
                                    </span>
                                @endif
                                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center mb-4 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <span class="font-bold text-[13px] text-slate-800 group-hover:text-emerald-700">Pembayaran</span>
                            </a>
                        </div>
                    </div>

                    <!-- Grafik Kehadiran -->
                    <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-200">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <p class="text-[11px] uppercase tracking-[0.2em] text-emerald-600 font-bold mb-1">Grafik Kehadiran</p>
                                <h3 class="text-lg font-bold text-slate-800">Ringkasan Mingguan</h3>
                            </div>
                            <span class="text-sm font-bold text-emerald-600">0%</span>
                        </div>
                        <div class="space-y-4 mt-8">
                            @for($i = 1; $i <= 5; $i++)
                                <div class="flex items-center gap-4">
                                    <span class="w-16 text-[12px] font-medium text-slate-500">Minggu {{ $i }}</span>
                                    <div class="h-2.5 flex-1 rounded-full bg-slate-100 overflow-hidden">
                                        <div class="h-full rounded-full bg-emerald-500" style="width: 0%;"></div>
                                    </div>
                                    <span class="w-8 text-right text-[12px] font-bold text-slate-400">0</span>
                                </div>
                            @endfor
                        </div>
                    </div>

                </div>

            </div>
        </main>

    </div>

    @include('partials.mobile-bottom-nav')
</body>
</html>
