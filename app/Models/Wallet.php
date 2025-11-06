<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
     use HasFactory;
     
    protected $table = "wallet";
    protected $fillable = ['name_wallet', 'no_rekening', 'total_saldo'];
    
    // Tambahkan ini:
    protected $casts = [
        'total_saldo' => 'decimal:2',
    ];
    
    /**
     * Wallet has many Transactions
     * 
     * Relasi: 1 Wallet punya banyak Transaction
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'wallet_id');
    }
}