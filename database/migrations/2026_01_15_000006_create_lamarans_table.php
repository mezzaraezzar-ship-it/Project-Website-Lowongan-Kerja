<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lamarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lowongan_id')->constrained('lowongans')->cascadeOnDelete();
            $table->foreignId('pelamar_id')->constrained('users')->cascadeOnDelete();

            $table->string('cv_path');
            $table->text('surat_lamaran')->nullable();

            $table->string('status', 20)->default('submitted'); // submitted|review|interview|accepted|rejected
            $table->text('company_note')->nullable();

            $table->timestamp('decided_at')->nullable();

            $table->timestamps();

            $table->unique(['lowongan_id', 'pelamar_id']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lamarans');
    }
};
