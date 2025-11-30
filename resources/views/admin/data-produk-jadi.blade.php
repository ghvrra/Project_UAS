@extends('layouts.app')

@section('content')
<div x-data="{ 
    showAddModal: false, 
    showEditModal: false, 
    editData: { id: null, name: '', category: '', unit: 'Pcs', stock: 0 } 
}">

    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Manajemen Data Produk Jadi</h3>
        <p class="text-gray-500">Kelola data produk hasil produksi</p>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
            <h4 class="font-semibold text-lg text-gray-800">Data Produk Jadi</h4>
            <div class="flex gap-3 w-full md:w-auto">
                <div class="relative flex-1 md:flex-none">
                    <input type="text" placeholder="Cari produk..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm w-full md:w-64">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <button @click="showAddModal = true" class="bg-black text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Produk
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-500 text-sm border-b border-gray-100">
                        <th class="py-4 px-2 font-medium">ID</th>
                        <th class="py-4 px-2 font-medium">Nama Produk</th>
                        <th class="py-4 px-2 font-medium">Kategori</th>
                        <th class="py-4 px-2 font-medium">Satuan</th>
                        <th class="py-4 px-2 font-medium">Stok</th>
                        <th class="py-4 px-2 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm">
                    @foreach($products as $item)
                    <tr class="border-b border-gray-50 hover:bg-gray-50">
                        <td class="py-4 px-2">{{ $item->code }}</td>
                        <td class="py-4 px-2 font-medium">{{ $item->name }}</td>
                        <td class="py-4 px-2">{{ $item->category }}</td>
                        <td class="py-4 px-2">{{ $item->unit }}</td>
                        <td class="py-4 px-2">{{ $item->stock }} Pcs</td>
                        <td class="py-4 px-2">
                            <div class="flex gap-2">
                                <button @click="showEditModal = true; editData = {{ $item }}" class="p-1.5 border border-gray-200 rounded hover:bg-gray-100 text-gray-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                                <form action="{{ route('produk.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 border border-gray-200 rounded hover:bg-red-50 hover:border-red-200 text-gray-600 hover:text-red-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL TAMBAH --}}
    <div x-show="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" style="display: none;">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 relative">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Tambah Produk Baru</h3>
            <form action="{{ route('produk.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                        <input type="text" name="name" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select name="category" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                            <option value="Komponen Mesin">Komponen Mesin</option>
                            <option value="Assembly">Assembly</option>
                            <option value="Komponen Struktur">Komponen Struktur</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Stok Awal</label>
                            <input type="number" name="stock" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Satuan</label>
                            <input type="text" name="unit" value="Pcs" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100" readonly>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" @click="showAddModal = false" class="px-4 py-2 border border-gray-300 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-black text-white rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT --}}
    <div x-show="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" style="display: none;">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 relative">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Edit Produk</h3>
            <form :action="'{{ url('master/produk-jadi') }}/' + editData.id" method="POST">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                        <input type="text" name="name" x-model="editData.name" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select name="category" x-model="editData.category" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                            <option value="Komponen Mesin">Komponen Mesin</option>
                            <option value="Assembly">Assembly</option>
                            <option value="Komponen Struktur">Komponen Struktur</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                        <input type="number" name="stock" x-model="editData.stock" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" @click="showEditModal = false" class="px-4 py-2 border border-gray-300 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-black text-white rounded-lg">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection