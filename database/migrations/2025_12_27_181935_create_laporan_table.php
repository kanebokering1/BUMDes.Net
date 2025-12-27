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
        Schema::create('laporan', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->string('judul', 200);
            $table->enum('tipe_laporan', ['harian', 'mingguan', 'bulanan', 'tahunan', 'custom']);
            $table->date('periode_mulai');
            $table->date('periode_selesai');
            $table->integer('tahun');
            $table->integer('bulan')->nullable()->comment('Bulan 1-12, NULL jika bukan laporan bulanan');
            $table->decimal('total_pendapatan', 14, 2);
            $table->decimal('total_tagihan', 14, 2);
            $table->decimal('total_terbayar', 14, 2);
            $table->integer('total_transaksi');
            $table->integer('jumlah_pelanggan_aktif');
            $table->integer('jumlah_pelanggan_baru');
            $table->json('data_detail')->nullable();
            $table->unsignedBigInteger('dibuat_oleh');
            $table->timestamp('tanggal_dibuat')->useCurrent();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('dibuat_oleh')->references('id')->on('users')->onUpdate('cascade')->onDelete('restrict');
            
            $table->index(['periode_mulai', 'periode_selesai']);
            $table->index(['tahun', 'bulan']);
            $table->index('tipe_laporan');
            $table->index('dibuat_oleh');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
