<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Job;
use Faker\Factory as Faker;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $kategori = ['Admin & HR', 'Marketing', 'Operasional', 'IT', 'Desain', 'Akuntansi', 'Sales', 'Logistik'];

        // Map kategori ke beberapa contoh judul pekerjaan yang relevan
        $jobTitles = [
            'Admin & HR' => ['Admin Staff', 'HR Officer', 'Recruiter', 'General Affair', 'Admin Finance'],
            'Marketing' => ['Digital Marketing', 'Social Media Specialist', 'SEO Specialist', 'Content Creator', 'Marketing Executive'],
            'Operasional' => ['Operations Manager', 'Staff Operasional', 'Supervisor Operasional', 'Driver', 'Helper'],
            'IT' => ['Web Developer', 'Backend Developer', 'Frontend Developer', 'Mobile Developer', 'IT Support', 'Data Analyst'],
            'Desain' => ['Graphic Designer', 'UI/UX Designer', 'Illustrator', 'Video Editor', 'Art Director'],
            'Akuntansi' => ['Accounting Staff', 'Tax Officer', 'Finance Manager', 'Auditor', 'Finance Staff'],
            'Sales' => ['Sales Executive', 'Account Executive', 'Sales Manager', 'Business Development', 'Sales Admin'],
            'Logistik' => ['Staff Gudang', 'Kurir', 'Kepala Gudang', 'Supply Chain Staff', 'Logistic Officer']
        ];

        // Map kategori ke skill
        $skillsMap = [
            'Admin & HR' => 'Microsoft Office,Komunikasi,Administrasi,Rekrutmen,Manajemen Waktu',
            'Marketing' => 'SEO,SEM,Social Media,Content Writing,Google Ads,Copywriting',
            'Operasional' => 'Manajemen Tim,SOP,Logistik,Pengawasan,Microsoft Office',
            'IT' => 'PHP,Laravel,JavaScript,React,MySQL,Git,Docker',
            'Desain' => 'Adobe Photoshop,Adobe Illustrator,Figma,Canva,Video Editing',
            'Akuntansi' => 'Excel,MYOB,Accurate,Pajak,Laporan Keuangan',
            'Sales' => 'Negosiasi,Presentasi,CRM,Target Oriented,Komunikasi',
            'Logistik' => 'Manajemen Gudang,Inventory,Packing,Pengiriman,Microsoft Excel'
        ];

        foreach ($kategori as $kat) {
            for ($i = 0; $i < 10; $i++) {
                // Pilih judul secara acak dari daftar relevan atau default
                $judul = isset($jobTitles[$kat]) 
                    ? $faker->randomElement($jobTitles[$kat]) 
                    : 'Staff ' . $kat;

                Job::create([
                    'judul' => $judul,
                    'perusahaan' => 'PT ' . $faker->company,
                    'kategori' => $kat,
                    'lokasi' => $faker->city,
                    'tipe_kerja' => $faker->randomElement(['Full Time', 'Part Time', 'Contract', 'Internship']),
                    'gaji' => 'Rp ' . number_format($faker->numberBetween(4000000, 15000000), 0, ',', '.'),
                    'deskripsi' => $faker->paragraph(3),
                    'persyaratan' => "<ul><li>Minimal pendidikan " . $faker->randomElement(['SMA/SMK', 'D3', 'S1']) . "</li><li>Pengalaman minimal " . $faker->numberBetween(1, 3) . " tahun</li><li>" . $faker->sentence . "</li></ul>",
                    'skill' => $skillsMap[$kat] ?? 'Komunikasi,Kerjasama Tim,Microsoft Office'
                ]);
            }
        }
    }
}
