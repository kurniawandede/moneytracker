<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dashboard extends Model
{
protected $table = "dashboard";
protected $fillable = ['total_saldo', 'income', 'expense', 'kategori_habis', 'riwayat_transaksi'];
}
