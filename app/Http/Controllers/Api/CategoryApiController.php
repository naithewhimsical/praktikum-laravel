<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CategoryProduct;

class CategoryApiController extends Controller
{
    // Menampilkan semua kategori
    public function index()
    {
        $kategori = CategoryProduct::all();

        return response()->json([
            'success' => true,
            'message' => 'Daftar kategori berhasil diambil',
            'data' => $kategori
        ], 200);
    }

    // Menampilkan detail kategori
    public function show($id)
    {
        $kategori = CategoryProduct::find($id);

        if (!$kategori) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail kategori berhasil diambil',
            'data' => $kategori
        ], 200);
    }
}
