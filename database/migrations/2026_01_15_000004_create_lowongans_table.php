<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lowongans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perusahaan_id')->constrained('perusahaans')->cascadeOnDelete();

            $table->string('judul', 150);
            $table->string('slug', 180)->unique();

            $table->text('deskripsi');
            $table->text('kualifikasi');

            $table->string('tipe_kerja', 20)->nullable(); // full_time|part_time|internship|contract
            $table->string('tipe_lokasi', 20)->default('onsite'); // onsite|hybrid|remote
            $table->string('lokasi', 120);

            $table->unsignedInteger('gaji_min')->nullable();
            $table->unsignedInteger('gaji_max')->nullable();

            $table->date('deadline')->nullable();

            $table->string('status', 20)->default('draft'); // draft|published|closed
            $table->timestamp('published_at')->nullable();

            $table->timestamps();

            $table->index(['perusahaan_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lowongans');
    }
};
