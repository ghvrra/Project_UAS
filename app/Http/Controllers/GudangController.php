<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Material;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class GudangController extends Controller
{
    // 1. DASHBOARD 
    public function dashboard() {
        // A. Statistik Kartu Atas
        $stats = [
            // Menjumlahkan total stok semua barang (misal: total Kg)
            'total_stok' => Material::sum('stock'), 
            
            // Hitung jumlah transaksi masuk hari ini
            'masuk_hari_ini' => DB::table('material_transactions')
                ->where('type', 'in')
                ->whereDate('date', date('Y-m-d'))
                ->count(),
            
            // Hitung jumlah transaksi keluar hari ini
            'keluar_hari_ini' => DB::table('material_transactions')
                ->where('type', 'out')
                ->whereDate('date', date('Y-m-d'))
                ->count(),
            
            // Hitung bahan yang stoknya <= batas minimal
            'stok_menipis' => Material::whereColumn('stock', '<=', 'min_stock')->count(),
        ];
        
        // B. Aktivitas Terbaru (Join tabel transaksi dengan material)
        $activities = DB::table('material_transactions')
            ->join('materials', 'material_transactions.material_id', '=', 'materials.id')
            ->select('material_transactions.*', 'materials.name as material_name')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('gudang.dashboard', compact('stats', 'activities'));
    }

    // 2. DATA BAHAN BAKU (Read Only / Edit Stok)
    public function bahanBaku() {
        $materials = Material::all();
        return view('gudang.bahan-baku', compact('materials'));
    }

    // 3. FORM PENERIMAAN (BARANG MASUK)
    public function penerimaan() {
        $suppliers = Supplier::all();
        $materials = Material::all();
        // Ambil riwayat masuk
        $history = DB::table('material_transactions')
                    ->where('type', 'in')
                    ->join('materials', 'material_transactions.material_id', '=', 'materials.id')
                    ->join('suppliers', 'material_transactions.supplier_id', '=', 'suppliers.id')
                    ->select('material_transactions.*', 'materials.name as material_name', 'suppliers.name as supplier_name')
                    ->orderBy('date', 'desc')->limit(5)->get();

        return view('gudang.penerimaan', compact('suppliers', 'materials', 'history'));
    }

    public function storePenerimaan(Request $request) {
        // 1. Simpan Transaksi
        DB::table('material_transactions')->insert([
            'date' => $request->date,
            'reference_no' => $request->reference_no,
            'type' => 'in',
            'material_id' => $request->material_id,
            'supplier_id' => $request->supplier_id,
            'amount' => $request->amount,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Tambah Stok Bahan Baku
        $material = Material::find($request->material_id);
        $material->increment('stock', $request->amount);

        return redirect()->back()->with('success', 'Penerimaan berhasil dicatat & stok bertambah.');
    }

    // 4. FORM PENGELUARAN (BARANG KELUAR)
    public function pengeluaran() {
        $materials = Material::all();
        // Ambil riwayat keluar
        $history = DB::table('material_transactions')
                    ->where('type', 'out')
                    ->join('materials', 'material_transactions.material_id', '=', 'materials.id')
                    ->select('material_transactions.*', 'materials.name as material_name')
                    ->orderBy('date', 'desc')->limit(5)->get();

        return view('gudang.pengeluaran', compact('materials', 'history'));
    }

    public function storePengeluaran(Request $request) {
        $material = Material::find($request->material_id);

        // Cek stok cukup atau tidak
        if($material->stock < $request->amount) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi!');
        }

        // 1. Simpan Transaksi
        DB::table('material_transactions')->insert([
            'date' => $request->date,
            'reference_no' => $request->reference_no,
            'type' => 'out',
            'material_id' => $request->material_id,
            'amount' => $request->amount,
            'description' => $request->description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Kurangi Stok Bahan Baku
        $material->decrement('stock', $request->amount);

        return redirect()->back()->with('success', 'Pengeluaran berhasil dicatat & stok berkurang.');
    }
}