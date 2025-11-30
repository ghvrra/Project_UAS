@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Laporan Efisiensi Bahan Baku</h3>
        <p class="text-gray-500">Analisis efisiensi penggunaan bahan dalam produksi</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        
        <div class="bg-white p-6 rounded-xl border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Rata-rata Efisiensi</p>
                <h4 class="text-3xl font-bold text-gray-800 mt-2">{{ $avg_efficiency }}%</h4>
            </div>
            <div class="{{ $avg_efficiency >= 100 ? 'bg-blue-500' : ($avg_efficiency >= 90 ? 'bg-green-500' : 'bg-red-500') }} text-white p-3 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Total Penghematan (Selisih)</p>
                <h4 class="text-3xl font-bold {{ $total_savings >= 0 ? 'text-green-600' : 'text-red-600' }} mt-2">
                    {{ $total_savings > 0 ? '+' : '' }}{{ $total_savings }} Kg
                </h4>
            </div>
            <div class="bg-blue-500 text-white p-3 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-6">
            <h4 class="font-semibold text-lg text-gray-800">Detail Efisiensi Penggunaan</h4>
            <select class="border border-gray-300 rounded px-2 py-1 text-sm bg-white"><option>Semua Waktu</option></select>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-500 text-sm border-b border-gray-100 bg-gray-50">
                        <th class="py-3 px-4">Produk</th>
                        <th class="py-3 px-4">Bahan Utama</th>
                        <th class="py-3 px-4 text-center">Target (Kg)</th>
                        <th class="py-3 px-4 text-center">Aktual (Kg)</th>
                        <th class="py-3 px-4 text-center">Efisiensi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm">
                    @forelse($data as $row)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                        <td class="py-3 px-4 font-medium">{{ $row['produk'] }}</td>
                        <td class="py-3 px-4">{{ $row['bahan'] }}</td>
                        <td class="py-3 px-4 text-center">{{ $row['target'] }}</td>
                        <td class="py-3 px-4 text-center">{{ $row['aktual'] }}</td>
                        <td class="py-3 px-4 text-center">
                            <span class="font-bold {{ $row['efisiensi'] >= 100 ? 'text-blue-600' : ($row['efisiensi'] >= 90 ? 'text-green-600' : 'text-red-600') }}">
                                {{ $row['efisiensi'] }}%
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 text-gray-400 italic">Belum ada data produksi untuk dianalisis.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection