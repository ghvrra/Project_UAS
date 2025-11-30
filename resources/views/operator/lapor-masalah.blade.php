@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Lapor Masalah Produksi</h3>
        <p class="text-gray-500">Laporkan masalah atau kendala yang terjadi selama produksi</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
        <h4 class="font-semibold text-gray-800 mb-4">Form Laporan Masalah</h4>
        
        <form action="{{ route('operator.lapor-masalah.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Masalah</label>
                <select name="issue_type" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50" required>
                    <option value="">Pilih jenis masalah</option>
                    <option value="Mesin Rusak">Mesin Rusak / Error</option>
                    <option value="Bahan Baku Kurang">Bahan Baku Kurang / Habis</option>
                    <option value="Kualitas Bahan Buruk">Kualitas Bahan Buruk</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Masalah</label>
                <textarea name="description" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50 h-24" placeholder="Jelaskan masalah yang terjadi secara detail..." required></textarea>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Prioritas</label>
                <select name="priority" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50" required>
                    <option value="Rendah">Rendah</option>
                    <option value="Sedang">Sedang</option>
                    <option value="Tinggi">Tinggi (Darurat)</option>
                </select>
            </div>

            <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-red-700">
                ⚠️ Kirim Laporan Masalah
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h4 class="font-semibold text-gray-800 mb-4">Riwayat Laporan Masalah</h4>
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="text-gray-500 border-b"><th class="py-2">Tanggal</th><th class="py-2">Masalah</th><th class="py-2">Prioritas</th><th class="py-2">Status</th></tr>
            </thead>
            <tbody>
                @foreach($history as $h)
                <tr class="border-b">
                    <td class="py-3">{{ $h->date }}</td>
                    <td class="py-3">{{ $h->issue_type }}</td>
                    <td class="py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-bold 
                        {{ $h->priority == 'Tinggi' ? 'bg-red-100 text-red-700' : ($h->priority == 'Sedang' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700') }}">
                            {{ $h->priority }}
                        </span>
                    </td>
                    <td class="py-3 text-gray-500">{{ $h->status }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection