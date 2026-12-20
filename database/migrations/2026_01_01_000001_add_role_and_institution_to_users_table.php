<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('peserta')->after('password');
            $table->string('institution', 120)->nullable()->after('role');
            // Disimpan sebagai TEXT karena hasil enkripsi AES-256 Laravel lebih panjang dari 16 karakter
            $table->text('nik')->nullable()->after('institution');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'institution', 'nik']);
        });
    }
};
