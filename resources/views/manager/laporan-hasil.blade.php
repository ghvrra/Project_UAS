@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Laporan Hasil Produksi</h3>
        <p class="text-gray-500">Laporan detail hasil produksi harian</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Total Log Tercatat</p>
                <h4 class="text-3xl font-bold text-gray-800 mt-2">{{ count($logs) }} Batch</h4>
            </div>
            <div class="bg-blue-500 text-white p-3 rounded-xl">📝</div>
        </div>
        <div class="bg-white p-6 rounded-xl border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Total Produksi (Semua)</p>
                <h4 class="text-3xl font-bold text-gray-800 mt-2">{{ $logs->sum('realization') }} Pcs</h4>
            </div>
            <div class="bg-green-500 text-white p-3 rounded-xl">📦</div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-6">
            <h4 class="font-semibold text-lg text-gray-800">Detail Hasil Produksi</h4>
            <select class="border border-gray-300 rounded-lg px-3 py-1 text-sm bg-white">
                <option>Bulan Ini</option>
                <option>Semua Waktu</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-500 text-sm border-b border-gray-100 bg-gray-50">
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Produk</th>
                        <th class="py-3 px-4 text-center">Target</th>
                        <th class="py-3 px-4 text-center">Hasil (Baik)</th>
                        <th class="py-3 px-4 text-center">Reject</th>
                        <th class="py-3 px-4 text-center">Efisiensi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm">
                    @forelse($logs as $log)
                    @php
                        // Hitung efisiensi di view
                        $efficiency = $log->target > 0 ? round(($log->realization / $log->target) * 100, 1) : 0;
                    @endphp
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                        <td class="py-3 px-4">{{ \Carbon\Carbon::parse($log->date)->format('d M Y') }}</td>
                        <td class="py-3 px-4 font-medium">{{ $log->product_name }}</td>
                        <td class="py-3 px-4 text-center">{{ $log->target }}</td>
                        <td class="py-3 px-4 text-center font-bold text-green-600">{{ $log->realization }}</td>
                        <td class="py-3 px-4 text-center text-red-600">{{ $log->reject }}</td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-2 py-1 rounded-full text-xs font-bold {{ $efficiency >= 90 ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $efficiency }}%
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-gray-400 italic">Belum ada data produksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection