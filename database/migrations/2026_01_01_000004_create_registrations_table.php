<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            // PII: NIK otomatis terenkripsi lewat cast 'encrypted' pada model Registration
            $table->text('nik');
            $table->boolean('attended')->default(false);
            $table->string('attendance_method', 20)->nullable();
            $table->timestamp('attended_at')->nullable();
            $table->string('certificate_code', 40)->nullable()->unique();
            $table->string('certificate_status', 20)->default('none');
            $table->string('certificate_path', 255)->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'event_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
