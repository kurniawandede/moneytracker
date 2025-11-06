<?php

namespace App\Http\Controllers\Api;

use App\Models\Wallet;
use App\Models\Categories;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
      /**
     * ========================================
     * GET ALL TRANSACTIONS
     * ========================================
     * 
     * Endpoint: GET /api/transactions
     * 
     * Menampilkan semua transaksi dengan:
     * - Data wallet (relasi)
     * - Data category (relasi)
     * - Urut berdasarkan tanggal terbaru
     */
    public function index()
    {
        // Query: Ambil semua transaksi
        // with() = Eager loading (ambil relasi sekaligus, efisien)
        // orderBy() = Urutkan berdasarkan transaction_date descending (terbaru dulu)
        // get() = Execute query dan ambil semua data
        $transactions = Transaction::with(['wallet', 'category'])
                                   ->orderBy('transaction_date', 'desc')
                                   ->get();
        
        // Return JSON response
        // response()->json() = Helper untuk return JSON
        // Status 200 = OK (berhasil)
        return response()->json([
            'success' => true,
            'data' => $transactions
        ], 200);
    }

    /**
     * ========================================
     * CREATE NEW TRANSACTION
     * ========================================
     * 
     * Endpoint: POST /api/transactions
     * 
     * Body JSON:
     * {
     *   "wallet_id": 1,
     *   "category_id": 1,
     *   "amount": 10000000,
     *   "description": "Gaji November",
     *   "transaction_date": "2025-11-01"
     * }
     */
    public function store(Request $request)
    {
        // STEP 1: VALIDASI INPUT
        // ========================================
        
        // Validator::make() = Buat validator
        // $request->all() = Ambil semua input dari request
        $validator = Validator::make($request->all(), [
            // Rules validasi:
            'wallet_id' => 'required|exists:wallet,id',           // Wajib diisi, harus ada di tabel wallet
            'category_id' => 'required|exists:categories,id',     // Wajib diisi, harus ada di tabel categories
            'amount' => 'required|numeric|min:0',                 // Wajib diisi, harus angka, minimal 0
            'description' => 'nullable|string',                   // Boleh kosong, harus string
            'transaction_date' => 'required|date',                // Wajib diisi, harus format date
        ]);

        // Cek apakah validasi gagal
        if ($validator->fails()) {
            // Return error 422 (Unprocessable Entity)
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()  // Kirim detail error
            ], 422);
        }

        // STEP 2: CREATE TRANSACTION
        // ========================================
        
        // DB::beginTransaction() = Mulai database transaction
        // Gunanya: Kalau ada error, semua perubahan di-rollback (dibatalkan)
        DB::beginTransaction();
        
        try {
            // Transaction::create() = Insert data baru ke tabel transactions
            // $request->all() = Ambil semua input (sudah divalidasi)
            $transaction = Transaction::create($request->all());
            
            // load() = Load relasi wallet dan category ke object transaction
            // Jadi di response nanti ada data wallet dan category-nya
            $transaction->load(['wallet', 'category']);
            
            // STEP 3: UPDATE WALLET BALANCE (OPTIONAL - Tergantung kebutuhan)
            // ========================================
            
            // Ambil data wallet
            $wallet = Wallet::find($request->wallet_id);
            
            // Cek tipe transaksi dari category
            $category = Categories::find($request->category_id);
            
            if ($category->type === 'income') {
                // Kalau income, tambah saldo wallet
                // $wallet->total_saldo += $request->amount;
            } else {
                // Kalau expense, kurangi saldo wallet
                // $wallet->total_saldo -= $request->amount;
            }
            
            // Save perubahan wallet (kalau pakai fitur update saldo)
            // $wallet->save();
            
            // DB::commit() = Simpan semua perubahan ke database
            // Kalau sampai sini tanpa error, semua data berhasil disimpan
            DB::commit();
            
            // STEP 4: RETURN SUCCESS RESPONSE
            // ========================================
            return response()->json([
                'success' => true,
                'message' => 'Transaction created successfully',
                'data' => $transaction
            ], 201);  // Status 201 = Created (data berhasil dibuat)
            
        } catch (\Exception $e) {
            // Kalau ada error, rollback semua perubahan
            DB::rollBack();
            
            // Return error response
            return response()->json([
                'success' => false,
                'message' => 'Failed to create transaction',
                'error' => $e->getMessage()  // Detail error untuk debugging
            ], 500);  // Status 500 = Internal Server Error
        }
    }

    /**
     * ========================================
     * GET SINGLE TRANSACTION
     * ========================================
     * 
     * Endpoint: GET /api/transactions/{id}
     * 
     * Parameter: {id} = ID transaksi yang mau dilihat
     */
    public function show($id)
    {
        // Transaction::with() = Query dengan eager loading
        // find($id) = Cari data berdasarkan ID
        $transaction = Transaction::with(['wallet', 'category'])->find($id);
        
        // Cek apakah data ditemukan
        if (!$transaction) {
            // Return error 404 (Not Found)
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found'
            ], 404);
        }
        
        // Return data transaksi
        return response()->json([
            'success' => true,
            'data' => $transaction
        ], 200);
    }

    /**
     * ========================================
     * UPDATE TRANSACTION
     * ========================================
     * 
     * Endpoint: PUT/PATCH /api/transactions/{id}
     * 
     * Body JSON: (field yang mau diupdate saja)
     * {
     *   "amount": 15000000,
     *   "description": "Gaji + Bonus"
     * }
     */
    public function update(Request $request, $id)
    {
        // STEP 1: FIND TRANSACTION
        // ========================================
        
        // Cari transaksi berdasarkan ID
        $transaction = Transaction::find($id);
        
        // Cek apakah transaksi ditemukan
        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found'
            ], 404);
        }
        
        // STEP 2: VALIDASI INPUT
        // ========================================
        
        // 'sometimes' = Rule hanya apply kalau field ada di request
        // Jadi tidak wajib kirim semua field, hanya yang mau diupdate
        $validator = Validator::make($request->all(), [
            'wallet_id' => 'sometimes|required|exists:wallet,id',
            'category_id' => 'sometimes|required|exists:categories,id',
            'amount' => 'sometimes|required|numeric|min:0',
            'description' => 'nullable|string',
            'transaction_date' => 'sometimes|required|date',
        ]);

        // Cek validasi
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // STEP 3: UPDATE TRANSACTION
        // ========================================
        
        DB::beginTransaction();
        
        try {
            // Simpan data lama (untuk rollback wallet balance kalau perlu)
            $oldAmount = $transaction->amount;
            $oldCategoryId = $transaction->category_id;
            
            // update() = Update data di database
            // $request->all() = Ambil semua input dari request
            // Hanya field yang ada di request yang akan diupdate
            $transaction->update($request->all());
            
            // Load ulang relasi
            $transaction->load(['wallet', 'category']);
            
            // STEP 4: UPDATE WALLET BALANCE (OPTIONAL)
            // ========================================
            
            // Logic update saldo wallet kalau amount atau category berubah
            // (Implementasi tergantung kebutuhan)
            
            DB::commit();
            
            // Return success response
            return response()->json([
                'success' => true,
                'message' => 'Transaction updated successfully',
                'data' => $transaction
            ], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update transaction',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * ========================================
     * DELETE TRANSACTION
     * ========================================
     * 
     * Endpoint: DELETE /api/transactions/{id}
     */
    public function destroy($id)
    {
        // STEP 1: FIND TRANSACTION
        // ========================================
        
        $transaction = Transaction::find($id);
        
        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found'
            ], 404);
        }
        
        // STEP 2: DELETE TRANSACTION
        // ========================================
        
        DB::beginTransaction();
        
        try {
            // Simpan data untuk rollback wallet balance
            $amount = $transaction->amount;
            $walletId = $transaction->wallet_id;
            $categoryType = $transaction->category->type;
            
            // delete() = Hapus data dari database
            $transaction->delete();
            
            // STEP 3: UPDATE WALLET BALANCE (OPTIONAL)
            // ========================================
            
            // Kembalikan saldo wallet
            // $wallet = Wallet::find($walletId);
            // if ($categoryType === 'income') {
            //     $wallet->total_saldo -= $amount;  // Kurangi karena income dihapus
            // } else {
            //     $wallet->total_saldo += $amount;  // Tambah karena expense dihapus
            // }
            // $wallet->save();
            
            DB::commit();
            
            // Return success response
            return response()->json([
                'success' => true,
                'message' => 'Transaction deleted successfully'
            ], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete transaction',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    
    // ========================================
    // CUSTOM METHODS (Fitur Tambahan)
    // ========================================
    
    /**
     * GET INCOME TRANSACTIONS ONLY
     * 
     * Endpoint: GET /api/transactions/income
     */
    public function income()
    {
        // income() = Scope yang dibuat di Model Transaction
        // Hanya ambil transaksi dengan category type = 'income'
        $transactions = Transaction::income()
                                   ->with(['wallet', 'category'])
                                   ->orderBy('transaction_date', 'desc')
                                   ->get();
        
        return response()->json([
            'success' => true,
            'data' => $transactions
        ], 200);
    }
    
    /**
     * GET EXPENSE TRANSACTIONS ONLY
     * 
     * Endpoint: GET /api/transactions/expense
     */
    public function expense()
    {
        // expense() = Scope yang dibuat di Model Transaction
        // Hanya ambil transaksi dengan category type = 'expense'
        $transactions = Transaction::expense()
                                   ->with(['wallet', 'category'])
                                   ->orderBy('transaction_date', 'desc')
                                   ->get();
        
        return response()->json([
            'success' => true,
            'data' => $transactions
        ], 200);
    }
    
    /**
     * GET TRANSACTIONS BY WALLET
     * 
     * Endpoint: GET /api/transactions/wallet/{wallet_id}
     */
    public function byWallet($walletId)
    {
        // Cek apakah wallet ada
        $wallet = Wallet::find($walletId);
        
        if (!$wallet) {
            return response()->json([
                'success' => false,
                'message' => 'Wallet not found'
            ], 404);
        }
        
        // byWallet() = Scope yang dibuat di Model Transaction
        // Ambil transaksi dengan wallet_id tertentu
        $transactions = Transaction::byWallet($walletId)
                                   ->with(['wallet', 'category'])
                                   ->orderBy('transaction_date', 'desc')
                                   ->get();
        
        return response()->json([
            'success' => true,
            'data' => [
                'wallet' => $wallet,
                'transactions' => $transactions
            ]
        ], 200);
    }
    
    /**
     * GET SUMMARY (Total Income, Expense, Balance)
     * 
     * Endpoint: GET /api/transactions/summary
     */
    public function summary()
    {
        // whereHas() = Filter transaksi berdasarkan relasi category
        // sum() = Hitung total amount
        
        // Total income
        $totalIncome = Transaction::whereHas('category', function($q) {
            $q->where('type', 'income');
        })->sum('amount');
        
        // Total expense
        $totalExpense = Transaction::whereHas('category', function($q) {
            $q->where('type', 'expense');
        })->sum('amount');
        
        // Balance (selisih income - expense)
        $balance = $totalIncome - $totalExpense;
        
        // Count transaksi
        $totalTransactions = Transaction::count();
        $totalIncomeTransactions = Transaction::income()->count();
        $totalExpenseTransactions = Transaction::expense()->count();
        
        return response()->json([
            'success' => true,
            'data' => [
                'summary' => [
                    'total_income' => $totalIncome,
                    'total_expense' => $totalExpense,
                    'balance' => $balance,
                ],
                'transactions_count' => [
                    'total' => $totalTransactions,
                    'income' => $totalIncomeTransactions,
                    'expense' => $totalExpenseTransactions,
                ]
            ]
        ], 200);
    }
    
    /**
     * GET THIS MONTH TRANSACTIONS
     * 
     * Endpoint: GET /api/transactions/this-month
     */
    public function thisMonth()
    {
        // thisMonth() = Scope di Model Transaction
        // Hanya ambil transaksi bulan ini
        $transactions = Transaction::thisMonth()
                                   ->with(['wallet', 'category'])
                                   ->orderBy('transaction_date', 'desc')
                                   ->get();
        
        // Hitung summary bulan ini
        $totalIncome = Transaction::thisMonth()->income()->sum('amount');
        $totalExpense = Transaction::thisMonth()->expense()->sum('amount');
        $balance = $totalIncome - $totalExpense;
        
        return response()->json([
            'success' => true,
            'data' => [
                'summary' => [
                    'total_income' => $totalIncome,
                    'total_expense' => $totalExpense,
                    'balance' => $balance,
                ],
                'transactions' => $transactions
            ]
        ], 200);
    }

}
