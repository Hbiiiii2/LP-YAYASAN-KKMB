<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run()
    {
        $this->db->table('galleries')->truncate();
        $data = [
            ['category' => 'Kompleks', 'image' => '/themes/ykkmb/img/gedung-almadinah-kkmb.jpg', 'caption' => 'Gedung Al-Madinah Islamic Center — Kerukunan Keluarga Muslim BSD, Sektor III.2 BSD City', 'is_featured' => 1, 'sort_order' => 1],
            ['category' => 'Pendidikan', 'image' => '/themes/ykkmb/img/hero-pendidikan.jpg', 'caption' => 'Pembelajaran kolaboratif siswa Al-Madinah Islamic Center KKMB BSD', 'is_featured' => 1, 'sort_order' => 2],
            ['category' => 'Sosial & Yatim', 'image' => '/themes/ykkmb/img/hero-yatim.jpg', 'caption' => 'Pendampingan belajar dan santunan Rumah Yatim KKMB BSD', 'is_featured' => 1, 'sort_order' => 3],
            ['category' => 'Keagamaan', 'image' => '/themes/ykkmb/img/hero-dakwah.jpg', 'caption' => 'Suasana kebersamaan jamaah dan kegiatan Bidang Keagamaan KKMB BSD', 'is_featured' => 1, 'sort_order' => 4],
            ['category' => 'Ukhuwah', 'image' => '/themes/ykkmb/img/about-ukhuwah.jpg', 'caption' => 'Silaturrahim pengurus, pendidik, dan keluarga besar Muslim BSD', 'is_featured' => 1, 'sort_order' => 5],
            ['category' => 'Usaha & Pemakaman', 'image' => '/themes/ykkmb/img/pillar-pemberdayaan.jpg', 'caption' => 'Pemberdayaan ekonomi ummat & kegiatan Bidang Usaha KKMB', 'is_featured' => 0, 'sort_order' => 6],
        ];

        $this->db->table('galleries')->insertBatch($data);
    }
}
