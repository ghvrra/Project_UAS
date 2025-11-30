@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Pantau Ketersediaan Bahan</h3>
        <p class="text-gray-500">Monitor ketersediaan bahan baku berdasarkan jadwal produksi aktif</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl border border-gray-100 flex flex-col items-center text-center">
            <div class="w-12 h-12 rounded-full border-2 border-green-500 flex items-center justify-center text-green-500 text-xl mb-3">✓</div>
            <h4 class="font-medium text-gray-500">Bahan Tersedia</h4>
            <span class="text-xl font-bold text-gray-800">{{ $summary['tersedia'] }} Item</span>
        </div>
        <div class="bg-white p-6 rounded-xl border border-gray-100 flex flex-col items-center text-center">
            <div class="w-12 h-12 rounded-full border-2 border-yellow-500 flex items-center justify-center text-yellow-500 text-xl mb-3">!</div>
            <h4 class="font-medium text-gray-500">Bahan Cukup / Menipis</h4>
            <span class="text-xl font-bold text-gray-800">{{ $summary['cukup'] }} Item</span>
        </div>
        <div class="bg-white p-6 rounded-xl border border-gray-100 flex flex-col items-center text-center">
            <div class="w-12 h-12 rounded-full border-2 border-red-500 flex items-center justify-center text-red-500 text-xl mb-3">✕</div>
            <h4 class="font-medium text-gray-500">Bahan Kurang</h4>
            <span class="text-xl font-bold text-gray-800">{{ $summary['kurang'] }} Item</span>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h4 class="font-semibold text-lg text-gray-800 mb-6">Detail Ketersediaan Bahan</h4>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-gray-500 text-sm border-b border-gray-100">
                    <th class="py-3 px-4">Bahan Baku</th>
                    <th class="py-3 px-4">Stok Saat Ini</th>
                    <th class="py-3 px-4">Kebutuhan Produksi</th>
                    <th class="py-3 px-4">Estimasi Sisa</th>
                    <th class="py-3 px-4">Status</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm">
                @forelse($analysis as $item)
                <tr class="border-b border-gray-50 hover:bg-gray-50">
                    <td class="py-3 px-4 font-medium">{{ $item['bahan'] }}</td>
                    
                    {{-- Stok Saat Ini --}}
                    <td class="py-3 px-4">
                        <span class="font-semibold">{{ $item['stok'] }}</span> {{ $item['unit'] }}
                    </td>
                    
                    {{-- Kebutuhan --}}
                    <td class="py-3 px-4">
                        {{ $item['butuh'] }} {{ $item['unit'] }}
                    </td>
                    
                    {{-- Selisih / Sisa --}}
                    <td class="py-3 px-4 font-bold {{ $item['selisih'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $item['selisih'] > 0 ? '+' : ''}}{{ $item['selisih'] }} {{ $item['unit'] }}
                    </td>
                    
                    {{-- Status Badge --}}
                    <td class="py-3 px-4">
                        @if($item['status'] == 'Tersedia')
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">✓ Tersedia</span>
                        @elseif($item['status'] == 'Kurang')
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">✕ Kurang</span>
                        @else
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">⚠ Cukup</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-gray-400">Belum ada data bahan baku.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection