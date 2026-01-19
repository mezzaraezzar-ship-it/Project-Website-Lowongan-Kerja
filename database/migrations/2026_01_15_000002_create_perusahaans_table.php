<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perusahaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();

            $table->string('nama_perusahaan', 150);
            $table->string('email_kantor')->nullable();
            $table->string('telepon', 30)->nullable();

            $table->string('alamat')->nullable();
            $table->string('kota', 80)->nullable();
            $table->string('provinsi', 80)->nullable();

            $table->string('website')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('logo_path')->nullable();

            $table->string('verification_status', 20)->default('pending'); // pending|active|rejected
            $table->timestamp('verified_at')->nullable();
            $table->text('verification_note')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['verification_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perusahaans');
    }
};
