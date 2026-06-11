<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - PT Sidomulyo Selaras</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased" x-data="{ sidebarOpen: false }">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar Backdrop -->
        <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-20 bg-black bg-opacity-50 lg:hidden" @click="sidebarOpen = false"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-30 w-64 bg-[#1e3a5f] text-white transition duration-300 transform flex flex-col lg:translate-x-0 lg:static lg:inset-0">
            <div class="flex items-center justify-center h-16 bg-blue-900 flex-shrink-0">
                <span class="text-lg font-bold">PT Sidomulyo Selaras</span>
            </div>

            <nav class="mt-5 px-2 flex-1 overflow-y-auto">
                @auth
                    @if(auth()->user()->role === 'super_admin')
                        <a href="{{ route('super_admin.dashboard') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('super_admin.dashboard') ? 'bg-blue-800' : '' }}">Dashboard Analitik</a>
                        
                        <div class="mt-4 mb-1 px-2 text-xs font-semibold text-blue-300 uppercase tracking-wider">Sistem</div>
                        <a href="{{ route('super_admin.users.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('super_admin.users.*') ? 'bg-blue-800' : '' }}">Manajemen User</a>
                        <a href="{{ route('profile.edit') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('profile.*') ? 'bg-blue-800' : '' }}">Profil & Keamanan</a>

                        <div class="mt-4 mb-1 px-2 text-xs font-semibold text-blue-300 uppercase tracking-wider">Master Data</div>
                        <a href="{{ route('cabang.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('cabang.*') ? 'bg-blue-800' : '' }}">Kelola Cabang</a>
                        <a href="{{ route('departemen.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('departemen.*') ? 'bg-blue-800' : '' }}">Kelola Departemen</a>
                        <a href="{{ route('jabatan.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('jabatan.*') ? 'bg-blue-800' : '' }}">Kelola Jabatan</a>
                        <a href="{{ route('karyawan.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('karyawan.*') ? 'bg-blue-800' : '' }}">Kelola Karyawan</a>
                        <a href="{{ route('periode.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('periode.*') ? 'bg-blue-800' : '' }}">Kelola Periode</a>

                        <div class="mt-4 mb-1 px-2 text-xs font-semibold text-blue-300 uppercase tracking-wider">Penilaian</div>
                        <a href="{{ route('assessment.index', ['type' => 'kepala_cabang']) }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('assessment.*') && request()->query('type') === 'kepala_cabang' ? 'bg-blue-800' : '' }}">Penilaian Kepala Cabang</a>
                        <a href="{{ route('assessment.index', ['type' => 'kepala_divisi']) }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('assessment.*') && request()->query('type') === 'kepala_divisi' ? 'bg-blue-800' : '' }}">Penilaian Kep. Divisi Pusat</a>

                        <div class="mt-4 mb-1 px-2 text-xs font-semibold text-blue-300 uppercase tracking-wider">Laporan</div>
                        <a href="{{ route('report.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('report.*') ? 'bg-blue-800' : '' }}">Laporan Kinerja</a>
                        <a href="{{ route('history.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('history.*') ? 'bg-blue-800' : '' }}">Histori Penilaian</a>

                    @elseif(auth()->user()->role === 'hrd')
                        <a href="{{ route('cabang.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('cabang.*') ? 'bg-blue-800' : '' }}">Kelola Cabang</a>
                        <a href="{{ route('departemen.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('departemen.*') ? 'bg-blue-800' : '' }}">Kelola Departemen</a>
                        <a href="{{ route('jabatan.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('jabatan.*') ? 'bg-blue-800' : '' }}">Kelola Jabatan</a>
                        <a href="{{ route('karyawan.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('karyawan.*') ? 'bg-blue-800' : '' }}">Kelola Karyawan</a>
                        <a href="{{ route('periode.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('periode.*') ? 'bg-blue-800' : '' }}">Kelola Periode</a>
                        <a href="{{ route('assessment.index', ['type' => 'kepala_cabang']) }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('assessment.*') && request()->query('type') === 'kepala_cabang' ? 'bg-blue-800' : '' }}">Penilaian Kepala Cabang</a>
                        <a href="{{ route('assessment.index', ['type' => 'kepala_divisi']) }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('assessment.*') && request()->query('type') === 'kepala_divisi' ? 'bg-blue-800' : '' }}">Penilaian Kep. Divisi Pusat</a>
                        <a href="{{ route('report.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('report.*') ? 'bg-blue-800' : '' }}">Laporan</a>
                        <a href="{{ route('history.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('history.*') ? 'bg-blue-800' : '' }}">Histori Penilaian</a>
                    
                    @elseif(auth()->user()->role === 'direktur')
                        <a href="/direktur/dashboard" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->is('direktur/dashboard') ? 'bg-blue-800' : '' }}">Dashboard</a>
                        <a href="{{ route('report.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('report.*') ? 'bg-blue-800' : '' }}">Laporan</a>
                        <a href="{{ route('history.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('history.*') ? 'bg-blue-800' : '' }}">Histori Penilaian</a>
                    
                    @elseif(auth()->user()->role === 'kepala_cabang')
                        <a href="/kepala-cabang/dashboard" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->is('kepala-cabang/dashboard') ? 'bg-blue-800' : '' }}">Dashboard</a>
                        <a href="{{ route('assessment.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('assessment.*') && !request()->routeIs('assessment.my-results') ? 'bg-blue-800' : '' }}">Penilaian Kepala Divisi</a>
                        <a href="{{ route('assessment.my-results') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('assessment.my-results') ? 'bg-blue-800' : '' }}">Hasil Penilaian Saya</a>
                    
                    @elseif(auth()->user()->role === 'kepala_divisi')
                        <a href="/kepala-divisi/dashboard" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->is('kepala-divisi/dashboard') ? 'bg-blue-800' : '' }}">Dashboard</a>
                        <a href="{{ route('assessment.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('assessment.*') && !request()->routeIs('assessment.my-results') ? 'bg-blue-800' : '' }}">Penilaian Karyawan</a>
                        <a href="{{ route('assessment.my-results') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('assessment.my-results') ? 'bg-blue-800' : '' }}">Hasil Penilaian Saya</a>
                    
                    @elseif(auth()->user()->role === 'karyawan')
                        <a href="{{ route('assessment.my-results') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md hover:bg-blue-800 {{ request()->routeIs('assessment.my-results') ? 'bg-blue-800' : '' }}">Hasil Penilaian Saya</a>
                    @endif
                @endauth
            </nav>

            <!-- User Profile Widget at bottom of sidebar -->
            @auth
            <div class="p-4 border-t border-blue-900 bg-[#172c4a]">
                <a href="/profile" class="flex items-center group">
                    <div class="h-9 w-9 rounded-full bg-blue-600 flex items-center justify-center text-sm font-bold text-white uppercase group-hover:bg-blue-500 transition-colors">
                        {{ substr(auth()->user()->name, 0, 2) }}
                    </div>
                    <div class="ml-3 overflow-hidden">
                        <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-blue-300 truncate capitalize">{{ str_replace('_', ' ', auth()->user()->role) }}</p>
                    </div>
                </a>
            </div>
            @endauth
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="flex items-center justify-between px-6 py-4 bg-white border-b-4 border-[#1e3a5f]">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="text-gray-500 focus:outline-none lg:hidden">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 6H20M4 12H20M4 18H11" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <h2 class="text-xl font-semibold text-gray-800 ml-4 lg:ml-0">@yield('header_title')</h2>
                </div>
                
                <div class="flex items-center">
                    @auth
                    <div x-data="{ dropdownOpen: false }" class="relative">
                        <button @click="dropdownOpen = !dropdownOpen" class="flex items-center text-sm focus:outline-none">
                            <span class="mr-2 text-gray-700 font-medium">{{ auth()->user()->name }}</span>
                            <svg class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>

                        <div x-show="dropdownOpen" @click.away="dropdownOpen = false" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-md overflow-hidden shadow-xl z-50 border border-gray-100" style="display: none;">
                            <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                                <p class="text-sm leading-5 text-gray-900">Masuk sebagai</p>
                                <p class="text-sm font-medium leading-5 text-gray-900 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="/profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil Saya</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-700">Logout</button>
                            </form>
                        </div>
                    </div>
                    @endauth
                </div>
            </header>

            <!-- Main view -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                
                @if(session('success'))
                    <x-alert type="success" :message="session('success')" />
                @endif

                @if(session('error'))
                    <x-alert type="error" :message="session('error')" />
                @endif

                @yield('content')

            </main>
        </div>
    </div>
</body>
</html>
