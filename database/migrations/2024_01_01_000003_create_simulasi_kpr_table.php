<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simulasi_kpr', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('harga_rumah', 15, 2);
            $table->decimal('dp', 15, 2);
            $table->decimal('dp_persen', 5, 2)->nullable();
            $table->integer('tenor');
            $table->decimal('bunga', 5, 2);
            $table->decimal('penghasilan', 15, 2)->nullable();
            $table->decimal('pokok_pinjaman', 15, 2);
            $table->decimal('cicilan_per_bulan', 15, 2);
            $table->decimal('total_bunga', 15, 2);
            $table->decimal('total_pembayaran', 15, 2);
            $table->decimal('persen_kemampuan', 5, 2)->nullable();
            $table->enum('status_kelayakan', ['layak', 'tidak_layak'])->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simulasi_kpr');
    }
};
