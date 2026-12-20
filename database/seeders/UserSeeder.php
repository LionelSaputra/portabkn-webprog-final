<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $password = Hash::make('password');

        // 1 akun demo tetap per role agar mudah login saat presentasi
        User::firstOrCreate(
            ['email' => 'admin@portabkn.id'],
            [
                'name' => 'Admin PortaBKN',
                'password' => $password,
                'role' => 'admin',
                'institution' => 'BKN Pusat',
                'nik' => '3171010101850001',
            ]
        );

        User::firstOrCreate(
            ['email' => 'bambang@portabkn.id'],
            [
                'name' => 'Dr. Bambang Suprayitno, M.Si',
                'password' => $password,
                'role' => 'narasumber',
                'institution' => 'Deputi Pembinaan Manajemen ASN',
                'nik' => '3172020202780002',
            ]
        );

        User::firstOrCreate(
            ['email' => 'peserta@portabkn.id'],
            [
                'name' => 'Andi Pratama',
                'password' => $password,
                'role' => 'peserta',
                'institution' => 'Pemprov DKI Jakarta',
                'nik' => '3174012345670001',
            ]
        );

        $speakerUnits = [
            'Pusat Pengembangan Sistem Informasi ASN',
            'Direktorat Pengadaan & Kepangkatan BKN',
            'Pusat Pembinaan Jabatan Fungsional',
        ];

        // 2 Narasumber tambahan dinamis pakai Faker (seperti ReviewerSeeder)
        for ($i = 2; $i <= 3; $i++) {
            User::firstOrCreate(
                ['email' => "narasumber{$i}@portabkn.id"],
                [
                    'name' => $faker->name(),
                    'password' => $password,
                    'role' => 'narasumber',
                    'institution' => $faker->randomElement($speakerUnits),
                    'nik' => $faker->numerify('31##############'),
                ]
            );
        }

        $institutions = [
            'Kementerian PAN-RB',
            'Pemkot Bandung',
            'Pemprov Jawa Timur',
            'Kementerian Keuangan RI',
            'Pemkot Surabaya',
        ];

        // 4 Peserta tambahan dinamis pakai Faker id_ID
        for ($i = 2; $i <= 5; $i++) {
            User::firstOrCreate(
                ['email' => "peserta{$i}@portabkn.id"],
                [
                    'name' => $faker->name(),
                    'password' => $password,
                    'role' => 'peserta',
                    'institution' => $faker->randomElement($institutions),
                    'nik' => $faker->numerify('32##############'),
                ]
            );
        }
    }
}
