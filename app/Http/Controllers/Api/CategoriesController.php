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

}
