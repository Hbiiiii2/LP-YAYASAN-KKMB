<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AchievementSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('achievements')->truncate();
        $data = [
            ['student_name' => 'Kontingen Tahfidz Al-Madinah', 'class_name' => 'SMP Al-Madinah IC KKMB', 'achievement' => 'Juara 1 Musabaqah Hifdzil Qur’an (MHQ) Pelajar Tingkat Kecamatan Serpong', 'level' => 'Kota Tangerang Selatan', 'year' => 2026, 'medal' => 'gold', 'sort_order' => 1],
            ['student_name' => 'Tim Olimpiade Sains Al-Madinah', 'class_name' => 'SMA Al-Madinah IC KKMB', 'achievement' => 'Penghargaan Peserta Terbaik Olimpiade Sains Nasional (OSN) Tingkat Kota', 'level' => 'Kota Tangerang Selatan', 'year' => 2026, 'medal' => 'silver', 'sort_order' => 2],
            ['student_name' => 'Delegasi Pidato Bahasa Arab & Inggris', 'class_name' => 'SMP Al-Madinah IC KKMB', 'achievement' => 'Juara 1 Lomba Khitobah & Dai Cilik Pelajar Islam BSD', 'level' => 'Kota Tangerang Selatan', 'year' => 2025, 'medal' => 'gold', 'sort_order' => 3],
            ['student_name' => 'Siswa SD Al-Madinah IC', 'class_name' => 'SD Al-Madinah Islamic Center', 'achievement' => 'Juara 2 Festival Tunas Bahasa Ibu & Kaligrafi Islam', 'level' => 'Provinsi Banten', 'year' => 2025, 'medal' => 'silver', 'sort_order' => 4],
            ['student_name' => 'Tim Pramuka & Paskibra Al-Madinah', 'class_name' => 'Perguruan Islam Al-Madinah', 'achievement' => 'Juara 3 Lomba Ketangkasan & Kedisiplinan Pramuka Penggalang', 'level' => 'Kota Tangerang Selatan', 'year' => 2025, 'medal' => 'bronze', 'sort_order' => 5],
        ];

        $this->db->table('achievements')->insertBatch($data);
    }
}
