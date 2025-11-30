<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Material;
use App\Models\ProductionLog;
use App\Models\ProductionSchedule; // Pastikan buat Model ini nanti (langkah opsional, atau pakai DB facade)
use DB;

class ManagerController extends Controller
{
    public function dashboard() {
        // --- BAGIAN A: STATISTIK KARTU (KODE LAMA TETAP DIPAKAI) ---
        $jadwal_aktif = DB::table('production_schedules')
            ->whereIn('status', ['Terjadwal', 'Sedang Berjalan'])
            ->count();

        $logs_today = DB::table('production_logs')->whereDate('date', date('Y-m-d'))->get();
        $produksi_hari_ini = $logs_today->sum('realization');

        $total_materials = \App\Models\Material::count(); // Pakai Model namespace lengkap jika perlu
        if ($total_materials > 0) {
            $safe_materials = \App\Models\Material::whereColumn('stock', '>', 'min_stock')->count();
            $ketersediaan_bahan = round(($safe_materials / $total_materials) * 100);
        } else {
            $ketersediaan_bahan = 0;
        }

        $total_target_today = $logs_today->sum('target');
        if ($total_target_today > 0) {
            $efisiensi = round(($produksi_hari_ini / $total_target_today) * 100);
        } else {
            $efisiensi = 0;
        }

        $stats = [
            'jadwal_aktif'       => $jadwal_aktif,
            'produksi_hari_ini'  => $produksi_hari_ini,
            'ketersediaan_bahan' => $ketersediaan_bahan . '%',
            'efisiensi'          => $efisiensi . '%'
        ];

        // --- BAGIAN B: TAMBAHAN UNTUK BAWAH DASHBOARD (BARU) ---
        
        // 1. Ambil 5 Jadwal yang sedang berjalan / akan berjalan
        $active_schedules = DB::table('production_schedules')
            ->join('products', 'production_schedules.product_id', '=', 'products.id')
            ->select('production_schedules.*', 'products.name as product_name')
            ->whereIn('status', ['Terjadwal', 'Sedang Berjalan'])
            ->orderBy('start_date', 'asc')
            ->limit(5)
            ->get();

        // 2. Ambil 3 Masalah Terbaru yang dilaporkan Operator
        // (Pastikan Anda sudah menjalankan migrasi tabel production_issues sebelumnya)
        $recent_issues = DB::table('production_issues')
            ->join('users', 'production_issues.user_id', '=', 'users.id')
            ->select('production_issues.*', 'users.name as reporter_name')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        return view('manager.dashboard', compact('stats', 'active_schedules', 'recent_issues'));
    }

    // 2. JADWAL PRODUKSI
    public function jadwal() {
        // 1. Ambil Data Jadwal (Join dengan tabel products untuk dapat nama)
        $schedules = DB::table('production_schedules')
            ->join('products', 'production_schedules.product_id', '=', 'products.id')
            ->select('production_schedules.*', 'products.name as product_name')
            ->orderBy('created_at', 'desc')
            ->get();

        // 2. AMBIL DATA PRODUK UNTUK DROPDOWN (INI BAGIAN PENTINGNYA)
        $products = Product::all(); 
            
        // Kirim $schedules DAN $products ke view
        return view('manager.jadwal-produksi', compact('schedules', 'products'));
    }

