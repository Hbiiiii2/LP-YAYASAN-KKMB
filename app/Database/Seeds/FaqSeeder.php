<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('faq')->truncate();
        $data = [
            [
                'question'   => 'Apa saja 4 Bidang Resmi di Yayasan Kerukunan Keluarga Muslim BSD (KKMB)?',
                'answer'     => 'Yayasan KKMB menjalankan 4 bidang utama: (I) Bidang Keagamaan, (II) Bidang Pendidikan (Al-Madinah Islamic Center KKMB TK–SMA), (III) Bidang Sosial Kemanusiaan & Rumah Yatim, serta (IV) Bidang Usaha & Pemakaman.',
                'sort_order' => 1,
            ],
            [
                'question'   => 'Apa Visi, Misi, dan Tujuan resmi Yayasan KKMB BSD?',
                'answer'     => 'Yayasan KKMB memiliki Visi, Misi, dan Tujuan di Bidang Sosial, Keagamaan, Kemanusiaan, dan Pendidikan yaitu: (1) Meningkatkan Iman dan Taqwa warga Muslim BSD, (2) Meningkatkan tali silaturrahim antar warga Muslim BSD, dan (3) Meningkatkan kepedulian sosial dalam rangka pemberdayaan ekonomi ummat.',
                'sort_order' => 2,
            ],
            [
                'question'   => 'Di mana alamat dan nomor telepon resmi Al-Madinah Islamic Center KKMB?',
                'answer'     => 'Alamat resmi: Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City, Serpong - Tangsel 15321. Telepon: (021) 2223 2616, (021) 5382 993, dan 0877 7164 5274 · Fax. (021) 5382 993 · Website: almadinahkkmb.sch.id.',
                'sort_order' => 3,
            ],
            [
                'question'   => 'Bagaimana cara mendaftar PPDB Al-Madinah Islamic Center KKMB (TK, SD, SMP, SMA)?',
                'answer'     => 'Orang tua / wali murid dapat mengisi formulir pendaftaran daring di menu PPDB / SPMB Online (/spmb) pada website ini, atau datang langsung ke Kompleks Al-Madinah Islamic Center KKMB di Sektor III.2 BSD City.',
                'sort_order' => 4,
            ],
            [
                'question'   => 'Bagaimana cara menghubungi layanan Rumah Yatim atau Bidang Usaha & Pemakaman?',
                'answer'     => 'Untuk program santunan/beasiswa Rumah Yatim maupun layanan pemakaman muslim bagi warga Muslim BSD, silakan menghubungi sekretariat Yayasan KKMB di (021) 2223 2616, (021) 5382 993, 0877 7164 5274, atau kirim pesan melalui halaman Kontak.',
                'sort_order' => 5,
            ],
        ];

        $this->db->table('faq')->insertBatch($data);
    }
}
