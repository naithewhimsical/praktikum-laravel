<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\CategoryProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryApiController extends Controller
{
    // GET: Menampilkan semua kategori
    public function index()
    {
        $kategori = CategoryProduct::with('products')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar kategori berhasil diambil',
            'data' => CategoryResource::collection($kategori)
        ], 200);
    }

    // POST: Menambahkan kategori
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_name' => 'required|string|max:50',
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $kategori = CategoryProduct::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil ditambahkan',
            'data' => new CategoryResource($kategori)
        ], 201);
    }

    // GET: Menampilkan detail kategori
    public function show($id)
    {
        $kategori = CategoryProduct::with('products')->find($id);

        if (!$kategori) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail kategori berhasil diambil',
            'data' => new CategoryResource($kategori)
        ], 200);
    }

    // PUT/PATCH: Memperbarui kategori
    public function update(Request $request, $id)
    {
        $kategori = CategoryProduct::find($id);

        if (!$kategori) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'category_name' => 'sometimes|required|string|max:50',
            'description' => 'sometimes|required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $kategori->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil diperbarui',
            'data' => new CategoryResource($kategori)
        ], 200);
    }

    // DELETE: Menghapus kategori
public function destroy($id)
{
    $kategori = CategoryProduct::find($id);

    if (!$kategori) {
        return response()->json([
            'success' => false,
            'message' => 'Kategori tidak ditemukan'
        ], 404);
    }

    // Cek apakah kategori masih digunakan produk
    if ($kategori->products()->exists()) {
        return response()->json([
            'success' => false,
            'message' => 'Kategori tidak dapat dihapus karena masih digunakan oleh produk'
        ], 422);
    }

    $kategori->delete();

    return response()->json([
        'success' => true,
        'message' => 'Kategori berhasil dihapus'
    ], 200);
}
}