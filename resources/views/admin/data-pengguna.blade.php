@extends('layouts.app')

@section('content')
{{-- Setup Alpine Data --}}
<div x-data="{ 
    showAddModal: false, 
    showEditModal: false, 
    editData: { id: null, name: '', username: '', email: '', role: '', status: '' } 
}">

    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Manajemen Data Pengguna</h3>
        <p class="text-gray-500">Kelola data pengguna sistem</p>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
            <h4 class="font-semibold text-lg text-gray-800">Data Pengguna</h4>
            <div class="flex gap-3 w-full md:w-auto">
                <div class="relative flex-1 md:flex-none w-full md:w-64">
                    <input type="text" placeholder="Cari pengguna..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 w-full">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <button @click="showAddModal = true" class="bg-black text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Pengguna
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-500 text-sm border-b border-gray-100 bg-gray-50">
                        <th class="py-3 px-4 font-medium">ID</th>
                        <th class="py-3 px-4 font-medium">Nama</th>
                        <th class="py-3 px-4 font-medium">Username</th>
                        <th class="py-3 px-4 font-medium">Role</th>
                        <th class="py-3 px-4 font-medium">Status</th>
                        <th class="py-3 px-4 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm">
                    @foreach($users as $user)
                    <tr class="border-b border-gray-50 hover:bg-gray-50">
                        <td class="py-3 px-4 text-gray-400">#{{ $user->id }}</td>
                        <td class="py-3 px-4 font-medium">{{ $user->name }}</td>
                        <td class="py-3 px-4">{{ $user->username }}</td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="{{ $user->status == 'Aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} px-3 py-1 rounded-full text-xs font-medium">
                                {{ $user->status }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex gap-2">
                                <button @click="showEditModal = true; editData = {{ $user }}" class="p-1.5 border border-gray-200 rounded hover:bg-gray-100 text-gray-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                                <form action="{{ route('pengguna.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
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

    {{-- Modal Tambah & Edit (Pastikan kode modal Anda ada di sini, seperti yang saya berikan sebelumnya) --}}
    {{-- Saya ringkas agar tidak terlalu panjang, tapi paste kode Modal Tambah & Edit di sini --}}
    
    <div x-show="showAddModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 relative" @click.away="showAddModal = false">
            <h3 class="text-lg font-bold mb-4">Tambah Pengguna</h3>
            <form action="{{ route('pengguna.store') }}" method="POST">
                @csrf
                <div class="space-y-3">
                    <input type="text" name="name" class="w-full border rounded-lg px-3 py-2" placeholder="Nama" required>
                    <input type="text" name="username" class="w-full border rounded-lg px-3 py-2" placeholder="Username" required>
                    <input type="email" name="email" class="w-full border rounded-lg px-3 py-2" placeholder="Email" required>
                    <select name="role" class="w-full border rounded-lg px-3 py-2">
                        <option value="Admin">Admin</option>
                        <option value="Manajer Produksi">Manajer Produksi</option>
                        <option value="Staff Gudang">Staff Gudang</option>
                        <option value="Operator Produksi">Operator Produksi</option>
                    </select>
                    <input type="password" name="password" class="w-full border rounded-lg px-3 py-2" placeholder="Password" required>
                </div>
                <div class="mt-4 flex justify-end gap-2">
                    <button type="button" @click="showAddModal = false" class="px-4 py-2 border rounded">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-black text-white rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="showEditModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 relative" @click.away="showEditModal = false">
            <h3 class="text-lg font-bold mb-4">Edit Pengguna</h3>
            <form :action="'{{ url('master/pengguna') }}/' + editData.id" method="POST">
                @csrf @method('PUT')
                <div class="space-y-3">
                    <input type="text" name="name" x-model="editData.name" class="w-full border rounded-lg px-3 py-2" required>
                    <input type="text" name="username" x-model="editData.username" class="w-full border rounded-lg px-3 py-2" required>
                    <input type="email" name="email" x-model="editData.email" class="w-full border rounded-lg px-3 py-2" required>
                    <select name="role" x-model="editData.role" class="w-full border rounded-lg px-3 py-2">
                        <option value="Admin">Admin</option>
                        <option value="Manajer Produksi">Manajer Produksi</option>
                        <option value="Staff Gudang">Staff Gudang</option>
                        <option value="Operator Produksi">Operator Produksi</option>
                    </select>
                    <input type="password" name="password" class="w-full border rounded-lg px-3 py-2" placeholder="Password Baru (Opsional)">
                </div>
                <div class="mt-4 flex justify-end gap-2">
                    <button type="button" @click="showEditModal = false" class="px-4 py-2 border rounded">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-black text-white rounded">Update</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection