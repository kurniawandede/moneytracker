<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WalletController extends Controller
{
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //ambil semua data transaksi
        $data = Wallet::all();
       
        return response()->json([
            'success' => true,
            'message' => 'Data retrieved successfully',
            'data' => $data
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. VALIDASI DULU sebelum save
        $validator = Validator::make(
            $request->all(),
            [
                'name_wallet' => 'required|string|max:255',
                'no_rekening' => 'required|string|unique:wallet,no_rekening|max:255',
                'total_saldo' => 'required|numeric|min:0',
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
        $dataWallet = new Wallet;
        $dataWallet->name_wallet = $request->name_wallet;
        $dataWallet->no_rekening = $request->no_rekening;
        $dataWallet->total_saldo = $request->total_saldo;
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
        $wallet = Wallet::find($id);
        
        if (!$wallet) {
            return response()->json([
                'success' => false,
                'message' => 'Wallet not found'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Wallet retrieved successfully',
            'data' => $wallet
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
                'name_wallet' => 'sometimes|required|string|max:255',
                'no_rekening' => 'sometimes|required|string|unique:wallet,no_rekening,'.$id.'|max:255',
                'total_saldo' => 'sometimes|required|numeric|min:0',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Cari wallet
        $wallet = Wallet::find($id);
        
        if (!$wallet) {
            return response()->json([
                'success' => false,
                'message' => 'Wallet not found'
            ], 404);
        }
        
        // Update data
        if ($request->has('name_wallet')) {
            $wallet->name_wallet = $request->name_wallet;
        }
        if ($request->has('no_rekening')) {
            $wallet->no_rekening = $request->no_rekening;
        }
        if ($request->has('total_saldo')) {
            $wallet->total_saldo = $request->total_saldo;
        }
        
        $wallet->save();

        return response()->json([
            'success' => true,
            'message' => 'Wallet updated successfully',
            'data' => $wallet
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $wallet = Wallet::find($id);
        
        if (!$wallet) {
            return response()->json([
                'success' => false,
                'message' => 'Wallet not found'
            ], 404);
        }
        
        $wallet->delete();

        return response()->json([
            'success' => true,
            'message' => 'Wallet deleted successfully'
        ], 200);
    }
}