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
        Schema::create('data_kunjungans', function (Blueprint $table) {
            
            $table->id();
            //$table->foreignId('user_id');
            $table->string('nama_pengunjung');
            $table->foreignId('unit_id')->nullable();
            $table->text('nomor_telepon');
            $table->text('email');
            $table->text('alamat');
            $table->text('jumlah_tamu')->nullable();
            $table->json('nama_tamu')->nullable();
            $table->string('instansi_asal')->nullable();
            $table->datetime('tanggal_kunjungan')->nullable();
            $table->text('tujuan_kunjungan')->nullable();
            $table->string('swafoto')->nullable();
            $table->string('signature')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_kunjungans');
    }
};
