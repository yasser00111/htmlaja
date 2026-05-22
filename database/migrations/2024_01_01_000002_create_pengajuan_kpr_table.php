<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_kpr', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pengajuan')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama');
            $table->string('nik', 16);
            $table->string('email');
            $table->string('nomor_hp', 15);
            $table->text('alamat');
            $table->string('pekerjaan');
            $table->decimal('penghasilan', 15, 2);
            $table->decimal('harga_rumah', 15, 2);
            $table->decimal('dp', 15, 2);
            $table->integer('tenor');
            $table->decimal('bunga', 5, 2);
            $table->decimal('cicilan_per_bulan', 15, 2)->nullable();
            $table->decimal('total_pembayaran', 15, 2)->nullable();
            $table->string('ktp')->nullable();
            $table->string('slip_gaji')->nullable();
            $table->enum('status', ['pending', 'diproses', 'disetujui', 'ditolak'])->default('pending');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_kpr');
    }
};
