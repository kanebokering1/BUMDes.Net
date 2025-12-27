<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id('id_tagihan');
            $table->unsignedInteger('id_langganan');
            $table->integer('tahun');
            $table->integer('bulan')->comment('Bulan tagihan (1-12)');
            $table->string('periode_label', 20)->comment('Contoh: "Januari 2025"');
            $table->decimal('jumlah_tagihan', 12, 2);
            $table->decimal('denda', 12, 2)->default(0);
            $table->decimal('total_tagihan', 12, 2)->virtualAs('jumlah_tagihan + denda')->comment('Total tagihan (otomatis)');
            $table->date('tanggal_tagihan')->default(DB::raw('CURRENT_DATE'));
            $table->date('tanggal_jatuh_tempo');
            $table->enum('status_pembayaran', ['belum_bayar', 'dibayar_sebagian', 'lunas', 'kadaluarsa'])->default('belum_bayar');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('id_langganan')->references('id_langganan')->on('langganan')->onUpdate('cascade')->onDelete('restrict');
            
            $table->index('id_langganan');
            $table->index(['tahun', 'bulan']);
            $table->index('status_pembayaran');
            $table->index('tanggal_jatuh_tempo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
