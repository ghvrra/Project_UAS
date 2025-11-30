@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Laporan Penggunaan Bahan Baku</h3>
        <p class="text-gray-500">Pantau penggunaan bahan baku untuk produksi</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-6">
            <h4 class="font-semibold text-lg text-gray-800">Detail Penggunaan Bahan Baku</h4>
            <select class="border border-gray-300 rounded-lg px-3 py-1 text-sm">
                <option>Minggu Ini</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-500 text-sm border-b border-gray-100">
                        <th class="py-4 px-2 font-medium">Tanggal</th>
                        <th class="py-4 px-2 font-medium">Bahan Baku</th>
                        <th class="py-4 px-2 font-medium">Jumlah Digunakan</th>
                        <th class="py-4 px-2 font-medium">Untuk Produk</th>
                        <th class="py-4 px-2 font-medium">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm">
                    @foreach($usage_logs as $log)
                    <tr class="border-b border-gray-50 hover:bg-gray-50">
                        <td class="py-4 px-2">{{ $log['tanggal'] }}</td>
                        <td class="py-4 px-2 font-medium">{{ $log['bahan'] }}</td>
                        <td class="py-4 px-2 font-bold">{{ $log['jumlah'] }} {{ $log['satuan'] }}</td>
                        <td class="py-4 px-2">{{ $log['untuk_produk'] }}</td>
                        <td class="py-4 px-2 text-gray-500">{{ $log['keterangan'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection