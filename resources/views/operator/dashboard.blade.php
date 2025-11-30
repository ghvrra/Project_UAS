@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Dashboard Operator</h3>
        <p class="text-gray-500">Ringkasan aktivitas produksi hari ini</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Produksi Hari Ini</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $stats['produksi_hari_ini'] }}</h4>
            </div>
            <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center text-white">🏭</div>
        </div>
        
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Target Hari Ini</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $stats['target_hari_ini'] }}</h4>
            </div>
            <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center text-white">🎯</div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Barang Reject</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $stats['barang_reject'] }}</h4>
            </div>
            <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center text-white">⚠️</div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Efisiensi</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $stats['efisiensi'] }}</h4>
            </div>
            <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center text-white">⚡</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h4 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <span>📋</span> Jadwal Produksi Hari Ini
            </h4>
            
            <div class="space-y-4">
                @forelse($todays_schedules as $schedule)
                    <div class="p-4 border border-gray-100 rounded-lg bg-gray-50 hover:bg-white hover:shadow-sm transition-all">
                        <div class="flex justify-between items-start">
                            <div>
                                <h5 class="font-bold text-gray-800">{{ $schedule->product_name }}</h5>
                                <p class="text-xs text-gray-500 mt-1">Kode: {{ $schedule->code }}</p>
                            </div>
                            <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs font-bold">
                                Target: {{ $schedule->target_qty }}
                            </span>
                        </div>
                        <div class="mt-3 w-full bg-gray-200 rounded-full h-1.5">
                            {{-- Progress Bar Sederhana (Opsional) --}}
                            <div class="bg-blue-600 h-1.5 rounded-full" style="width: 50%"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6 text-gray-400">
                        <p>Tidak ada jadwal produksi aktif hari ini.</p>
                        <p class="text-xs">Silakan hubungi Manajer Produksi.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h4 class="font-semibold text-gray-800 mb-4">Pemberitahuan Sistem</h4>
            
            @if($stok_menipis > 0)
                <div class="bg-red-50 border border-red-100 rounded-lg p-4 flex items-start gap-3 mb-3">
                    <span class="text-red-600 mt-1">⚠️</span>
                    <div>
                        <p class="text-sm font-medium text-gray-800">Peringatan Bahan Baku</p>
                        <p class="text-xs text-gray-600 mt-1">Ada {{ $stok_menipis }} jenis bahan baku yang stoknya menipis. Harap cek sebelum memulai produksi.</p>
                    </div>
                </div>
            @else
                <div class="bg-green-50 border border-green-100 rounded-lg p-4 flex items-start gap-3 mb-3">
                    <span class="text-green-600 mt-1">✓</span>
                    <div>
                        <p class="text-sm font-medium text-gray-800">Stok Bahan Aman</p>
                        <p class="text-xs text-gray-600 mt-1">Semua bahan baku tersedia untuk produksi hari ini.</p>
                    </div>
                </div>
            @endif

            <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 flex items-start gap-3">
                <span class="text-blue-600 mt-1">ℹ️</span>
                <div>
                    <p class="text-sm font-medium text-gray-800">Info Shift</p>
                    <p class="text-xs text-gray-600 mt-1">Jangan lupa melakukan input hasil produksi sebelum mengakhiri shift kerja.</p>
                </div>
            </div>
        </div>
    </div>
@endsection