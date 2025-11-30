@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Penerimaan Bahan Baku</h3>
        <p class="text-gray-500">Catat penerimaan bahan baku dari supplier</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
        <h4 class="font-semibold text-gray-800 mb-4">Form Penerimaan Bahan Baku</h4>
        
        <form action="{{ route('gudang.penerimaan.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                    <input type="date" name="date" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50" value="{{ date('Y-m-d') }}" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Surat Jalan</label>
                    <input type="text" name="reference_no" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50" placeholder="Masukkan nomor surat jalan" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Supplier</label>
                <select name="supplier_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50" required>
                    <option value="">Pilih supplier</option>
                    @foreach($suppliers as $sup)
                        <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Bahan Baku</label>
                    <select name="material_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50" required>
                        <option value="">Pilih bahan baku</option>
                        @foreach($materials as $mat)
                            <option value="{{ $mat->id }}">{{ $mat->name }} (Stok: {{ $mat->stock }} {{ $mat->unit }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah yang Diterima</label>
                    <input type="number" name="amount" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50" placeholder="0" required>
                </div>
            </div>

            <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg font-medium hover:bg-gray-800">
                📥 Simpan Penerimaan
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h4 class="font-semibold text-gray-800 mb-4">Riwayat Penerimaan</h4>
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="text-gray-500 border-b"><th class="py-2">Tanggal</th><th class="py-2">No. Surat</th><th class="py-2">Supplier</th><th class="py-2">Bahan</th><th class="py-2">Jumlah</th></tr>
            </thead>
            <tbody>
                @foreach($history as $h)
                <tr class="border-b">
                    <td class="py-3">{{ $h->date }}</td>
                    <td class="py-3">{{ $h->reference_no }}</td>
                    <td class="py-3">{{ $h->supplier_name }}</td>
                    <td class="py-3">{{ $h->material_name }}</td>
                    <td class="py-3 font-bold text-green-600">+{{ $h->amount }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection