<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Job;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin BKK
        User::create([
            'name'     => 'Admin BKK',
            'email'    => 'admin@sekolah.sch.id',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        // 2. Buat Akun Alumni Dummy
        User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'alumni@gmail.com',
            'password' => Hash::make('alumni123'),
            'role'     => 'alumni',
        ]);

        // 3. Buat Data Lowongan Kerja Dummy
        Job::create([
            'title'             => 'Junior Frontend Developer',
            'company_name'      => 'PT. Astra International',
            'type'              => 'Full-time',
            'department_target' => 'Rekayasa Perangkat Lunak',
            'description'       => 'Bertanggung jawab membangun antarmuka web menggunakan HTML, Tailwind CSS, dan JavaScript.',
            'requirements'      => 'Lulusan SMK Jurusan RPL/TKJ, Menguasai dasar-dasar web development, Disiplin dan berintegritas.',
            'status'            => 'active',
        ]);

        Job::create([
            'title'             => 'Teknisi Jaringan & Komputer',
            'company_name'      => 'PT. Telkom Indonesia',
            'type'              => 'Internship',
            'department_target' => 'Teknik Komputer Jaringan',
            'description'       => 'Membantu pemeliharaan infrastruktur jaringan dan pemeliharaan server lokal.',
            'requirements'      => 'Siswa/Alumni TKJ, Memahami Mikrotik dan Cisco dasar, Siap ditempatkan di Jakarta.',
            'status'            => 'active',
        ]);

        Job::create([
            'title'             => 'UI/UX Designer Apprentice',
            'company_name'      => 'Gojek Indonesia',
            'type'              => 'Full-time',
            'department_target' => 'DKV / Multimedia',
            'description'       => 'Merancang wireframe, prototype, dan desain visual aplikasi mobile.',
            'requirements'      => 'Memiliki portofolio desain di Figma/Behance, Memahami prinsip visual & usability.',
            'status'            => 'active',
        ]);
    }
}