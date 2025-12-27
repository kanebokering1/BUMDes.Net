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
        Schema::create('langganan', function (Blueprint $table) {
            $table->id('id_langganan');
            $table->unsignedInteger('id_pelanggan');
            $table->unsignedInteger('id_paket');
            $table->date('tanggal_order');
            $table->date('tanggal_mulai');
            $table->date('tanggal_berakhir')->nullable();
            $table->enum('status', ['pending', 'aktif', 'suspend', 'expired', 'batal'])->default('pending');
            $table->text('catatan')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('id_paket')->references('id_paket')->on('paket_internet')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('created_by')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');
            
            $table->index('id_pelanggan');
            $table->index('id_paket');
            $table->index('status');
            $table->index('tanggal_order');
            $table->index(['id_pelanggan', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('langganan');
    }
};
