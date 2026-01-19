<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Lamaran;
use App\Models\LamaranStatusHistory;
use App\Models\Lowongan;
use App\Models\Perusahaan;
use App\Models\PelamarProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Categories
        $cats = [
            'IT & Software',
            'Desain',
            'Administrasi',
            'Keuangan',
            'Marketing',
        ];

        foreach ($cats as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        // Company user
        $companyUser = User::updateOrCreate(
            ['email' => 'perusahaan@demo.test'],
            [
                'name' => 'Akun Perusahaan',
                'password' => Hash::make('password'),
                'role' => 'perusahaan',
                'status' => 'active',
            ]
        );

        $company = Perusahaan::updateOrCreate(
            ['user_id' => $companyUser->id],
            [
                'nama_perusahaan' => 'PT Demo Sejahtera',
                'email_kantor' => 'hr@demo.test',
                'telepon' => '081234567890',
                'alamat' => 'Jl. Contoh No. 1',
                'kota' => 'Surabaya',
                'provinsi' => 'Jawa Timur',
                'website' => 'https://demo.test',
                'deskripsi' => 'Perusahaan demo untuk portal lowongan.',
                'verification_status' => 'active',
                'verified_at' => now(),
                'verified_by' => User::where('role', 'admin')->value('id'),
            ]
        );

        // Pelamar user
        $pelamar = User::updateOrCreate(
            ['email' => 'pelamar@demo.test'],
            [
                'name' => 'Pelamar Demo',
                'password' => Hash::make('password'),
                'role' => 'pelamar',
                'status' => 'active',
            ]
        );

        PelamarProfile::updateOrCreate(
            ['user_id' => $pelamar->id],
            [
                'alamat' => 'Jl. Pelamar No. 10',
                'kota' => 'Surabaya',
                'pendidikan_terakhir' => 'S1 Sistem Informasi',
                'linkedin_url' => 'https://linkedin.com/in/pelamar-demo',
                'portfolio_url' => 'https://portfolio.demo.test',
            ]
        );

        // Lowongan
        $lowongan = Lowongan::updateOrCreate(
            ['slug' => 'frontend-developer-demo'],
            [
                'perusahaan_id' => $company->id,
                'judul' => 'Frontend Developer',
                'deskripsi' => "Membangun UI web modern.\nKolaborasi dengan tim backend.",
                'kualifikasi' => "Menguasai HTML/CSS/JS.\nFamiliar dengan Tailwind/Bootstrap.",
                'tipe_kerja' => 'full_time',
                'tipe_lokasi' => 'hybrid',
                'lokasi' => 'Surabaya',
                'gaji_min' => 5000000,
                'gaji_max' => 9000000,
                'deadline' => now()->addDays(30)->toDateString(),
                'status' => 'published',
                'published_at' => now()->subDays(2),
            ]
        );

        // attach categories
        $it = Category::where('slug', 'it-software')->first();
        if ($it) {
            $lowongan->categories()->syncWithoutDetaching([$it->id]);
        }

        // Bookmark contoh
        $pelamar->savedLowongans()->syncWithoutDetaching([$lowongan->id]);

        // Lamaran sample (tanpa file beneran, path dummy)
        $lamaran = Lamaran::updateOrCreate(
            ['lowongan_id' => $lowongan->id, 'pelamar_id' => $pelamar->id],
            [
                'cv_path' => 'cv/dummy.pdf',
                'surat_lamaran' => 'Saya tertarik melamar posisi ini.',
                'status' => 'submitted',
            ]
        );

        LamaranStatusHistory::firstOrCreate(
            ['lamaran_id' => $lamaran->id, 'to_status' => 'submitted'],
            [
                'from_status' => null,
                'note' => null,
                'changed_by' => $pelamar->id,
            ]
        );
    }
}
