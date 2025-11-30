@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Dashboard</h3>
        <p class="text-gray-500">Ringkasan informasi sistem manufaktur</p>
    </div>

    {{-- BAGIAN 1: KARTU STATISTIK (ANGKA DINAMIS) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Total Pengguna</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $stats['pengguna'] }}</h4>
            </div>
            <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Bahan Baku</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $stats['bahan_baku'] }}</h4>
            </div>
            <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Produk Jadi</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $stats['produk_jadi'] }}</h4>
            </div>
            <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Supplier</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $stats['supplier'] }}</h4>
            </div>
            <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        {{-- BAGIAN 2: AKTIVITAS TERBARU (DINAMIS DARI TRANSAKSI) --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h4 class="font-semibold text-gray-800 mb-4">Aktivitas Gudang Terbaru</h4>
            <div class="space-y-4">
                @forelse($activities as $act)
                    <div class="flex gap-4 items-start">
                        <div class="w-2 h-2 mt-2 rounded-full {{ $act->type == 'in' ? 'bg-blue-500' : 'bg-orange-500' }} flex-shrink-0"></div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">
                                {{ $act->type == 'in' ? 'Penerimaan' : 'Pengeluaran' }} 
                                <span class="font-bold">{{ $act->material_name }}</span>
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                Jumlah: {{ $act->amount }} • {{ \Carbon\Carbon::parse($act->created_at)->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="text-sm text-gray-400 italic">Belum ada aktivitas gudang.</div>
                @endforelse
            </div>
        </div>

        {{-- BAGIAN 3: NOTIFIKASI STOK (DINAMIS) --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h4 class="font-semibold text-gray-800 mb-4">Status Sistem</h4>
            <div class="space-y-3">
                
                @if($stok_menipis > 0)
                    <div class="bg-yellow-50 border border-yellow-100 rounded-lg p-4 flex items-start gap-3">
                        <svg class="w-5 h-5 text-yellow-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Perhatian: Stok Menipis</p>
                            <p class="text-xs text-gray-500">Ada {{ $stok_menipis }} bahan baku yang stoknya di bawah batas aman.</p>
                        </div>
                    </div>
                @else
                    <div class="bg-green-50 border border-green-100 rounded-lg p-4 flex items-start gap-3">
                        <svg class="w-5 h-5 text-green-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Semua Stok Aman</p>
                            <p class="text-xs text-gray-500">Tidak ada bahan baku yang perlu dipesan segera.</p>
                        </div>
                    </div>
                @endif

                <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 flex items-start gap-3">
                    <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    <div>
                        <p class="text-sm font-medium text-gray-800">Produktivitas Bulan Ini</p>
                        <p class="text-xs text-gray-500">Target produksi tercapai 95%</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection