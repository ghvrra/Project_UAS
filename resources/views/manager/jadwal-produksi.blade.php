@extends('layouts.app')

@section('content')
{{-- Setup Alpine Data untuk Modal --}}
<div x-data="{ showModal: false }">

    {{-- Header Halaman --}}
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Jadwal Produksi</h3>
        <p class="text-gray-500">Kelola dan pantau jadwal produksi</p>
    </div>

    {{-- Pesan Sukses (Flash Message) --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel Daftar Jadwal --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-6">
            <h4 class="font-semibold text-lg text-gray-800">Daftar Jadwal Produksi</h4>
            <button @click="showModal = true" class="bg-black text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 flex items-center gap-2">
                <span>+</span> Buat Jadwal Baru
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-500 text-sm border-b border-gray-100">
                        <th class="py-3 px-4">Kode</th>
                        <th class="py-3 px-4">Produk</th>
                        <th class="py-3 px-4">Target</th>
                        <th class="py-3 px-4">Mulai</th>
                        <th class="py-3 px-4">Selesai</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm">
                    @forelse($schedules as $item)
                    <tr class="border-b border-gray-50 hover:bg-gray-50">
                        <td class="py-3 px-4">{{ $item->code }}</td>
                        <td class="py-3 px-4 font-medium">{{ $item->product_name }}</td>
                        <td class="py-3 px-4">{{ $item->target_qty }} Pcs</td>
                        <td class="py-3 px-4">{{ \Carbon\Carbon::parse($item->start_date)->format('d/m/Y') }}</td>
                        <td class="py-3 px-4">{{ \Carbon\Carbon::parse($item->end_date)->format('d/m/Y') }}</td>
                        <td class="py-3 px-4">
                            @if($item->status == 'Terjadwal')
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">Terjadwal</span>
                            @elseif($item->status == 'Sedang Berjalan')
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Sedang Berjalan</span>
                            @else
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Selesai</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <button class="text-gray-600 hover:text-black p-1 border rounded hover:bg-gray-100">✏️</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-8 text-gray-400 italic">Belum ada jadwal produksi yang dibuat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL BUAT JADWAL BARU --}}
    <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" style="display: none;" x-cloak>
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 relative" @click.away="showModal = false">
            
            <h3 class="text-lg font-bold text-gray-800 mb-4">Buat Jadwal Baru</h3>
            
            <form action="{{ route('manager.jadwal.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    
                    {{-- DROPDOWN PRODUK DINAMIS --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Produk</label>
                        <select name="product_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-blue-500 outline-none" required>
                            <option value="" disabled selected>-- Pilih Produk --</option>
                            
                            {{-- Looping Data Produk dari Database --}}
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">
                                    {{ $product->name }} ({{ $product->code }})
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- Input Target --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Target Produksi (Pcs)</label>
                        <input type="number" name="target_qty" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Contoh: 100" required>
                    </div>

                    {{-- Input Tanggal --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                            <input type="date" name="start_date" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
                            <input type="date" name="end_date" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none" required>
                        </div>
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-100">
                    <button type="button" @click="showModal = false" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-black text-white rounded-lg font-medium hover:bg-gray-900">Simpan</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection