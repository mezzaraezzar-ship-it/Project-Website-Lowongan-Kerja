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
    Schema::create('chats', function (Blueprint $table) {
        $table->id();

        $table->foreignId('lamaran_id')->constrained('lamarans')->cascadeOnDelete();

        $table->foreignId('pelamar_id')->constrained('users')->cascadeOnDelete();
        $table->foreignId('perusahaan_id')->constrained('perusahaans')->cascadeOnDelete();

        $table->timestamps();

        $table->unique(['lamaran_id']); // 1 lamaran = 1 chat
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chats');
    }
};