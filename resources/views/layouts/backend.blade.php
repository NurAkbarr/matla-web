<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - Matla Admin Portal</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/logo-bulat.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/logo-bulat.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/logo-bulat.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
    </style>

    {{-- Enforce institutional light surface on Admin Portal per dashboard-ui standard --}}
    <script>
        document.documentElement.classList.remove('dark');
    </script>
</head>
<body class="admin-shell antialiased bg-[#F5F7F6] text-[#111915]">
    <div class="flex h-screen w-full overflow-hidden">

        {{-- ===== MOBILE SIDEBAR OVERLAY ===== --}}
        <div id="sidebar-overlay"
             class="fixed inset-0 z-40 bg-[#111915]/40 lg:hidden"
             style="display: none;"
             onclick="closeSidebar()">
        </div>

        {{-- ===== SIDEBAR (Crisp White Institutional, 216px Desktop, Slide-in Mobile) ===== --}}
        <aside id="sidebar"
               class="fixed inset-y-0 left-0 z-50 w-[216px] bg-[#FFFFFF] border-r border-[#DCE2DF] transform -translate-x-full transition-transform duration-200 ease-out lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen flex flex-col shrink-0 overflow-hidden">

            {{-- Brand Header (56px height matching topbar) --}}
            <div class="h-14 px-3.5 border-b border-[#DCE2DF] flex items-center justify-between shrink-0">
                <a href="{{ route('backend.admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                    <img src="{{ asset('assets/logo-bulat.png') }}" alt="Logo MATLA" class="w-7 h-7 object-contain shrink-0">
                    <div class="min-w-0 leading-tight">
                        <span class="block text-[14px] font-bold text-[#111915] tracking-tight truncate">MATLA</span>
                        <span class="block text-[11px] font-medium text-[#5F7068] truncate">Admin Portal</span>
                    </div>
                </a>
                <button type="button" onclick="closeSidebar()" class="lg:hidden p-1.5 text-[#5F7068] hover:text-[#111915] hover:bg-[#F2F5F3] rounded-[6px] cursor-pointer" aria-label="Tutup menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Sidebar Navigation --}}
            <nav aria-label="Navigasi Admin" class="flex-1 overflow-y-auto py-3 px-2.5 space-y-0.5">
                {{-- SISTEM UTAMA --}}
                <p class="px-2.5 pt-1 pb-1.5 text-[11px] font-semibold text-[#66776F] uppercase tracking-wider">Sistem Utama</p>

                <a href="{{ route('backend.admin.dashboard') }}"
                   class="nav-item {{ request()->routeIs('backend.admin.dashboard') ? 'is-active' : '' }}">
                    <span class="flex items-center gap-2.5 min-w-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        <span class="truncate">Dashboard</span>
                    </span>
                </a>

                <a href="{{ route('backend.admin.users.index') }}"
                   class="nav-item {{ request()->routeIs('backend.admin.users.*') ? 'is-active' : '' }}">
                    <span class="flex items-center gap-2.5 min-w-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span class="truncate">User Management</span>
                    </span>
                </a>

                {{-- PMB Collapsible --}}
                <div x-data="{ open: {{ request()->routeIs('backend.admin.pmb.*') || request()->routeIs('backend.admin.affiliates.*') ? 'true' : 'false' }} }">
                    <button type="button" @click="open = !open"
                            class="nav-item {{ request()->routeIs('backend.admin.pmb.*') || request()->routeIs('backend.admin.affiliates.*') ? 'font-semibold text-[#0B4F30]' : '' }}">
                        <span class="flex items-center gap-2.5 min-w-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span class="truncate">PMB</span>
                        </span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="mt-0.5 space-y-0.5">
                        <a href="{{ route('backend.admin.pmb.registrations.index') }}" class="nav-subitem {{ request()->routeIs('backend.admin.pmb.registrations.*') ? 'is-active' : '' }}">Daftar Pendaftar</a>
                        <a href="{{ route('backend.admin.pmb.informasi.index') }}" class="nav-subitem {{ request()->routeIs('backend.admin.pmb.informasi.*') ? 'is-active' : '' }}">Informasi PMB</a>
                        <a href="{{ route('backend.admin.affiliates.index') }}" class="nav-subitem {{ request()->routeIs('backend.admin.affiliates.*') ? 'is-active' : '' }}">Manajemen Afiliasi</a>
                        <a href="{{ route('backend.admin.pmb.brosur.index') }}" class="nav-subitem {{ request()->routeIs('backend.admin.pmb.brosur.*') ? 'is-active' : '' }}">Manajemen Brosur</a>
                        <a href="{{ route('backend.admin.pmb.settings') }}" class="nav-subitem {{ request()->routeIs('backend.admin.pmb.settings') ? 'is-active' : '' }}">Pengaturan PMB</a>
                    </div>
                </div>

                {{-- Akademik Collapsible --}}
                <div x-data="{ open: {{ request()->routeIs('backend.admin.mahasiswa') || request()->routeIs('backend.admin.dosen') || request()->routeIs('backend.admin.program-studi.*') || request()->routeIs('backend.admin.mata-kuliah.*') || request()->routeIs('backend.admin.kelompok-kelas.*') || request()->routeIs('backend.admin.cuti.*') || request()->routeIs('backend.admin.khs.*') ? 'true' : 'false' }} }">
                    <button type="button" @click="open = !open"
                            class="nav-item {{ request()->routeIs('backend.admin.mahasiswa') || request()->routeIs('backend.admin.dosen') || request()->routeIs('backend.admin.program-studi.*') || request()->routeIs('backend.admin.mata-kuliah.*') || request()->routeIs('backend.admin.kelompok-kelas.*') || request()->routeIs('backend.admin.cuti.*') || request()->routeIs('backend.admin.khs.*') ? 'font-semibold text-[#0B4F30]' : '' }}">
                        <span class="flex items-center gap-2.5 min-w-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            </svg>
                            <span class="truncate">Akademik</span>
                        </span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="mt-0.5 space-y-0.5">
                        <a href="{{ route('backend.admin.mahasiswa') }}" class="nav-subitem {{ request()->routeIs('backend.admin.mahasiswa') ? 'is-active' : '' }}">Mahasiswa</a>
                        <a href="{{ route('backend.admin.dosen') }}" class="nav-subitem {{ request()->routeIs('backend.admin.dosen') ? 'is-active' : '' }}">Dosen</a>
                        <a href="{{ route('backend.admin.program-studi.index') }}" class="nav-subitem {{ request()->routeIs('backend.admin.program-studi.*') ? 'is-active' : '' }}">Program Studi</a>
                        <a href="{{ route('backend.admin.mata-kuliah.index') }}" class="nav-subitem {{ request()->routeIs('backend.admin.mata-kuliah.*') ? 'is-active' : '' }}">Mata Kuliah</a>
                        <a href="{{ route('backend.admin.kelompok-kelas.index') }}" class="nav-subitem {{ request()->routeIs('backend.admin.kelompok-kelas.*') ? 'is-active' : '' }}">Kelompok Kelas</a>
                        <a href="{{ route('backend.admin.cuti.index') }}" class="nav-subitem {{ request()->routeIs('backend.admin.cuti.*') ? 'is-active' : '' }}">Pengajuan Cuti</a>
                        <a href="{{ route('backend.admin.khs.index') }}" class="nav-subitem {{ request()->routeIs('backend.admin.khs.*') ? 'is-active' : '' }}">Upload KHS</a>
                    </div>
                </div>

                {{-- MANAJEMEN KONTEN --}}
                <p class="px-2.5 pt-5 pb-1.5 text-[11px] font-semibold text-[#66776F] uppercase tracking-wider">Manajemen Konten</p>

                <div x-data="{ open: {{ request()->routeIs('backend.admin.blog.*') ? 'true' : 'false' }} }">
                    <button type="button" @click="open = !open"
                            class="nav-item {{ request()->routeIs('backend.admin.blog.*') ? 'font-semibold text-[#0B4F30]' : '' }}">
                        <span class="flex items-center gap-2.5 min-w-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                            </svg>
                            <span class="truncate">Blog &amp; Karya</span>
                        </span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="mt-0.5 space-y-0.5">
                        <a href="{{ route('backend.admin.blog.index') }}" class="nav-subitem {{ request()->routeIs('backend.admin.blog.index') || request()->routeIs('backend.admin.blog.edit') ? 'is-active' : '' }}">Daftar Postingan</a>
                        <a href="{{ route('backend.admin.blog.create') }}" class="nav-subitem {{ request()->routeIs('backend.admin.blog.create') ? 'is-active' : '' }}">Tulis Postingan</a>
                        <a href="{{ route('backend.admin.blog.categories.index') }}" class="nav-subitem {{ request()->routeIs('backend.admin.blog.categories.*') ? 'is-active' : '' }}">Kategori Blog</a>
                    </div>
                </div>

                {{-- Quiz Collapsible --}}
                <div x-data="{ open: {{ request()->routeIs('backend.admin.promo-quiz.*') ? 'true' : 'false' }} }">
                    <button type="button" @click="open = !open"
                            class="nav-item {{ request()->routeIs('backend.admin.promo-quiz.*') ? 'font-semibold text-[#0B4F30]' : '' }}">
                        <span class="flex items-center gap-2.5 min-w-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                            <span class="truncate">Quiz</span>
                        </span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="mt-0.5 space-y-0.5">
                        <a href="{{ route('backend.admin.promo-quiz.index') }}" class="nav-subitem {{ request()->routeIs('backend.admin.promo-quiz.index') || request()->routeIs('backend.admin.promo-quiz.create') || request()->routeIs('backend.admin.promo-quiz.edit') || request()->routeIs('backend.admin.promo-quiz.questions*') ? 'is-active' : '' }}">Daftar Quiz</a>
                        <a href="{{ route('backend.admin.promo-quiz.attempts') }}" class="nav-subitem {{ request()->routeIs('backend.admin.promo-quiz.attempts') ? 'is-active' : '' }}">Riwayat &amp; Statistik</a>
                    </div>
                </div>

                <a href="{{ route('backend.admin.quick-infos.index') }}"
                   class="nav-item {{ request()->routeIs('backend.admin.quick-infos.*') ? 'is-active' : '' }}">
                    <span class="flex items-center gap-2.5 min-w-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        <span class="truncate">Quick Info Ticker</span>
                    </span>
                </a>

                <a href="{{ route('backend.admin.announcements.index') }}"
                   class="nav-item {{ request()->routeIs('backend.admin.announcements.*') ? 'is-active' : '' }}">
                    <span class="flex items-center gap-2.5 min-w-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                        </svg>
                        <span class="truncate">Berita &amp; Pengumuman</span>
                    </span>
                </a>

                <a href="{{ route('backend.admin.pengumuman.index') }}"
                   class="nav-item {{ request()->routeIs('backend.admin.pengumuman.*') ? 'is-active' : '' }}">
                    <span class="flex items-center gap-2.5 min-w-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        <span class="truncate">Email Pengumuman</span>
                    </span>
                </a>

                <a href="{{ route('backend.admin.instagram-posts.index') }}"
                   class="nav-item {{ request()->routeIs('backend.admin.instagram-posts.*') ? 'is-active' : '' }}">
                    <span class="flex items-center gap-2.5 min-w-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="4" ry="4"/>
                            <circle cx="12" cy="12" r="4"/>
                            <circle cx="17.5" cy="6.5" r="0.75" fill="currentColor" stroke="none"/>
                        </svg>
                        <span class="truncate">Postingan Instagram</span>
                    </span>
                </a>

                {{-- SYSTEM --}}
                <p class="px-2.5 pt-5 pb-1.5 text-[11px] font-semibold text-[#66776F] uppercase tracking-wider">System</p>

                <a href="{{ route('backend.admin.maintenance') }}"
                   class="nav-item {{ request()->routeIs('backend.admin.maintenance') ? 'is-active' : '' }}">
                    <span class="flex items-center gap-2.5 min-w-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37a1.724 1.724 0 002.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="truncate">Maintenance</span>
                    </span>
                </a>
            </nav>

            {{-- Sidebar Footer Logout --}}
            <div class="p-2.5 border-t border-[#E2E7E4] shrink-0">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-item is-danger">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Logout</span>
                        </span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- ===== MAIN CONTENT SHELL ===== --}}
        <div class="flex-1 flex flex-col min-w-0 h-screen overflow-hidden">

            {{-- Topbar (56px / h-14, Crisp White) --}}
            <header class="h-14 bg-[#FFFFFF] border-b border-[#DCE2DF] flex items-center justify-between px-4 sm:px-6 shrink-0 z-30">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" onclick="openSidebar()"
                            class="lg:hidden p-1.5 rounded-[6px] text-[#43524B] hover:bg-[#157347] hover:text-white transition-colors cursor-pointer"
                            aria-label="Buka menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <div class="flex items-center gap-2 min-w-0 text-[13px]">
                        <span class="hidden sm:inline text-[#5F7068] font-medium">Admin</span>
                        <span class="hidden sm:inline text-[#C6D0CA]" aria-hidden="true">/</span>
                        <span class="font-semibold text-[#111915] truncate">@yield('breadcrumb', View::getSection('title', 'Dashboard'))</span>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer"
                       class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-[6px] border border-[#DCE2DF] text-[12px] font-medium text-[#43524B] hover:bg-[#157347] hover:border-[#157347] hover:text-white transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        <span>Lihat Situs</span>
                    </a>

                    <a href="{{ route('backend.admin.pmb.registrations.index') }}"
                       class="relative p-1.5 rounded-[6px] text-[#43524B] hover:bg-[#EDF7F1] hover:text-[#0B4F30] transition-colors"
                       aria-label="Antrean pendaftar PMB"
                       title="Antrean PMB">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </a>

                    {{-- Admin Profile Chip --}}
                    <div class="flex items-center gap-2.5 pl-3 border-l border-[#E2E7E4]">
                        <div class="text-right hidden sm:block leading-tight">
                            <p class="text-[13px] font-semibold text-[#111915]">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] text-[#5F7068] capitalize">{{ str_replace('_', ' ', Auth::user()->role) }}</p>
                        </div>
                        <div class="w-7 h-7 rounded-[6px] bg-[#EDF7F1] border border-[#B7DEC6] text-[#0B4F30] flex items-center justify-center font-bold text-[12px] shrink-0" aria-hidden="true">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            {{-- Scrollable Workspace Canvas (#F5F7F6) --}}
            <main class="flex-1 overflow-y-auto bg-[#F5F7F6]">
                <div class="p-4 sm:p-6 min-h-full">
                    @yield('content')
                </div>
            </main>

            {{-- Thin White Institutional Footer --}}
            <footer class="px-4 sm:px-6 py-2.5 border-t border-[#E2E7E4] bg-[#FFFFFF] shrink-0">
                <div class="flex flex-col sm:flex-row justify-between items-center text-[12px] text-[#5F7068] gap-1">
                    <p>&copy; {{ date('Y') }} Matla Islamic Academy</p>
                    <p class="tabular-nums">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</p>
                </div>
            </footer>
        </div>
    </div>

    {{-- Bottom-Right Dark Institutional Toast (2.4s per dashboard-ui Section 6) --}}
    <div id="admin-toast"
         role="status"
         aria-live="polite"
         class="fixed bottom-5 right-5 z-[110] hidden max-w-sm px-4 py-2.5 rounded-[6px] bg-[#111915] text-white text-[13px] font-medium border border-[#26352E] shadow-lg">
    </div>

    <script>
        function openSidebar() {
            var sidebar = document.getElementById('sidebar');
            var overlay = document.getElementById('sidebar-overlay');
            if (sidebar && overlay) {
                sidebar.classList.remove('-translate-x-full');
                sidebar.classList.add('translate-x-0');
                overlay.style.display = 'block';
            }
        }

        function closeSidebar() {
            var sidebar = document.getElementById('sidebar');
            var overlay = document.getElementById('sidebar-overlay');
            if (sidebar && overlay) {
                sidebar.classList.add('-translate-x-full');
                sidebar.classList.remove('translate-x-0');
                overlay.style.display = 'none';
            }
        }

        var _toastTimer = null;
        window.showAdminToast = function(message, isError) {
            var el = document.getElementById('admin-toast');
            if (!el) return;
            el.textContent = message;
            el.style.backgroundColor = isError ? '#B42318' : '#111915';
            el.classList.remove('hidden');
            if (_toastTimer) clearTimeout(_toastTimer);
            _toastTimer = setTimeout(function() {
                el.classList.add('hidden');
            }, 2400);
        };

        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                window.showAdminToast(@json(session('success')), false);
            @endif
            @if(session('error'))
                window.showAdminToast(@json(session('error')), true);
            @endif
        });
    </script>

    {{-- Keep SweetAlert2 available for sub-pages using confirmDelete() --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(title = 'Apakah Anda yakin?', text = 'Data yang dihapus tidak dapat dikembalikan!') {
            return Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0B4F30',
                cancelButtonColor: '#B42318',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-md'
                }
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
