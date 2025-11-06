<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    /** @use HasFactory<\Database\Factories\TransactionFactory> */
        use HasFactory;
    

    protected $fillable = [
        'wallet_id',
        'category_id',
        'amount',
        'description',
        'transaction_date',  
    ];
    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'date',
    ];
    
    
    // ========================================
    // RELATIONSHIPS - INI YANG PENTING!
    // ========================================
    
    /**
     * Transaction belongs to Wallet
     * 
     * Relasi: 1 Transaction milik 1 Wallet
     */
    public function wallet()
    {
        return $this->belongsTo(Wallet::class, 'wallet_id');
    }
    
    /**
     * Transaction belongs to Category
     * 
     * Relasi: 1 Transaction milik 1 Category
     */
    public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id');
    }
    
    
    // ========================================
    // ACCESSOR
    // ========================================
    
    /**
     * Get type dari category (income/expense)
     */
    public function getTypeAttribute()
    {
        return $this->category ? $this->category->type : null;
    }
    
    
    // ========================================
    // SCOPES
    // ========================================
    
    /**
     * Scope: Filter income transactions
     */
    public function scopeIncome($query)
    {
        return $query->whereHas('category', function($q) {
            $q->where('type', 'income');
        });
    }
    
    /**
     * Scope: Filter expense transactions
     */
    public function scopeExpense($query)
    {
        return $query->whereHas('category', function($q) {
            $q->where('type', 'expense');
        });
    }
    
    /**
     * Scope: Filter by wallet
     */
    public function scopeByWallet($query, $walletId)
    {
        return $query->where('wallet_id', $walletId);
    }
    
    /**
     * Scope: This month transactions
     */
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('transaction_date', now()->month)
                     ->whereYear('transaction_date', now()->year);
    }
    
     protected static function booted()
    {
        // Saat transaksi baru dibuat
        static::created(function ($transaction) {
            $wallet = $transaction->wallet;
            if (!$wallet || !$transaction->category) return;

            // Ambil tipe dari kategori (income / expense)
            $type = $transaction->category->type;

            if ($type === 'income') {
                $wallet->total_saldo += $transaction->amount;
            } elseif ($type === 'expense') {
                $wallet->total_saldo -= $transaction->amount;
            }

            $wallet->save();
        });

        // Saat transaksi dihapus (saldo dikembalikan)
        static::deleted(function ($transaction) {
            $wallet = $transaction->wallet;
            if (!$wallet || !$transaction->category) return;

            $type = $transaction->category->type;

            if ($type === 'income') {
                $wallet->total_saldo -= $transaction->amount;
            } elseif ($type === 'expense') {
                $wallet->total_saldo += $transaction->amount;
            }

            $wallet->save();
        });
    }
}

















































