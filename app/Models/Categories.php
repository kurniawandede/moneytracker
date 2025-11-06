<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    use HasFactory;
    protected $table = 'categories';
    
    protected $fillable = [
        'name_categori',
        'type',
    ];
    
    // Tambahkan ini:
    /**
     * Category has many Transactions
     * 
     * Relasi: 1 Category punya banyak Transaction
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'category_id');
    }
}