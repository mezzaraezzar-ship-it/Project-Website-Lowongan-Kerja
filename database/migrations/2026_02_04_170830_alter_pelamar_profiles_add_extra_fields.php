<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pelamar_profiles', function (Blueprint $table) {

            // hapus linkedin
            if (Schema::hasColumn('pelamar_profiles', 'linkedin_url')) {
                $table->dropColumn('linkedin_url');
            }

            // tambah kolom baru
            $table->string('cv_url')->nullable()->after('pendidikan_terakhir');
            $table->string('portfolio_url')->nullable()->after('cv_url');

            $table->string('foto_path')->nullable()->after('portfolio_url');
            $table->string('hobi')->nullable()->after('foto_path');

            $table->text('pengalaman_organisasi')->nullable()->after('hobi');
            $table->text('pengalaman_pkl')->nullable()->after('pengalaman_organisasi');
        });
    }

    public function down(): void
    {
        Schema::table('pelamar_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'cv_url',
                'portfolio_url',
                'foto_path',
                'hobi',
                'pengalaman_organisasi',
                'pengalaman_pkl',
            ]);

            $table->string('linkedin_url')->nullable();
        });
    }
};