<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    // Menampilkan semua produk
    public function index()
    {
        $produk = Product::all();

        return response()->json([
            'success' => true,
            'message' => 'Daftar produk berhasil diambil',
            'data' => $produk
        ], 200);
    }

    // Menampilkan detail produk
    public function show($id)
    {
        $produk = Product::find($id);

        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil diambil',
            'data' => $produk
        ], 200);
    }

    // Menambahkan produk
    public function store(Request $request)
    {
        $request->validate([
            'name_product' => 'required',
            'stock_product' => 'required|integer',
            'price_product' => 'required|numeric',
            'desc_product' => 'nullable',
            'id_category' => 'required|exists:category_product,id_category'
        ]);

        $produk = Product::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan',
            'data' => $produk
        ], 201);
    }

    // Memperbarui produk
    public function update(Request $request, $id)
    {
        $produk = Product::find($id);

        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        $produk->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diperbarui',
            'data' => $produk
        ], 200);
    }

    // Menghapus produk
    public function destroy($id)
    {
        $produk = Product::find($id);

        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        $produk->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus'
        ], 200);
    }
}
