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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('jabatan', ['admin', 'keuangan', 'operasional', 'customer_service', 'manajer'])
                  ->default('operasional')
                  ->after('remember_token');
            $table->string('no_hp', 30)->nullable()->after('jabatan');
            $table->string('alamat', 200)->nullable()->after('no_hp');
            $table->string('foto', 200)->nullable()->after('alamat');
            $table->boolean('is_active')->default(true)->after('foto');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
            
            $table->index('jabatan');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['jabatan']);
            $table->dropIndex(['is_active']);
            $table->dropColumn(['jabatan', 'no_hp', 'alamat', 'foto', 'is_active', 'last_login_at']);
        });
    }
};
