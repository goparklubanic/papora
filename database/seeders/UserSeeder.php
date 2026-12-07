<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $users = [
            [
                'name' => 'Kepala Dinas',
                'email' => 'kadin@dindik.bna',
                'password' => bcrypt('Kadin@123'),
                'role' => 'kadin',
            ],
            [
                'name' => 'Kepala Bidang',
                'email' => 'kabid@dindik.bna',
                'password' => bcrypt('Kabid@123'),
                'role' => 'kabid',
            ],
            [
                'name' => 'Kepala Seksi',
                'email' => 'kasi@dindik.bna',
                'password' => bcrypt('Kasi@123'),
                'role' => 'kasi',
            ],
            [
                'name' => 'Staff Dinas',
                'email' => 'staff@dindik.bna',
                'password' => bcrypt('Staff@123'),
                'role' => 'staff',
            ],
            [
                'name' => 'Walidata',
                'email' => 'walidata@dindik.bna',
                'password' => bcrypt('Wali@123'),
                'role' => 'walidata',
            ],
            // User Tambahan
            [
                'name' => 'Kepala Dinas',
                'email' => 'kadin@dindik.bna',
                'password' => bcrypt('Lawen49#'),
                'role' => 'kadin',
            ],
            [
                'name' => 'Sekretariat Dinas',
                'email' => 'sekdin@dindik.bna',
                'password' => bcrypt('Tapen59#'),
                'role' => 'kadin',
            ],
            [
                'name' => 'Kabid Sekolah Dasar',
                'email' => 'sekdas@dindik.bna',
                'password' => bcrypt('Mlaya45#'),
                'role' => 'kabid',
            ],
            [
                'name' => 'Kasi Kesiswaan SD',
                'email' => 'siswa-sekdas@dindik.bna',
                'password' => bcrypt('Ambal45#'),
                'role' => 'kasi',
            ],
            [
                'name' => 'Kasi Sarpras SD',
                'email' => 'sarpras-sekdas@dindik.bna',
                'password' => bcrypt('Derik42#'),
                'role' => 'kasi',
            ],
            [
                'name' => 'Sub Koord. Kurikulum SD',
                'email' => 'kuri-sekdas@dindik.bna',
                'password' => bcrypt('Batur55#'),
                'role' => 'kasi',
            ],
            [
                'name' => 'Kabid Sekmen',
                'email' => 'sekmen@dindik.bna',
                'password' => bcrypt('Rakit45#'),
                'role' => 'kabid',
            ],
            [
                'name' => 'Kasi Kesiswaan Sekmen',
                'email' => 'siswa-sekmen@dindik.bna',
                'password' => bcrypt('Balun58#'),
                'role' => 'kasi',
            ],
            [
                'name' => 'Kasi Sarpras Sekmen',
                'email' => 'sapras-sekmen@dindik.bna',
                'password' => bcrypt('Klapa55#'),
                'role' => 'kasi',
            ],
            [
                'name' => 'Sub Koord. Kurikulum Sekmen',
                'email' => 'kuri-sekmen@dindik.bna',
                'password' => bcrypt('Balun53#'),
                'role' => 'kasi',
            ],
            [
                'name' => 'Kabid Kependidikan dan Tendik',
                'email' => 'diktendik@dindik.bna',
                'password' => bcrypt('Berta43#'),
                'role' => 'kabid',
            ],
            [
                'name' => 'Kasi Mutasi',
                'email' => 'mutasi@dindik.bna',
                'password' => bcrypt('Sawal53#'),
                'role' => 'kasi',
            ],
            [
                'name' => 'Kasi Pengembangan',
                'email' => 'pengembangan@dindik.bna',
                'password' => bcrypt('Prigi53#'),
                'role' => 'kasi',
            ],
            [
                'name' => 'Sub Koord Bidang Pembinaan',
                'email' => 'pembinaan@dindik.bna',
                'password' => bcrypt('Tapen58#'),
                'role' => 'kasi',
            ],
            [
                'name' => 'Kabid Paud Dikmas',
                'email' => 'pauddikmas@dindik.bna',
                'password' => bcrypt('Mlaya44#'),
                'role' => 'kabid',
            ],
            [
                'name' => 'Kasi Paud',
                'email' => 'paud@dindik.bna',
                'password' => bcrypt('Paseh56#'),
                'role' => 'kasi',
            ],
            [
                'name' => 'Kasi Dikmas',
                'email' => 'dikmas@dindik.bna',
                'password' => bcrypt('Derik44#'),
                'role' => 'kasi',
            ],
            [
                'name' => 'Kabid Pembinaan Kepemudaan dan Olahraga',
                'email' => 'kabidpora@dindik.bna',
                'password' => bcrypt('Rakit43#'),
                'role' => 'kabid',
            ],
            [
                'name' => 'Sub Koordinator Kepemudaan',
                'email' => 'pemuda@dindik.bna',
                'password' => bcrypt('Petir54#'),
                'role' => 'kasi',
            ],
            [
                'name' => 'Sub Koordinator Olahraga',
                'email' => 'olahraga@dindik.bna',
                'password' => bcrypt('Batur47#'),
                'role' => 'kasi',
            ],
            [
                'name' => 'Dikmas',
                'email' => 'staf-dikmas@dindik.bna',
                'password' => bcrypt('Ambal47#'),
                'role' => 'staff',
            ],
            [
                'name' => 'PAUD',
                'email' => 'staf-paud@dindik.bna',
                'password' => bcrypt('Prigi45#'),
                'role' => 'staff',
            ],
            [
                'name' => 'PEP',
                'email' => 'pep@dindik.bna',
                'password' => bcrypt('Sered50#'),
                'role' => 'staff',
            ],
            [
                'name' => 'PORA-Kepemudaan',
                'email' => 'pora-kepemudaan@dindik.bna',
                'password' => bcrypt('Depok45#'),
                'role' => 'staff',
            ],
            [
                'name' => 'PORA-Olahraga',
                'email' => 'pora-olahraga@dindik.bna',
                'password' => bcrypt('Balun43#'),
                'role' => 'staff',
            ],
            [
                'name' => 'PTK',
                'email' => 'ptk@dindik.bna',
                'password' => bcrypt('Tapen52#'),
                'role' => 'staff',
            ],
            [
                'name' => 'SD-Kesiswaan',
                'email' => 'sd-kesiswaan@dindik.bna',
                'password' => bcrypt('Bakal41#'),
                'role' => 'staff',
            ],
            [
                'name' => 'SD-Kurikulum',
                'email' => 'sd-kurikulum@dindik.bna',
                'password' => bcrypt('Tapen56#'),
                'role' => 'staff',
            ],
            [
                'name' => 'SD-Sarpras',
                'email' => 'sd-sarpras@dindik.bna',
                'password' => bcrypt('Bakal45#'),
                'role' => 'staff',
            ],
            [
                'name' => 'Sekmen-Kesiswaan',
                'email' => 'sekmen-kesiswaan@dindik.bna',
                'password' => bcrypt('Sered57#'),
                'role' => 'staff',
            ],
            [
                'name' => 'Sekmen-Kurikulum',
                'email' => 'sekmen-kurikulum@dindik.bna',
                'password' => bcrypt('Depok51#'),
                'role' => 'staff',
            ],
            [
                'name' => 'Sekmen-Sarpras',
                'email' => 'sekmen-sarpras@dindik.bna',
                'password' => bcrypt('Depok57#'),
                'role' => 'staff',
            ],
            [
                'name' => 'Sekretariat',
                'email' => 'sekretariat@dindik.bna',
                'password' => bcrypt('Mlaya56#'),
                'role' => 'staff',
            ],
        ];
        DB::table('users')->insert($users);
    }

}
