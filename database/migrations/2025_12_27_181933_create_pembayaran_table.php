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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->unsignedInteger('id_tagihan');
            $table->string('no_referensi', 100)->unique()->nullable()->comment('Nomor referensi unik pembayaran');
            $table->enum('metode_pembayaran', ['tunai', 'transfer_bank', 'e_wallet', 'qris', 'virtual_account'])->default('tunai');
            $table->string('bank_tujuan', 50)->nullable();
            $table->string('no_rekening', 50)->nullable();
            $table->string('nama_pengirim', 100)->nullable();
            $table->timestamp('tanggal_pembayaran')->useCurrent();
            $table->decimal('jumlah_bayar', 12, 2);
            $table->string('bukti_transfer', 200)->nullable();
            $table->enum('status_verifikasi', ['pending', 'verified', 'rejected'])->default('pending');
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('id_tagihan')->references('id_tagihan')->on('tagihan')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('verified_by')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');
            
            $table->index('id_tagihan');
            $table->index('tanggal_pembayaran');
            $table->index('status_verifikasi');
            $table->index('metode_pembayaran');
            $table->index('no_referensi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
