<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Material;
use App\Models\ProductionLog;
use App\Models\MaterialUsage;
use App\Models\Product;

class ReportController extends Controller
{
    // 1. Laporan Stok
    public function stok()
    {
        // Ambil semua data bahan baku
        // Kita mapping agar strukturnya sesuai dengan variable di View ($stocks)
        $materials = Material::all();
        
        $stocks = $materials->map(function($item) {
            return [
                'id' => $item->code,
                'nama' => $item->name,
                'stok_saat_ini' => $item->stock,
                'stok_minimal' => $item->min_stock,
                'satuan' => $item->unit,
                // Logika Status Stok
                'status' => $item->stock <= $item->min_stock ? 'Stok Menipis' : 'Stok Aman'
            ];
        });

        // Hitung Ringkasan untuk Kartu Atas
        $summary = [
            'total_item' => $materials->count() + Product::count(),
            'stok_menipis' => $materials->where('stock', '<=', 'min_stock')->count(), 
            // Note: where clause Eloquent untuk perbandingan kolom butuh raw query, 
            // tapi untuk collection filter sederhana bisa begini:
            'stok_aman' => $materials->filter(fn($i) => $i->stock > $i->min_stock)->count()
        ];

        return view('admin.laporan-stok', compact('summary', 'stocks'));
    }

    // 2. Laporan Produksi
    public function produksi()
    {
        $logs = ProductionLog::with('product')->orderBy('date', 'desc')->get();

        // Hitung Ringkasan Hari Ini
        $today = date('Y-m-d');
        $logsToday = $logs->where('date', $today);

        $summary = [
            'total_produksi' => $logsToday->sum('realization'),
            'target' => $logsToday->sum('target'),
            'reject' => $logsToday->sum('reject'),
        ];

        // Format data untuk tabel
        $production_logs = $logs->map(function($log) {
            // Hitung Efisiensi
            $efficiency = $log->target > 0 ? ($log->realization / $log->target) * 100 : 0;
            
            return [
                'tanggal' => \Carbon\Carbon::parse($log->date)->format('d/m/Y'),
                'produk' => $log->product ? $log->product->name : 'Unknown Product',
                'target' => $log->target,
                'realisasi' => $log->realization,
                'reject' => $log->reject,
                'efisiensi' => round($efficiency, 1) . '%'
            ];
        });

        return view('admin.laporan-produksi', compact('summary', 'production_logs'));
    }

    // 3. Laporan Penggunaan Bahan Baku
    public function penggunaan()
    {
        $usages = MaterialUsage::with('material')->orderBy('date', 'desc')->get();

        $usage_logs = $usages->map(function($usage) {
            return [
                'tanggal' => \Carbon\Carbon::parse($usage->date)->format('d/m/Y'),
                'bahan' => $usage->material ? $usage->material->name : 'Unknown Material',
                'jumlah' => $usage->amount,
                'satuan' => $usage->material ? $usage->material->unit : '',
                'untuk_produk' => $usage->product_name_context,
                'keterangan' => $usage->description
            ];
        });

        return view('admin.laporan-penggunaan-bahan-baku', compact('usage_logs'));
    }
}