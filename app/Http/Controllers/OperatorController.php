<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\ProductionLog;

class OperatorController extends Controller
{
    // 1. DASHBOARD OPERATOR 
    public function dashboard() {
        $today = date('Y-m-d');

        // A. Ambil Jadwal Produksi yang Aktif HARI INI (Dari Manajer)
        // Logika: Hari ini harus berada di antara Tanggal Mulai dan Selesai
        $todays_schedules = DB::table('production_schedules')
            ->join('products', 'production_schedules.product_id', '=', 'products.id')
            ->select('production_schedules.*', 'products.name as product_name')
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->whereIn('status', ['Terjadwal', 'Sedang Berjalan'])
            ->get();

        // B. Hitung Angka Statistik
        $target_hari_ini = $todays_schedules->sum('target_qty');

        $logs_today = DB::table('production_logs')->whereDate('date', $today)->get();
        $produksi_hari_ini = $logs_today->sum('realization');
        $barang_reject = $logs_today->sum('reject');

        // Hitung Efisiensi (Realisasi / Target Manajer)
        $efisiensi = $target_hari_ini > 0 
            ? round(($produksi_hari_ini / $target_hari_ini) * 100) 
            : 0;

        $stats = [
            'produksi_hari_ini' => $produksi_hari_ini,
            'target_hari_ini'   => $target_hari_ini,
            'barang_reject'     => $barang_reject,
            'efisiensi'         => $efisiensi . '%'
        ];

        // C. Cek Notifikasi Stok (Agar operator tahu jika bahan mau habis)
        $stok_menipis = \App\Models\Material::whereColumn('stock', '<=', 'min_stock')->count();

        return view('operator.dashboard', compact('stats', 'todays_schedules', 'stok_menipis'));
    }

    // 2. INPUT HASIL PRODUKSI
    public function inputHasil() {
        $products = Product::all();
        // Riwayat input hari ini
        $history = DB::table('production_logs')
            ->join('products', 'production_logs.product_id', '=', 'products.id')
            ->select('production_logs.*', 'products.name as product_name')
            ->whereDate('date', date('Y-m-d'))
            ->orderBy('created_at', 'desc')
            ->get();

        return view('operator.input-hasil', compact('products', 'history'));
    }

    public function storeHasil(Request $request) {
        // 1. Simpan Log Produksi
        // Asumsi target harian per input adalah statis atau input manual. 
        // Di sistem real, target diambil dari Jadwal Produksi.
        $target_per_batch = 100; 

        DB::table('production_logs')->insert([
            'date' => now(),
            'product_id' => $request->product_id,
            'target' => $target_per_batch, 
            'realization' => $request->realization,
            'reject' => $request->reject,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Update Stok Produk Jadi (Opsional: Tambah stok otomatis)
        $product = Product::find($request->product_id);
        $product->increment('stock', $request->realization);

        return redirect()->back()->with('success', 'Hasil produksi berhasil disimpan.');
    }

    // 3. LAPOR MASALAH
    public function laporMasalah() {
        // Riwayat laporan user ini
        $history = DB::table('production_issues')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('operator.lapor-masalah', compact('history'));
    }

    public function storeMasalah(Request $request) {
        DB::table('production_issues')->insert([
            'date' => now(),
            'issue_type' => $request->issue_type,
            'description' => $request->description,
            'priority' => $request->priority,
            'user_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Laporan masalah berhasil dikirim.');
    }
}