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
        Schema::create('paket_internet', function (Blueprint $table) {
            $table->id('id_paket');
            $table->string('nama_paket', 100);
            $table->integer('kecepatan_mbps')->comment('Kecepatan dalam Mbps');
            $table->string('kecepatan_label', 50)->nullable()->comment('Contoh: "10 Mbps"');
            $table->integer('kuota_gb')->nullable()->comment('Kuota bulanan dalam GB, NULL = unlimited');
            $table->decimal('harga', 12, 2);
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('harga');
            $table->index('kecepatan_mbps');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paket_internet');
    }
};
