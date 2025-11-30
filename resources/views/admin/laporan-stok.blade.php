@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Laporan Stok</h3>
        <p class="text-gray-500">Laporan stok bahan baku dan produk jadi</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Total Item</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $summary['total_item'] }}</h4>
            </div>
            <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Stok Menipis</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $summary['stok_menipis'] }}</h4>
            </div>
            <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Stok Aman</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $summary['stok_aman'] }}</h4>
            </div>
            <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h4 class="font-semibold text-lg text-gray-800 mb-6">Detail Stok Bahan Baku</h4>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-500 text-sm border-b border-gray-100">
                        <th class="py-4 px-2 font-medium">ID</th>
                        <th class="py-4 px-2 font-medium">Nama Bahan</th>
                        <th class="py-4 px-2 font-medium">Stok Saat Ini</th>
                        <th class="py-4 px-2 font-medium">Stok Minimal</th>
                        <th class="py-4 px-2 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm">
                    @foreach($stocks as $item)
                    <tr class="border-b border-gray-50 hover:bg-gray-50">
                        <td class="py-4 px-2">{{ $item['id'] }}</td>
                        <td class="py-4 px-2 font-medium">{{ $item['nama'] }}</td>
                        <td class="py-4 px-2 font-bold">{{ $item['stok_saat_ini'] }} {{ $item['satuan'] }}</td>
                        <td class="py-4 px-2">{{ $item['stok_minimal'] }} {{ $item['satuan'] }}</td>
                        <td class="py-4 px-2">
                            @if($item['status'] == 'Stok Aman')
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-medium">Stok Aman</span>
                            @elseif($item['status'] == 'Stok Menipis')
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-medium">Stok Menipis</span>
                            @else
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-medium">{{ $item['status'] }}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection