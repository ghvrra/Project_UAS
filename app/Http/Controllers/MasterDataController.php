<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Material;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Support\Facades\Hash;

class MasterDataController extends Controller
{
    // ==========================
    // 1. MANAJEMEN PENGGUNA
    // ==========================
    public function pengguna() {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.data-pengguna', compact('users'));
    }

    public function storePengguna(Request $request) {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required',
            'role' => 'required'
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $request->status ?? 'Aktif',
        ]);

        return redirect()->back()->with('success', 'Pengguna berhasil ditambahkan');
    }

    public function updatePengguna(Request $request, $id) {
        $user = User::findOrFail($id);
        
        $data = $request->only(['name', 'username', 'email', 'role', 'status']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        return redirect()->back()->with('success', 'Pengguna berhasil diperbarui');
    }

    public function destroyPengguna($id) {
        User::destroy($id);
        return redirect()->back()->with('success', 'Pengguna berhasil dihapus');
    }


    // ==========================
    // 2. MANAJEMEN BAHAN BAKU
    // ==========================
    public function bahanBaku() {
        $materials = Material::orderBy('created_at', 'desc')->get();
        return view('admin.data-bahan-baku', compact('materials'));
    }

    public function storeBahanBaku(Request $request) {
        $code = 'BB' . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT); // Generate BB001 etc
        
        Material::create([
            'code' => $code,
            'name' => $request->name,
            'unit' => $request->unit,
            'stock' => $request->stock,
            'min_stock' => $request->min_stock,
        ]);

        return redirect()->back()->with('success', 'Bahan baku berhasil ditambahkan');
    }

    public function updateBahanBaku(Request $request, $id) {
        $material = Material::findOrFail($id);
        $material->update($request->all());
        return redirect()->back()->with('success', 'Bahan baku berhasil diperbarui');
    }

    public function destroyBahanBaku($id) {
        Material::destroy($id);
        return redirect()->back()->with('success', 'Bahan baku berhasil dihapus');
    }


    // ==========================
    // 3. MANAJEMEN PRODUK JADI
    // ==========================
    public function produkJadi() {
        $products = Product::orderBy('created_at', 'desc')->get();
        return view('admin.data-produk-jadi', compact('products'));
    }

    public function storeProduk(Request $request) {
        $code = 'PJ' . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);

        Product::create([
            'code' => $code,
            'name' => $request->name,
            'category' => $request->category,
            'unit' => $request->unit,
            'stock' => $request->stock,
        ]);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan');
    }

    public function updateProduk(Request $request, $id) {
        $product = Product::findOrFail($id);
        $product->update($request->all());
        return redirect()->back()->with('success', 'Produk berhasil diperbarui');
    }

    public function destroyProduk($id) {
        Product::destroy($id);
        return redirect()->back()->with('success', 'Produk berhasil dihapus');
    }


    // ==========================
    // 4. MANAJEMEN SUPPLIER
    // ==========================
    public function supplier() {
        $suppliers = Supplier::orderBy('created_at', 'desc')->get();
        return view('admin.data-supplier', compact('suppliers'));
    }

    public function storeSupplier(Request $request) {
        $code = 'SUP' . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);

        Supplier::create([
            'code' => $code,
            'name' => $request->name,
            'contact' => $request->contact,
            'email' => $request->email,
            'address' => $request->address,
        ]);

        return redirect()->back()->with('success', 'Supplier berhasil ditambahkan');
    }

    public function updateSupplier(Request $request, $id) {
        $supplier = Supplier::findOrFail($id);
        $supplier->update($request->all());
        return redirect()->back()->with('success', 'Supplier berhasil diperbarui');
    }

    public function destroySupplier($id) {
        Supplier::destroy($id);
        return redirect()->back()->with('success', 'Supplier berhasil dihapus');
    }
}