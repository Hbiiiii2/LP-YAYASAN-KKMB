<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run()
    {
        $this->db->query('SET FOREIGN_KEY_CHECKS=0');
        $this->db->table('news')->truncate();
        $this->db->query('SET FOREIGN_KEY_CHECKS=1');
        $data = [
            [
                'category'     => 'Keagamaan',
                'tags'         => json_encode(['halal-bi-halal', 'silaturrahim', 'kkmb', 'bsd']),
                'title'        => 'Halal Bi Halal & Silaturrahim Dewan Pembina, Pengawas, Pengurus, dan Warga Muslim BSD',
                'slug'         => 'halal-bi-halal-silaturrahim-keluarga-besar-yayasan-kkmb-bsd',
                'excerpt'      => 'Keluarga besar Yayasan KKMB bersama Dewan Pembina, Dewan Pengawas, Dewan Pengurus, dan pendidik Al-Madinah Islamic Center menggelar Halal Bi Halal untuk mempererat tali silaturrahim warga Muslim BSD.',
                'content'      => '<p>Dalam rangka mempererat tali silaturrahim antar warga Muslim BSD, <strong>Yayasan Kerukunan Keluarga Muslim BSD (KKMB)</strong> melalui <strong>Bidang Keagamaan</strong> menyelenggarakan kegiatan <strong>Halal Bi Halal dan Silaturrahim Keluarga Besar KKMB</strong> yang dihadiri jajaran Dewan Pembina, Dewan Pengawas, Dewan Pengurus, pimpinan unit pendidikan Al-Madinah Islamic Center, serta tokoh masyarakat BSD.</p><p>Acara berlangsung hangat dalam nuansa <em>Al-Ukhuwah Al-Islamiyah</em> dan meneguhkan komitmen bersama dalam menjalankan amanah empat bidang yayasan: Keagamaan, Pendidikan, Sosial Kemanusiaan &amp; Rumah Yatim, serta Usaha &amp; Pemakaman.</p>',
                'image'        => '/themes/ykkmb/img/hero-dakwah.jpg',
                'author'       => 'I. Bidang Keagamaan KKMB',
                'published_at' => '2026-12-18 08:30:00',
                'status'       => 'published',
                'is_featured'  => 1,
            ],
            [
                'category'     => 'Pendidikan',
                'tags'         => json_encode(['ppdb', 'al-madinah', 'pendidikan', 'kkmb']),
                'title'        => 'Penerimaan Murid Baru Al-Madinah Islamic Center KKMB (TK–SMA) Tahun Ajaran 2026/2027',
                'slug'         => 'ppdb-al-madinah-islamic-center-kkmb-2026-2027',
                'excerpt'      => 'Bidang Pendidikan Yayasan KKMB membuka pendaftaran peserta didik baru jenjang TK, SD, SMP, dan SMA Al-Madinah Islamic Center di Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City.',
                'content'      => '<p><strong>II. Bidang Pendidikan Yayasan KKMB</strong> resmi membuka <strong>Penerimaan Peserta Didik Baru (PPDB / SPMB) Tahun Ajaran 2026/2027</strong> untuk seluruh satuan pendidikan <strong>Al-Madinah Islamic Center KKMB</strong>, meliputi TK Islam Al-Madinah KKMB, SD Al-Madinah Islamic Center, SMP Al-Madinah Islamic Center KKMB, dan SMA Al-Madinah Islamic Center KKMB.</p><p>Pendaftaran dapat dilakukan melalui menu <strong>PPDB / SPMB Online</strong> atau berkunjung langsung ke kompleks Al-Madinah Islamic Center KKMB di Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City, Serpong - Tangsel 15321, Telp. (021) 2223 2616 / 5382 993 / 0877 7164 5274.</p>',
                'image'        => '/themes/ykkmb/img/hero-pendidikan.jpg',
                'author'       => 'II. Bidang Pendidikan KKMB',
                'published_at' => '2026-12-12 09:00:00',
                'status'       => 'published',
                'is_featured'  => 1,
            ],
            [
                'category'     => 'Sosial & Yatim',
                'tags'         => json_encode(['rumah-yatim', 'sosial', 'kemanusiaan', 'santunan']),
                'title'        => 'Penyaluran Beasiswa & Santunan Rutin Rumah Yatim KKMB Sektor III.2 BSD',
                'slug'         => 'penyaluran-beasiswa-santunan-rumah-yatim-kkmb-bsd',
                'excerpt'      => 'Bidang Sosial Kemanusiaan & Rumah Yatim menyalurkan dukungan pendidikan, perlengkapan belajar, dan santunan berkala bagi anak yatim serta keluarga dhuafa di sekitar BSD.',
                'content'      => '<p>Melalui <strong>III. Bidang Sosial Kemanusiaan &amp; Rumah Yatim</strong>, Yayasan KKMB kembali menyalurkan santunan berkala serta dukungan pendidikan bagi anak-anak binaan Rumah Yatim dan kaum dhuafa di wilayah BSD dan Serpong.</p><blockquote>“Kepedulian sosial warga Muslim BSD adalah kekuatan utama untuk memastikan anak-anak yatim dapat tumbuh, belajar di Al-Madinah, dan meraih masa depan yang mandiri.”</blockquote><p>Seluruh amanah donatur dicatat dan dilaporkan secara tertib sebagai wujud transparansi pengelolaan dana umat Yayasan KKMB.</p>',
                'image'        => '/themes/ykkmb/img/hero-yatim.jpg',
                'author'       => 'III. Bidang Sosial & Rumah Yatim',
                'published_at' => '2026-11-28 10:15:00',
                'status'       => 'published',
                'is_featured'  => 1,
            ],
            [
                'category'     => 'Usaha & Pemakaman',
                'tags'         => json_encode(['usaha', 'pemakaman', 'ekonomi-ummat', 'kkmb']),
                'title'        => 'Penguatan Layanan Pemakaman Muslim & Program Pemberdayaan Ekonomi Ummat BSD',
                'slug'         => 'penguatan-layanan-pemakaman-muslim-pemberdayaan-ekonomi-ummat-bsd',
                'excerpt'      => 'Bidang Usaha & Pemakaman Yayasan KKMB terus meningkatkan kualitas layanan pemakaman muslim bagi warga BSD sekaligus menggerakkan program pemberdayaan ekonomi keluarga.',
                'content'      => '<p><strong>IV. Bidang Usaha &amp; Pemakaman Yayasan KKMB</strong> menghadirkan layanan terpadu bagi warga Muslim BSD, mencakup koordinasi fasilitas dan tata laksana pemakaman muslim sesuai syariat Islam serta pengembangan unit usaha produktif dan pendampingan ekonomi ummat.</p><p>Warga Muslim BSD yang membutuhkan informasi layanan maupun ingin berkolaborasi dalam pemberdayaan ekonomi ummat dapat menghubungi sekretariat Yayasan KKMB di nomor (021) 2223 2616, (021) 5382 993, atau 0877 7164 5274.</p>',
                'image'        => '/themes/ykkmb/img/pillar-pemberdayaan.jpg',
                'author'       => 'IV. Bidang Usaha & Pemakaman',
                'published_at' => '2026-11-15 11:00:00',
                'status'       => 'published',
                'is_featured'  => 1,
            ],
        ];

        $this->db->table('news')->insertBatch($data);
    }
}
