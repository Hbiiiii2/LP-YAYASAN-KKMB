<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DownloadSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('downloads')->truncate();
        $data = [
            [
                'category'    => 'Profil Yayasan KKMB',
                'title'       => 'Profil & Susunan Pengurus Yayasan KKMB 2026 (1447–1448 H)',
                'description' => 'Visi, misi, 4 bidang resmi, serta susunan Dewan Pembina, Dewan Pengawas, dan Dewan Pengurus Yayasan KKMB.',
                'url'         => '/themes/ykkmb/img/poster-ykkmb-2026.jpg',
                'file_size'   => '380 KB',
                'sort_order'  => 1,
            ],
            [
                'category'    => 'PPDB Al-Madinah',
                'title'       => 'Brosur PPDB Al-Madinah Islamic Center KKMB (TK, SD, SMP, SMA)',
                'description' => 'Informasi lengkap jenjang pendidikan Al-Madinah, kurikulum terpadu, syarat pendaftaran, dan alur PPDB Online.',
                'url'         => '/spmb',
                'file_size'   => '1.6 MB',
                'sort_order'  => 2,
            ],
            [
                'category'    => 'Layanan Bidang Yayasan',
                'title'       => 'Panduan Program Sosial Kemanusiaan & Rumah Yatim KKMB',
                'description' => 'Informasi program beasiswa pendidikan yatim-dhuafa dan tata cara penyaluran kepedulian sosial warga Muslim BSD.',
                'url'         => '/program/bidang-sosial-kemanusiaan-dan-rumah-yatim',
                'file_size'   => '1.1 MB',
                'sort_order'  => 3,
            ],
            [
                'category'    => 'Layanan Bidang Yayasan',
                'title'       => 'Informasi Layanan Bidang Usaha & Pemakaman Muslim BSD',
                'description' => 'Panduan layanan pemakaman muslim bagi warga BSD serta kolaborasi pemberdayaan ekonomi ummat.',
                'url'         => '/program/bidang-usaha-dan-pemakaman',
                'file_size'   => '920 KB',
                'sort_order'  => 4,
            ],
        ];

        $this->db->table('downloads')->insertBatch($data);
    }
}
