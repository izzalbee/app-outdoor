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
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 30)->unique();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('user_id')->constrained('users');
            $table->date('tanggal_sewa');
            $table->date('tanggal_rencana_kembali');
            $table->date('tanggal_dikembalikan')->nullable();
            $table->integer('total_biaya')->default(0);
            $table->integer('denda')->default(0);
            $table->enum('status', ['disewa', 'dikembalikan', 'terlambat'])->default('disewa');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
