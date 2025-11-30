<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// PENTING: Import Model agar bisa baca database
use App\Models\User;
use App\Models\Material;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil Jumlah Data Real-time (Untuk Kartu Ringkasan)
        $stats = [
            'pengguna' => User::count(),        // Menghitung total user
            'bahan_baku' => Material::count(),  // Menghitung total jenis bahan baku
            'produk_jadi' => Product::count(),  // Menghitung total jenis produk
            'supplier' => Supplier::count(),    // Menghitung total supplier
        ];

        // 2. Data Notifikasi (Logika Sederhana)
        // Cek bahan baku yang stoknya di bawah stok minimal
        $stok_menipis = Material::whereColumn('stock', '<=', 'min_stock')->count();
        
        // Data Aktivitas (Bisa diambil dari transaksi gudang/log produksi)
        // Ini contoh mengambil 3 transaksi terakhir dari gudang sebagai aktivitas
        $activities = DB::table('material_transactions')
                        ->join('materials', 'material_transactions.material_id', '=', 'materials.id')
                        ->select('material_transactions.*', 'materials.name as material_name')
                        ->orderBy('created_at', 'desc')
                        ->limit(3)
                        ->get();

        return view('admin.dashboard', compact('stats', 'stok_menipis', 'activities'));
    }
}