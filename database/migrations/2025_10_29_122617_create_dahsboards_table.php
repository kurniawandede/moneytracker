<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dashboard', function (Blueprint $table) {
             $table->id();

            // Nilai total saldo saat ini (pakai decimal agar akurat untuk uang)
            $table->decimal('total_saldo', 15, 2)->default(0);

            // Pemasukan (income)
            $table->decimal('income', 15, 2)->default(0);

            // Pengeluaran (expense)
            $table->decimal('expense', 15, 2)->default(0);

            // Kategori pengeluaran atau transaksi
            $table->string('kategori_habis', 50);

            // Deskripsi atau catatan transaksi
            $table->text('riwayat_transaksi')->nullable();

            // Kolom created_at dan updated_at otomatis oleh Laravel
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dahsboard');
    }
};
