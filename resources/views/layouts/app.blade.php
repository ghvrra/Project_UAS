<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM Manufaktur</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">

    <div class="flex h-screen overflow-hidden">
        <aside class="w-64 bg-white border-r border-gray-200 flex-shrink-0 flex flex-col transition-all duration-300">
            <div class="p-6 flex items-center gap-3 h-20 border-b border-gray-100">
                <div class="bg-blue-600 text-white p-2 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div>
                    <h1 class="font-bold text-lg leading-tight">SIM</h1>
                    <p class="text-xs text-gray-500">Manufaktur</p>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto px-4 py-4 space-y-1">
                
                {{-- MENU UNTUK ADMIN (Default/Admin) --}}
                @if(Auth::user()->role == 'Admin')
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        <span class="font-medium">Dashboard</span>
                    </a>
                    
                    <div class="pt-4 pb-2 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Manajemen Master</div>
                    <a href="{{ route('data-pengguna') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('data-pengguna') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="w-5 h-5 flex justify-center items-center">👥</span><span>Data Pengguna</span>
                    </a>
                    <a href="{{ route('data-bahan-baku') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('data-bahan-baku') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="w-5 h-5 flex justify-center items-center">📦</span><span>Data Bahan Baku</span>
                    </a>
                    <a href="{{ route('data-produk-jadi') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('data-produk-jadi') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="w-5 h-5 flex justify-center items-center">🔨</span><span>Data Produk Jadi</span>
                    </a>
                    <a href="{{ route('data-supplier') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('data-supplier') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="w-5 h-5 flex justify-center items-center">🚚</span><span>Data Supplier</span>
                    </a>

                    <div class="pt-4 pb-2 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Laporan</div>
                    <a href="{{ route('laporan-stok') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('laporan-stok') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="w-5 h-5 flex justify-center items-center">📊</span><span>Laporan Stok</span>
                    </a>
                    <a href="{{ route('laporan-produksi') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('laporan-produksi') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="w-5 h-5 flex justify-center items-center">📈</span><span>Laporan Produksi</span>
                    </a>
                

                {{-- MENU UNTUK MANAJER PRODUKSI (Dari CODE 1) --}}
                @elseif(Auth::user()->role == 'Manajer Produksi')
                    <a href="{{ route('manager.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('manager.dashboard') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <div class="pt-4 pb-2 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Produksi</div>
                    
                    <a href="{{ route('manager.jadwal') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('manager.jadwal') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="w-5 h-5 flex justify-center items-center">📅</span>
                        <span>Jadwal Produksi</span>
                    </a>
                    
                    <a href="{{ route('manager.ketersediaan') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('manager.ketersediaan') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="w-5 h-5 flex justify-center items-center">👁</span>
                        <span>Pantau Ketersediaan</span>
                    </a>

                    <div class="pt-4 pb-2 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Laporan</div>
                    
                    <a href="{{ route('manager.laporan-hasil') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('manager.laporan-hasil') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="w-5 h-5 flex justify-center items-center">📝</span>
                        <span>Laporan Hasil</span>
                    </a>
                    
                    <a href="{{ route('manager.laporan-efisiensi') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('manager.laporan-efisiensi') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="w-5 h-5 flex justify-center items-center">📈</span>
                        <span>Laporan Efisiensi</span>
                    </a>
                    <a href="{{ route('laporan-stok') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('laporan-stok') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="w-5 h-5 flex justify-center items-center">📊</span>
                        <span>Laporan Stok</span>
                    </a>


                {{-- MENU UNTUK STAFF GUDANG (Dari CODE 2) --}}
                @elseif(Auth::user()->role == 'Staff Gudang')
                    <a href="{{ route('gudang.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('gudang.dashboard') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <div class="pt-4 pb-2 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Manajemen Stok</div>

                    <a href="{{ route('gudang.bahan-baku') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('gudang.bahan-baku') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="w-5 h-5 flex justify-center items-center">📦</span>
                        <span>Data Bahan Baku</span>
                    </a>

                    <div class="pt-4 pb-2 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Transaksi Gudang</div>

                    <a href="{{ route('gudang.penerimaan') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('gudang.penerimaan') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="w-5 h-5 flex justify-center items-center">📥</span>
                        <span>Penerimaan Bahan</span>
                    </a>

                    <a href="{{ route('gudang.pengeluaran') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('gudang.pengeluaran') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="w-5 h-5 flex justify-center items-center">📤</span>
                        <span>Pengeluaran Bahan</span>
                    </a>

                {{-- MENU UNTUK OPERATOR PRODUKSI --}}
                @elseif(Auth::user()->role == 'Operator Produksi')
                    <a href="{{ route('operator.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('operator.dashboard') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <div class="pt-4 pb-2 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Kegiatan Harian</div>

                    <a href="{{ route('operator.input-hasil') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('operator.input-hasil') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="w-5 h-5 flex justify-center items-center">📝</span>
                        <span>Input Hasil Produksi</span>
                    </a>

                    <a href="{{ route('operator.lapor-masalah') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('operator.lapor-masalah') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="w-5 h-5 flex justify-center items-center">⚠</span>
                        <span>Lapor Masalah</span>
                    </a>
                    @endif



            </nav>
        </aside>

        <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
            <header class="bg-white border-b border-gray-200 h-20 flex items-center justify-between px-8 flex-shrink-0 z-10">
                <div>
                    {{-- NAMA USER & ROLE DINAMIS --}}
                    <h2 class="text-lg font-semibold text-gray-800">Selamat datang, {{ Auth::user()->name ?? 'User' }}</h2>
                    <p class="text-xs text-gray-500">{{ Auth::user()->role ?? 'Staff' }}</p>
                </div>
                
                {{-- LOGOUT FUNCTIONAL --}}
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="border border-gray-300 px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 flex items-center gap-2 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Logout
                    </button>
                </form>
            </header>

            <main class="flex-1 overflow-y-auto bg-gray-50 p-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>