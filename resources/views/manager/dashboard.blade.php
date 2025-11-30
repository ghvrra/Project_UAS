@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Dashboard</h3>
        <p class="text-gray-500">Ringkasan informasi sistem manufaktur</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Jadwal Aktif</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $stats['jadwal_aktif'] }}</h4>
            </div>
            <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Produksi Hari Ini</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $stats['produksi_hari_ini'] }} <span class="text-sm font-normal text-gray-500">Pcs</span></h4>
            </div>
            <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Bahan Tersedia</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $stats['ketersediaan_bahan'] }}</h4>
            </div>
            <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Efisiensi Harian</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $stats['efisiensi'] }}</h4>
            </div>
            <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-4">
                <h4 class="font-semibold text-lg text-gray-800">Status Produksi Berjalan</h4>
                <a href="{{ route('manager.jadwal') }}" class="text-sm text-blue-600 hover:underline">Lihat Semua</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-gray-500 border-b">
                            <th class="py-2">Produk</th>
                            <th class="py-2">Target</th>
                            <th class="py-2">Periode</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($active_schedules as $sched)
                        <tr class="border-b last:border-0 hover:bg-gray-50 transition">
                            <td class="py-3 font-medium text-gray-800">{{ $sched->product_name }}</td>
                            <td class="py-3">{{ $sched->target_qty }} Pcs</td>
                            <td class="py-3 text-gray-500">
                                {{ \Carbon\Carbon::parse($sched->start_date)->format('d M') }} - 
                                {{ \Carbon\Carbon::parse($sched->end_date)->format('d M') }}
                            </td>
                            <td class="py-3">
                                @if($sched->status == 'Sedang Berjalan')
                                    <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-bold animate-pulse">Running</span>
                                @else
                                    <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs font-bold">Terjadwal</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-6 text-gray-400">Tidak ada produksi aktif saat ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-4">
                <h4 class="font-semibold text-lg text-gray-800">Laporan Masalah</h4>
                <span class="bg-red-100 text-red-600 text-xs font-bold px-2 py-1 rounded-full">{{ count($recent_issues) }} Baru</span>
            </div>

            <div class="space-y-4">
                @forelse($recent_issues as $issue)
                <div class="p-3 border border-red-100 bg-red-50 rounded-lg">
                    <div class="flex justify-between items-start">
                        <span class="text-xs font-bold text-red-600 bg-white px-2 py-0.5 rounded border border-red-200">{{ $issue->priority }}</span>
                        <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($issue->created_at)->diffForHumans() }}</span>
                    </div>
                    <h5 class="font-bold text-gray-800 mt-2 text-sm">{{ $issue->issue_type }}</h5>
                    <p class="text-xs text-gray-600 mt-1 line-clamp-2">{{ $issue->description }}</p>
                    <div class="mt-2 flex items-center gap-2 text-xs text-gray-500">
                        <div class="w-5 h-5 rounded-full bg-gray-300 flex items-center justify-center text-white font-bold text-[10px]">
                            {{ substr($issue->reporter_name, 0, 1) }}
                        </div>
                        {{ $issue->reporter_name }}
                    </div>
                </div>
                @empty
                <div class="text-center py-10">
                    <div class="w-12 h-12 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-2">✓</div>
                    <p class="text-sm text-gray-500">Tidak ada masalah dilaporkan.</p>
                </div>
                @endforelse
            </div>
        </div>

    </div>

    
@endsection