<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoriesController extends Controller
{
      

    public function index()
    {
        //ambil semua data transaksi
        $data = Categories::all();
       
        return response()->json([
            'success' => true,
            'message' => 'Data retrieved successfully',
            'data' => $data
        ], 201);
    }
 
    public function store(Request $request)
    {
        // 1. VALIDASI DULU sebelum save
        $validator = Validator::make(
            $request->all(),
            [
                'name_categori' => 'required|string|max:255',
                'type' => 'required|in:income,expense',
                
            ]
        );

        // 2. Cek jika validasi gagal
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // 3. Baru save data setelah validasi berhasil
        $dataWallet = new Categories();
        $dataWallet->name_categori = $request->name_categori;
        $dataWallet->type = $request->type;
        $dataWallet->save();

        // 4. Return response sukses dengan data yang sudah disimpan
        return response()->json([
            'success' => true,
            'message' => 'Wallet created successfully',
            'data' => $dataWallet
        ], 201);
    }

    /**
 * Display the specified resource.
 */
public function show(string $id)
{
    $category = Categories::find($id);
    
    if (!$category) {
        return response()->json([
            'success' => false,
            'message' => 'Category not found'
        ], 404);
    }
    
    return response()->json([
        'success' => true,
        'message' => 'Category retrieved successfully',
        'data' => $category
    ], 200);
}

/**
 * Update the specified resource in storage.
 */
public function update(Request $request, string $id)
{
    // Validasi
    $validator = Validator::make(
        $request->all(),
        [
            'name_categori' => 'sometimes|required|string|max:255',
            'type' => 'sometimes|required|in:income,expense',
        ]
    );

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    // Cari category
    $category = Categories::find($id);
    
    if (!$category) {
        return response()->json([
            'success' => false,
            'message' => 'Category not found'
        ], 404);
    }
    
    // Update data
    if ($request->has('name_categori')) {
        $category->name_categori = $request->name_categori;
    }
    if ($request->has('type')) {
        $category->type = $request->type;
    }
    
    $category->save();

    return response()->json([
        'success' => true,
        'message' => 'Category updated successfully',
        'data' => $category
    ], 200);
}

/**
 * Remove the specified resource from storage.
 */
public function destroy(string $id)
{
    $category = Categories::find($id);
    
    if (!$category) {
        return response()->json([
            'success' => false,
            'message' => 'Category not found'
        ], 404);
    }
    
    // Cek apakah category masih digunakan di transaksi
    $hasTransactions = $category->transactions()->exists();
    
    if ($hasTransactions) {
        return response()->json([
            'success' => false,
            'message' => 'Cannot delete category. It is still being used in transactions.'
        ], 409); // 409 Conflict
    }
    
    $category->delete();

    return response()->json([
        'success' => true,
        'message' => 'Category deleted successfully'
    ], 200);
}

}