    public function storeJadwal(Request $request) {
        // Simpan jadwal baru
        DB::table('production_schedules')->insert([
            'code' => 'JP'.rand(1000,9999),
            'product_id' => $request->product_id,
            'target_qty' => $request->target_qty,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'Terjadwal',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return redirect()->back()->with('success', 'Jadwal berhasil dibuat');
    }

    // 3. PANTAU KETERSEDIAAN BAHAN (TERINTEGRASI)
    public function ketersediaan() {
        // A. Ambil semua bahan baku dari DB
        $materials = Material::all();

        // B. Ambil Jadwal Produksi yang Aktif (Belum Selesai)
        $activeSchedules = DB::table('production_schedules')
                            ->whereIn('status', ['Terjadwal', 'Sedang Berjalan'])
                            ->get();

        // C. Simulasi "Resep" (Bill of Materials)
        // Format: [Product_ID => [Material_Code => Jumlah_Per_Unit]]
        // Contoh: Produk ID 1 butuh 0.5 Kg BB001 dan 0.2 Kg BB004
        $recipes = [
            1 => ['BB001' => 0.5, 'BB004' => 0.1], // Bearing Housing
            2 => ['BB002' => 0.3],                 // Shaft Coupler
            3 => ['BB001' => 0.2, 'BB005' => 0.1], // Gear Assembly
        ];

        // D. Proses Analisis
        $analysis = [];
        $summary = [
            'tersedia' => 0,
            'cukup' => 0,
            'kurang' => 0
        ];

        foreach ($materials as $mat) {
            $total_needed = 0;

            // Hitung kebutuhan berdasarkan jadwal aktif
            foreach ($activeSchedules as $schedule) {
                // Cek apakah produk ini butuh material ini (berdasarkan resep)
                if (isset($recipes[$schedule->product_id]) && isset($recipes[$schedule->product_id][$mat->code])) {
                    $qty_per_unit = $recipes[$schedule->product_id][$mat->code];
                    $total_needed += ($schedule->target_qty * $qty_per_unit);
                }
            }

            // Hitung Selisih
            $selisih = $mat->stock - $total_needed;

            // Tentukan Status
            if ($selisih < 0) {
                $status = 'Kurang';
                $summary['kurang']++;
            } elseif ($selisih < 20) { // Jika sisa stok tipis (kurang dari 20)
                $status = 'Cukup'; // Warning
                $summary['cukup']++;
            } else {
                $status = 'Tersedia';
                $summary['tersedia']++;
            }

            // Masukkan ke array data
            $analysis[] = [
                'bahan' => $mat->name,
                'stok' => $mat->stock,
                'unit' => $mat->unit,
                'butuh' => $total_needed,
                'selisih' => $selisih,
                'status' => $status
            ];
        }

        return view('manager.pantau-ketersediaan', compact('analysis', 'summary'));
    }

    // 4. LAPORAN HASIL PRODUKSI
    public function laporanHasil() {
        // Ambil data real dari production_logs
        $logs = DB::table('production_logs')
            ->join('products', 'production_logs.product_id', '=', 'products.id')
            ->select('production_logs.*', 'products.name as product_name')
            ->orderBy('date', 'desc')
            ->get();
            
        return view('manager.laporan-hasil', compact('logs'));
    }

    // 5. LAPORAN EFISIENSI
    // 5. LAPORAN EFISIENSI (TERINTEGRASI)
    public function laporanEfisiensi() {
        // A. Definisikan Resep Standar (Kg per Unit Produk)
        // Format: [Product_ID => ['material_code' => 'BBxxx', 'amount' => 0.5]]
        $recipes = [
            1 => ['material_code' => 'BB001', 'material_name' => 'Baja ST37', 'std_amount' => 0.5], // Bearing Housing
            2 => ['material_code' => 'BB002', 'material_name' => 'Aluminium 6061', 'std_amount' => 0.3], // Shaft Coupler
            3 => ['material_code' => 'BB001', 'material_name' => 'Baja ST37', 'std_amount' => 0.2], // Gear Assembly
        ];

        $data = [];
        $total_efficiency = 0;
        $count = 0;
        $total_savings = 0;

        // B. Ambil Data Produksi (Total Realisasi Produk)
        $products = Product::all();

        foreach ($products as $prod) {
            // Jika produk tidak punya resep di atas, skip
            if (!isset($recipes[$prod->id])) continue;

            $recipe = $recipes[$prod->id];

            // 1. Hitung Total Barang Jadi yang Dibuat
            $total_production = DB::table('production_logs')
                ->where('product_id', $prod->id)
                ->sum('realization');

            if ($total_production == 0) continue; // Skip jika belum ada produksi

            // 2. Hitung Target Pemakaian Bahan (Standar)
            $target_usage = $total_production * $recipe['std_amount'];

            // 3. Hitung Aktual Pemakaian Bahan (Dari Gudang)
            // Mencari transaksi keluar yang deskripsinya mengandung nama produk
            $actual_usage = DB::table('material_transactions')
                ->join('materials', 'material_transactions.material_id', '=', 'materials.id')
                ->where('type', 'out')
                ->where('materials.code', $recipe['material_code'])
                ->where('description', 'like', '%' . $prod->name . '%') 
                ->sum('amount');

            // Jika tidak ada data aktual (belum input gudang), kita simulasi agar tidak error div by zero
            // (Dalam aplikasi nyata, ini berarti efisiensi belum bisa dihitung)
            if ($actual_usage == 0) {
                $actual_usage = $target_usage; // Anggap sesuai target dulu
            }

            // 4. Hitung Efisiensi & Penghematan
            // Rumus: (Target / Aktual) * 100. Semakin sedikit aktual, semakin efisien.
            $efficiency = ($target_usage / $actual_usage) * 100;
            $savings = $target_usage - $actual_usage;

            $total_efficiency += $efficiency;
            $total_savings += $savings;
            $count++;

            $data[] = [
                'produk' => $prod->name,
                'bahan' => $recipe['material_name'],
                'target' => round($target_usage, 2),
                'aktual' => round($actual_usage, 2),
                'efisiensi' => round($efficiency, 1)
            ];
        }

        // C. Hitung Rata-rata
        $avg_efficiency = $count > 0 ? round($total_efficiency / $count, 1) : 0; // Default 0 jika data kosong
        $total_savings = round($total_savings, 2);

        return view('manager.laporan-efisiensi', compact('data', 'avg_efficiency', 'total_savings'));
    }
}
