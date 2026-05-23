<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bursa Tenaga Kerja - Dashboard')</title>
    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        @font-face {
            font-family: 'Super Wonder';
            src: url('/fonts/SuperWonder.ttf') format('truetype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }
        
        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
    </style>
</head>
<body class="bg-[#FAF9F5] text-slate-800 antialiased min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-sidebar bg-kuning-renyah border-r border-[#F3EFE0] flex flex-col justify-between fixed top-0 left-0 h-screen z-10">
        <div>
            <!-- LOGO BRAND -->
            <div class="px-6 py-8 flex items-center">
                <img src="{{ asset('images/logodesign.png') }}" alt="Bursa Tenaga Kerja Logo" class="w-40 h-auto object-contain">
            </div>

            <!-- NAVIGATION MENU -->
            <nav class="w-[215px] ml-[20px] space-y-1">
                <!-- Dashboard (Active) -->
                <a href="{{ route('company.dashboard') }}" class="group flex items-center justify-between px-4 py-3.5 rounded-xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('company.dashboard') ? 'text-[#143E72] bg-white shadow-sm border-r-4 border-[#143E72]' : 'text-slate-500 hover:text-slate-800 hover:bg-white/50' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 {{ request()->routeIs('company.dashboard') ? 'text-[#143E72]' : 'text-slate-400 group-hover:text-slate-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7" />
                            <rect x="14" y="3" width="7" height="7" />
                            <rect x="14" y="14" width="7" height="7" />
                            <rect x="3" y="14" width="7" height="7" />
                        </svg>
                        <span>Dasbor</span>
                    </div>
                </a>

                <!-- Profil Perusahaan -->
                <a href="{{ route('company.profile') }}" class="group flex items-center justify-between px-4 py-3.5 rounded-xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('company.profile*') ? 'text-[#143E72] bg-white shadow-sm border-r-4 border-[#143E72]' : 'text-slate-500 hover:text-slate-800 hover:bg-white/50' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 {{ request()->routeIs('company.profile*') ? 'text-[#143E72]' : 'text-slate-400 group-hover:text-slate-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="2" width="16" height="20" rx="2" ry="2" />
                            <line x1="9" y1="22" x2="9" y2="16" />
                            <line x1="15" y1="22" x2="15" y2="16" />
                            <line x1="9" y1="16" x2="15" y2="16" />
                            <path d="M8 6h8M8 10h8" />
                        </svg>
                        <span>Profil Perusahaan</span>
                    </div>
                </a>

                <!-- Kelola Lowongan -->
                <a href="{{ route('company.jobs') }}" class="group flex items-center justify-between px-4 py-3.5 rounded-xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('company.jobs*') ? 'text-[#143E72] bg-white shadow-sm border-r-4 border-[#143E72]' : 'text-slate-500 hover:text-slate-800 hover:bg-white/50' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 {{ request()->routeIs('company.jobs*') ? 'text-[#143E72]' : 'text-slate-400 group-hover:text-slate-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                            <polyline points="10 9 9 9 8 9" />
                        </svg>
                        <span>Kelola Lowongan</span>
                    </div>
                </a>

                <!-- Pelamar Masuk -->
                <a href="{{ route('company.applicants') }}" class="group flex items-center justify-between px-4 py-3.5 rounded-xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('company.applicants*') ? 'text-[#143E72] bg-white shadow-sm border-r-4 border-[#143E72]' : 'text-slate-500 hover:text-slate-800 hover:bg-white/50' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 {{ request()->routeIs('company.applicants*') ? 'text-[#143E72]' : 'text-slate-400 group-hover:text-slate-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                        <span>Pelamar Masuk</span>
                    </div>
                </a>

                <!-- Laporan -->
                <a href="#" class="group flex items-center px-4 py-3.5 rounded-xl text-sm font-bold text-slate-500 hover:text-slate-800 hover:bg-white/50 transition-all duration-200">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-slate-400 group-hover:text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="20" x2="18" y2="10" />
                            <line x1="12" y1="20" x2="12" y2="4" />
                            <line x1="6" y1="20" x2="6" y2="14" />
                        </svg>
                        <span>Laporan</span>
                    </div>
                </a>

                <!-- Pengaturan -->
                <a href="#" class="group flex items-center px-4 py-3.5 rounded-xl text-sm font-bold text-slate-500 hover:text-slate-800 hover:bg-white/50 transition-all duration-200">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-slate-400 group-hover:text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3" />
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                        </svg>
                        <span>Pengaturan</span>
                    </div>
                </a>
            </nav>
        </div>


    </aside>

    <!-- MAIN WRAPPER -->
    <div class="ml-sidebar flex flex-col min-h-screen">
        
        <!-- HEADER -->
        <header class="h-20 px-8 flex items-center justify-between bg-transparent border-b border-transparent gap-4">
            <!-- Search bar -->
            <div class="relative flex-1 max-w-md">
                <!-- Search icon -->
                <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-[#888888]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                </div>
                <input type="text" placeholder="Cari pelamar atau lowongan..." class="w-full py-2.5 pl-12 pr-4 bg-[#FEFAF0] hover:bg-[#F9F5EA] focus:bg-white text-sm text-slate-800 rounded-full border border-transparent focus:border-amber-200 outline-none transition-all duration-200 shadow-sm shadow-[#FEFAF0]/10 placeholder-[#888888]">
            </div>

            <!-- Notifications, Messages, & User Profile -->
            <div class="flex items-center gap-6">
                <!-- Notifications icon with dot -->
                <button class="relative p-2.5 bg-white text-[#555] rounded-full border border-[#EEE] hover:bg-slate-50 transition-colors shadow-sm">
                    <svg class="w-5.5 h-5.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                        <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                    </svg>
                    <!-- Red Indicator Dot -->
                    <span class="absolute top-2.5 right-2.5 w-2 h-2 bg-[#EF4444] rounded-full border border-white"></span>
                </button>

                <!-- Messages/Envelope icon -->
                <button class="p-2.5 bg-white text-[#555] rounded-full border border-[#EEE] hover:bg-slate-50 transition-colors shadow-sm">
                    <svg class="w-5.5 h-5.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                        <polyline points="22,6 12,13 2,6" />
                    </svg>
                </button>

                <!-- Vertical Divider -->
                <div class="h-8 w-px bg-slate-200"></div>

                <!-- User Profile info -->
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="text-sm font-extrabold text-[#113255]">Administrator</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Recruitment Lead</p>
                    </div>
                    <!-- Avatar image fallback SVG if no image -->
                    <div class="w-10 h-10 rounded-full bg-slate-200 overflow-hidden border border-slate-300">
                        <svg class="w-full h-full text-slate-400" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                        </svg>
                    </div>
                </div>
            </div>
        </header>

        <!-- MAIN CONTENT AREA -->
        <main class="flex-1 px-8 py-6">
            @yield('content')
        </main>
    </div>

</body>
</html>
