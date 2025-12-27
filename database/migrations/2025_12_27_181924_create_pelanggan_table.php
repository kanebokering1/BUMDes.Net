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
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id('id_pelanggan');
            $table->string('nama', 100);
            $table->string('akun', 50)->unique()->comment('Username untuk login WiFi/Hotspot');
            $table->string('password', 50)->nullable()->comment('Password WiFi (tidak di-hash, plain text)');
            $table->string('alamat', 200)->nullable();
            $table->string('no_hp', 30)->nullable();
            $table->string('nik', 20)->unique()->nullable()->comment('NIK KTP untuk verifikasi');
            $table->string('foto_ktp', 200)->nullable()->comment('Path foto KTP untuk verifikasi');
            $table->date('tanggal_daftar')->default(DB::raw('CURRENT_DATE'));
            $table->boolean('is_active')->default(true);
            $table->enum('status_verifikasi', ['pending', 'verified', 'rejected'])->default('pending');
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('nama');
            $table->index('akun');
            $table->index('no_hp');
            $table->index('nik');
            $table->index('is_active');
            $table->index('status_verifikasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};
