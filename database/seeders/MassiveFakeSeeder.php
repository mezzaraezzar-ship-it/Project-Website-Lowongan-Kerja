<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class MassiveFakeSeeder extends Seeder
{
    public function run(): void
    {
        DB::disableQueryLog();

        $faker = Faker::create('id_ID');
        $now = now();

        // =========================
        // SCALE (ubah via .env)
        // =========================
        $categoryCount        = (int) env('SEED_CATEGORY_COUNT', 80);
        $companyCount         = (int) env('SEED_COMPANY_COUNT', 2000);
        $pelamarCount         = (int) env('SEED_PELAMAR_COUNT', 20000);

        $lowongansPerCompany  = (int) env('SEED_LOWONGAN_PER_COMPANY', 3);   // total lowongan ~ companyCount * ini
        $avgApplicants        = (int) env('SEED_AVG_APPLICANTS', 18);        // rata2 pelamar per lowongan
        $maxApplicants        = (int) env('SEED_MAX_APPLICANTS', 40);        // batas atas pelamar per lowongan

        $avgSavedPerPelamar   = (int) env('SEED_AVG_SAVED', 8);              // rata2 bookmark per pelamar
        $maxSavedPerPelamar   = (int) env('SEED_MAX_SAVED', 20);

        // reset tables (optional). kalau kamu pakai db:wipe, ini bisa dihapus.
        $this->truncateSafe([
            'lamaran_status_histories',
            'saved_lowongans',
            'lamarans',
            'category_lowongan',
            'lowongans',
            'pelamar_profiles',
            'perusahaans',
            'categories',
            // users terakhir, biar FK aman
            'users',
        ]);

        // =====================================
        // 1) ADMIN (minimal 1)
        // =====================================
        DB::table('users')->insert([
            'name' => 'Admin Demo',
            'email' => 'admin@demo.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
            'phone' => '081234567890',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $adminId = DB::table('users')->where('email', 'admin@demo.test')->value('id');

        // =====================================
        // 2) CATEGORIES
        // =====================================
        $catRows = [];
        for ($i = 1; $i <= $categoryCount; $i++) {
            $name = $faker->unique()->words(rand(1, 2), true);
            $slug = Str::slug($name) . '-' . $i;

            $catRows[] = [
                'name' => Str::title($name),
                'slug' => $slug,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('categories')->insert($catRows);
        $categoryIds = DB::table('categories')->pluck('id')->all();

        // =====================================
        // 3) COMPANY USERS + PERUSAHAANS
        // =====================================
        $companyEmails = [];
        $userRows = [];

        for ($i = 1; $i <= $companyCount; $i++) {
            $email = "company{$i}@demo.test";
            $companyEmails[] = $email;

            $userRows[] = [
                'name' => 'Perusahaan #' . $i,
                'email' => $email,
                'password' => Hash::make('password'),
                'role' => 'perusahaan',
                'status' => 'active',
                'phone' => $faker->numerify('08##########'),
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($userRows) >= 1000) {
                DB::table('users')->insert($userRows);
                $userRows = [];
            }
        }
        if (!empty($userRows)) DB::table('users')->insert($userRows);

        $companyUserIds = DB::table('users')
            ->where('role', 'perusahaan')
            ->orderBy('id')
            ->pluck('id')
            ->all();

        // perusahaans rows
        $perusahaanRows = [];
        foreach ($companyUserIds as $idx => $userId) {
            $n = $idx + 1;

            $perusahaanRows[] = [
                'user_id' => $userId,
                'nama_perusahaan' => 'PT ' . Str::title($faker->unique()->company()),
                'email_kantor' => "hr{$n}@company.demo.test",
                'telepon' => $faker->numerify('08##########'),
                'alamat' => $faker->streetAddress(),
                'kota' => $faker->city(),
                'provinsi' => $faker->state(),
                'website' => 'https://example.com/' . $n,
                'deskripsi' => $faker->paragraph(3),
                'logo_path' => null,

                'verification_status' => 'active',
                'verified_at' => $now,
                'verified_by' => $adminId,
                'verification_note' => 'Auto seed active',

                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($perusahaanRows) >= 1000) {
                DB::table('perusahaans')->insert($perusahaanRows);
                $perusahaanRows = [];
            }
        }
        if (!empty($perusahaanRows)) DB::table('perusahaans')->insert($perusahaanRows);

        $perusahaanIds = DB::table('perusahaans')->orderBy('id')->pluck('id')->all();

        // =====================================
        // 4) PELAMAR USERS + PELAMAR PROFILES
        // =====================================
        $pelamarRows = [];
        for ($i = 1; $i <= $pelamarCount; $i++) {
            $pelamarRows[] = [
                'name' => $faker->name(),
                'email' => "pelamar{$i}@demo.test",
                'password' => Hash::make('password'),
                'role' => 'pelamar',
                'status' => 'active',
                'phone' => $faker->numerify('08##########'),
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($pelamarRows) >= 2000) {
                DB::table('users')->insert($pelamarRows);
                $pelamarRows = [];
            }
        }
        if (!empty($pelamarRows)) DB::table('users')->insert($pelamarRows);

        $pelamarIds = DB::table('users')
            ->where('role', 'pelamar')
            ->orderBy('id')
            ->pluck('id')
            ->all();

        // pelamar_profiles
        $profileRows = [];
        foreach ($pelamarIds as $userId) {
            $profileRows[] = [
                'user_id' => $userId,
                'alamat' => $faker->streetAddress(),
                'kota' => $faker->city(),
                'pendidikan_terakhir' => $faker->randomElement(['SMA/SMK', 'D3', 'S1', 'S2']),
                'linkedin_url' => null,
                'portfolio_url' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($profileRows) >= 5000) {
                DB::table('pelamar_profiles')->insert($profileRows);
                $profileRows = [];
            }
        }
        if (!empty($profileRows)) DB::table('pelamar_profiles')->insert($profileRows);

        // =====================================
        // 5) LOWONGANS + PIVOT CATEGORY_LOWONGAN
        // =====================================
        $lowonganRows = [];
        $pivotRows = [];
        $lowonganIdList = [];

        $tipeKerja = ['full_time', 'part_time', 'internship', 'contract'];
        $tipeLokasi = ['onsite', 'hybrid', 'remote'];

        foreach ($perusahaanIds as $perusahaanId) {
            for ($j = 1; $j <= $lowongansPerCompany; $j++) {
                $judul = Str::title($faker->randomElement([
                    'Frontend Developer',
                    'Backend Developer',
                    'UI/UX Designer',
                    'Data Analyst',
                    'Mobile Developer',
                    'QA Engineer',
                    'DevOps Engineer',
                    'HR Officer',
                    'Marketing Specialist',
                    'Content Writer'
                ]));
                $slug = Str::slug($judul) . '-' . Str::lower(Str::random(8));

                $status = $faker->randomElement(['published', 'published', 'published', 'closed', 'draft']); // dominan published
                $publishedAt = $status === 'published' ? $now->copy()->subDays(rand(0, 60)) : null;

                $lowonganRows[] = [
                    'perusahaan_id' => $perusahaanId,
                    'judul' => $judul,
                    'slug' => $slug,
                    'deskripsi' => $faker->paragraph(6),
                    'kualifikasi' => "- " . implode("\n- ", $faker->sentences(6)),
                    'tipe_kerja' => $faker->randomElement($tipeKerja),
                    'tipe_lokasi' => $faker->randomElement($tipeLokasi),
                    'lokasi' => $faker->city(),
                    'gaji_min' => $faker->boolean(70) ? rand(3500000, 8000000) : null,
                    'gaji_max' => $faker->boolean(70) ? rand(8000000, 18000000) : null,
                    'deadline' => $faker->boolean(70) ? $now->copy()->addDays(rand(7, 60))->toDateString() : null,
                    'status' => $status,
                    'published_at' => $publishedAt,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (count($lowonganRows) >= 2000) {
                    DB::table('lowongans')->insert($lowonganRows);
                    $lowonganRows = [];
                }
            }
        }
        if (!empty($lowonganRows)) DB::table('lowongans')->insert($lowonganRows);

        $lowonganIdList = DB::table('lowongans')->orderBy('id')->pluck('id')->all();

        // pivot categories (1-3 kategori per lowongan)
        foreach ($lowonganIdList as $lowId) {
            $k = rand(1, 3);
            $picked = $this->randomUniqueElements($categoryIds, $k);

            foreach ($picked as $catId) {
                $pivotRows[] = [
                    'category_id' => $catId,
                    'lowongan_id' => $lowId,
                ];
            }

            if (count($pivotRows) >= 10000) {
                DB::table('category_lowongan')->insert($pivotRows);
                $pivotRows = [];
            }
        }
        if (!empty($pivotRows)) DB::table('category_lowongan')->insert($pivotRows);

        // =====================================
        // 6) LAMARANS + HISTORY
        // =====================================
        $lamaranRows = [];
        $historyRows = [];

        $statusPool = ['submitted', 'review', 'interview', 'accepted', 'rejected'];
        $statusWeight = [35, 25, 15, 10, 15]; // dominan submitted/review

        foreach ($lowonganIdList as $lowId) {
            // hanya bikin banyak lamaran untuk lowongan published
            $lowStatus = DB::table('lowongans')->where('id', $lowId)->value('status');
            if ($lowStatus !== 'published') continue;

            $cnt = rand(max(0, $avgApplicants - 8), $maxApplicants);
            if ($cnt === 0) continue;

            $pickedPelamar = $this->randomUniqueElements($pelamarIds, $cnt);

            foreach ($pickedPelamar as $pelamarId) {
                $st = $this->weightedPick($statusPool, $statusWeight);

                $lamaranRows[] = [
                    'lowongan_id' => $lowId,
                    'pelamar_id' => $pelamarId,
                    'cv_path' => 'seed/cv-' . Str::lower(Str::random(12)) . '.pdf',
                    'surat_lamaran' => $faker->boolean(60) ? $faker->paragraph(3) : null,
                    'status' => $st,
                    'company_note' => $faker->boolean(25) ? $faker->sentence(10) : null,
                    'decided_at' => in_array($st, ['accepted', 'rejected']) ? $now->copy()->subDays(rand(0, 30)) : null,
                    'created_at' => $now->copy()->subDays(rand(0, 60)),
                    'updated_at' => $now,
                ];

                // 1 history per lamaran (ringan tapi cukup buat audit)
                $historyRows[] = [
                    'lamaran_id' => null, // isi setelah insert (kita isi via query id terakhir per batch)
                    'from_status' => null,
                    'to_status' => $st,
                    'note' => 'Auto seed',
                    'changed_by' => $adminId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (count($lamaranRows) >= 5000) {
                    $this->flushLamaranWithHistory($lamaranRows, $historyRows);
                    $lamaranRows = [];
                    $historyRows = [];
                }
            }
        }

        if (!empty($lamaranRows)) {
            $this->flushLamaranWithHistory($lamaranRows, $historyRows);
        }

        // =====================================
        // 7) SAVED LOWONGANS (BOOKMARK)
        // =====================================
        $savedRows = [];
        $publishedLowonganIds = DB::table('lowongans')->where('status', 'published')->pluck('id')->all();

        foreach ($pelamarIds as $pelamarId) {
            $cnt = rand(max(0, $avgSavedPerPelamar - 4), $maxSavedPerPelamar);
            if ($cnt === 0) continue;

            $picked = $this->randomUniqueElements($publishedLowonganIds, min($cnt, count($publishedLowonganIds)));

            foreach ($picked as $lowId) {
                $savedRows[] = [
                    'user_id' => $pelamarId,
                    'lowongan_id' => $lowId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if (count($savedRows) >= 10000) {
                // ignore duplicates safety
                DB::table('saved_lowongans')->insertOrIgnore($savedRows);
                $savedRows = [];
            }
        }
        if (!empty($savedRows)) DB::table('saved_lowongans')->insertOrIgnore($savedRows);
    }

    private function truncateSafe(array $tables): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        foreach ($tables as $t) {
            DB::table($t)->truncate();
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    private function randomUniqueElements(array $source, int $count): array
    {
        $count = max(0, min($count, count($source)));
        if ($count === 0) return [];
        if ($count === 1) return [$source[array_rand($source)]];
        $keys = array_rand($source, $count);
        if (!is_array($keys)) $keys = [$keys];
        $out = [];
        foreach ($keys as $k) $out[] = $source[$k];
        return $out;
    }

    private function weightedPick(array $values, array $weights)
    {
        $sum = array_sum($weights);
        $r = rand(1, $sum);
        $acc = 0;
        foreach ($values as $i => $v) {
            $acc += $weights[$i] ?? 1;
            if ($r <= $acc) return $v;
        }
        return $values[0];
    }

    /**
     * Insert lamaran batch lalu buat history dengan mapping id.
     * Cara cepat: insert lamaran -> ambil range id terakhir -> isi lamaran_id pada history.
     */
    private function flushLamaranWithHistory(array $lamaranRows, array $historyRows): void
    {
        $beforeMax = (int) DB::table('lamarans')->max('id');

        // insertOrIgnore untuk aman terhadap unique(lowongan_id,pelamar_id)
        DB::table('lamarans')->insertOrIgnore($lamaranRows);

        $afterMax = (int) DB::table('lamarans')->max('id');
        $insertedCount = $afterMax - $beforeMax;

        if ($insertedCount <= 0) return;

        // Ambil id yang baru masuk (range). Ini akurat bila auto increment normal + tidak ada insert paralel.
        $newIds = DB::table('lamarans')
            ->where('id', '>', $beforeMax)
            ->orderBy('id')
            ->limit($insertedCount)
            ->pluck('id')
            ->all();

        // isi historyRows sesuai jumlah id (jaga-jaga kalau insertOrIgnore skip beberapa)
        $hist = [];
        $n = min(count($newIds), count($historyRows));
        for ($i = 0; $i < $n; $i++) {
            $row = $historyRows[$i];
            $row['lamaran_id'] = $newIds[$i];
            $hist[] = $row;
        }

        if (!empty($hist)) {
            DB::table('lamaran_status_histories')->insert($hist);
        }
    }
}