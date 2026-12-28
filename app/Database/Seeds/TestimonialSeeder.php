<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('testimonials')->truncate();
        $data = [
            [
                'name'       => 'Wali Murid SMP Al-Madinah IC',
                'role'       => 'Orang Tua Siswa · BSD City Sektor III',
                'quote'      => 'Lingkungan Perguruan Islam Al-Madinah YKKMB sangat sejuk dan mendidik. Anak kami berkembang tidak hanya di bidang akademik, tetapi juga tertib ibadah dan sopan santunnya di rumah.',
                'sort_order' => 1,
            ],
            [
                'name'       => 'Perwakilan Jamaah & Donatur YKKMB',
                'role'       => 'Warga Muslim BSD · Tangerang Selatan',
                'quote'      => 'Sejak awal hadir di BSD, YKKMB konsisten menjaga kerukunan warga dan menyalurkan kepedulian kepada anak yatim serta dhuafa secara terbuka dan amanah.',
                'sort_order' => 2,
            ],
            [
                'name'       => 'Alumni SMA Al-Madinah IC KKMB',
                'role'       => 'Mahasiswa Perguruan Tinggi Negeri',
                'quote'      => 'Bimbingan para guru dan pembiasaan akhlak di Al-Madinah menjadi bekal berharga saat saya melangkah ke bangku kuliah dan aktif di organisasi kemasyarakatan.',
                'sort_order' => 3,
            ],
        ];

        $this->db->table('testimonials')->insertBatch($data);
    }
}
