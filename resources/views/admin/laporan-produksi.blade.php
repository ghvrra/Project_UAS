@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Laporan Produksi</h3>
        <p class="text-gray-500">Laporan hasil produksi harian</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Total Produksi Hari Ini</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $summary['total_produksi'] }} Pcs</h4>
            </div>
            <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Target Hari Ini</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $summary['target'] }} Pcs</h4>
            </div>
            <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Reject Hari Ini</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $summary['reject'] }} Pcs</h4>
            </div>
            <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-6">
            <h4 class="font-semibold text-lg text-gray-800">Detail Laporan Produksi</h4>
            <select class="border border-gray-300 rounded-lg px-3 py-1 text-sm">
                <option>Minggu Ini</option>
                <option>Bulan Ini</option>
            </select>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-500 text-sm border-b border-gray-100">
                        <th class="py-4 px-2 font-medium">Tanggal</th>
                        <th class="py-4 px-2 font-medium">Produk</th>
                        <th class="py-4 px-2 font-medium">Target</th>
                        <th class="py-4 px-2 font-medium">Realisasi</th>
                        <th class="py-4 px-2 font-medium">Reject</th>
                        <th class="py-4 px-2 font-medium">Efisiensi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm">
                    @foreach($production_logs as $log)
                    <tr class="border-b border-gray-50 hover:bg-gray-50">
                        <td class="py-4 px-2">{{ $log['tanggal'] }}</td>
                        <td class="py-4 px-2 font-medium">{{ $log['produk'] }}</td>
                        <td class="py-4 px-2">{{ $log['target'] }}</td>
                        <td class="py-4 px-2">{{ $log['realisasi'] }}</td>
                        <td class="py-4 px-2 text-red-600">{{ $log['reject'] }}</td>
                        <td class="py-4 px-2 font-bold text-blue-600">{{ $log['efisiensi'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection