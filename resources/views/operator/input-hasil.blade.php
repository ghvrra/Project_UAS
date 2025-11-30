@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Input Hasil Produksi Harian</h3>
        <p class="text-gray-500">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
        <h4 class="font-semibold text-gray-800 mb-4">Form Input Hasil Produksi</h4>
        
        <form action="{{ route('operator.input-hasil.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Produk yang Dikerjakan</label>
                <select name="product_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $prod)
                        <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Selesai (Baik)</label>
                    <input type="number" name="realization" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50" placeholder="0" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Gagal (Reject)</label>
                    <input type="number" name="reject" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50" placeholder="0" required>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan / Keterangan</label>
                <textarea name="notes" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50 h-24" placeholder="Tambahkan catatan jika diperlukan..."></textarea>
            </div>

            <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg font-medium hover:bg-gray-800">
                💾 Kirim Laporan
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h4 class="font-semibold text-gray-800 mb-4">Riwayat Laporan Produksi Hari Ini</h4>
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="text-gray-500 border-b"><th class="py-2">Waktu</th><th class="py-2">Produk</th><th class="py-2">Baik</th><th class="py-2">Reject</th></tr>
            </thead>
            <tbody>
                @foreach($history as $h)
                <tr class="border-b">
                    <td class="py-3">{{ \Carbon\Carbon::parse($h->created_at)->format('H:i') }}</td>
                    <td class="py-3">{{ $h->product_name }}</td>
                    <td class="py-3 font-bold text-green-600">{{ $h->realization }}</td>
                    <td class="py-3 font-bold text-red-600">{{ $h->reject }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection