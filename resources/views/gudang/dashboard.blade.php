@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Dashboard</h3>
        <p class="text-gray-500">Ringkasan informasi sistem manufaktur</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-between h-32">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Stok Bahan Baku</p>
                    <h4 class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_stok'] }}</h4>
                </div>
                <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-2">Total akumulasi unit/kg</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-between h-32">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Penerimaan Hari Ini</p>
                    <h4 class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['masuk_hari_ini'] }}</h4>
                </div>
                <div class="w-10 h-10 bg-green-100 text-green-600 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                </div>
            </div>
            <p class="text-xs text-green-600 mt-2">Transaksi Masuk</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-between h-32">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Pengeluaran Hari Ini</p>
                    <h4 class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['keluar_hari_ini'] }}</h4>
                </div>
                <div class="w-10 h-10 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                </div>
            </div>
            <p class="text-xs text-purple-600 mt-2">Transaksi Keluar</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-between h-32">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Stok Menipis</p>
                    <h4 class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['stok_menipis'] }}</h4>
                </div>
                <div class="w-10 h-10 bg-red-100 text-red-600 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
            </div>
            <p class="text-xs text-red-500 mt-2">Perlu Restock!</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h4 class="font-semibold text-gray-800 mb-4">Aktivitas Terbaru</h4>
            <div class="space-y-4">
                @forelse($activities as $log)
                <div class="flex gap-4 items-start">
                    <div class="w-2 h-2 mt-2 rounded-full {{ $log->type == 'in' ? 'bg-green-500' : 'bg-purple-500' }} flex-shrink-0"></div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">
                            {{ $log->type == 'in' ? 'Penerimaan' : 'Pengeluaran' }} 
                            <span class="font-bold">{{ $log->material_name }}</span>
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            Jumlah: {{ $log->amount }} • {{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}
                        </p>
                    </div>
                </div>
                @empty
                <div class="text-center text-gray-400 py-4 italic text-sm">Belum ada aktivitas hari ini.</div>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h4 class="font-semibold text-gray-800 mb-4">Notifikasi</h4>
            
            @if($stats['stok_menipis'] > 0)
                <div class="bg-red-50 border border-red-100 rounded-lg p-4 flex items-start gap-3">
                    <span class="text-red-600">⚠️</span>
                    <div>
                        <p class="text-sm font-medium text-gray-800">Peringatan Stok Kritis</p>
                        <p class="text-xs text-gray-500">Ada {{ $stats['stok_menipis'] }} jenis bahan baku yang stoknya di bawah batas aman. Mohon cek halaman Data Bahan Baku.</p>
                    </div>
                </div>
            @else
                <div class="bg-green-50 border border-green-100 rounded-lg p-4 flex items-start gap-3">
                    <span class="text-green-600">✓</span>
                    <div>
                        <p class="text-sm font-medium text-gray-800">Semua Stok Aman</p>
                        <p class="text-xs text-gray-500">Tidak ada kekurangan stok saat ini.</p>
                    </div>
                </div>
            @endif

        </div>
    </div>
@endsection