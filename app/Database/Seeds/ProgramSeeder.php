<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('programs')->truncate();
        $data = [
            [
                'title'            => 'I. Bidang Keagamaan',
                'slug'             => 'bidang-keagamaan',
                'description'      => 'Dipimpin oleh Ketua I DR. H. Agus Wahyudi — meningkatkan iman dan taqwa serta mempererat tali silaturrahim antar warga Muslim BSD melalui dakwah, kajian, dan kegiatan keagamaan.',
                'content'          => '<p><strong>I. Bidang Keagamaan</strong> Yayasan Kerukunan Keluarga Muslim BSD (KKMB), dipimpin oleh <strong>Ketua I DR. H. Agus Wahyudi</strong>, bertugas menggerakkan syiar Islam, kajian keilmuan, dan pembinaan ruhani warga Muslim BSD agar iman dan taqwa serta kerukunan antar keluarga muslim senantiasa terjaga.</p><p>Kegiatan yang diselenggarakan meliputi kajian rutin dan tematik keluarga sakinah, Halal Bi Halal dan silaturrahim akbar Dewan Pembina, Dewan Pengawas, Dewan Pengurus, dan warga BSD, peringatan Hari Besar Islam, serta layanan pembinaan ibadah di kompleks Al-Madinah Islamic Center KKMB.</p>',
                'learning_points'  => implode("\n", [
                    'Kajian rutin keislaman, fiqih muamalah, dan peningkatan iman serta taqwa warga Muslim BSD',
                    'Forum silaturrahim dan Halal Bi Halal antar warga Muslim BSD lintas sektor',
                    'Majelis taklim, tahsin Al-Qur’an, dan pembinaan keluarga sakinah',
                    'Penyelenggaraan syiar Ramadhan, shalat Id, peringatan Hari Besar Islam, dan ibadah Qurban',
                    'Koordinasi dakwah sejuk dan harmonis dalam semangat Al-Ukhuwah Al-Islamiyah',
                ]),
                'career_prospects' => implode("\n", [
                    'Ketua I Bidang Keagamaan: DR. H. Agus Wahyudi',
                    'Peningkatan Iman & Taqwa Warga Muslim BSD',
                    'Terjalinnya Silaturrahim Antar Keluarga Muslim BSD',
                    'Syiar Islam Rahmatan lil ‘Alamin di Sektor III.2 BSD',
                ]),
                'icon'             => 'book-open',
                'media_type'       => 'image',
                'image'            => 'themes/ykkmb/img/hero-dakwah.jpg',
                'sort_order'       => 1,
            ],
            [
                'title'            => 'II. Bidang Pendidikan',
                'slug'             => 'bidang-pendidikan',
                'description'      => 'Dipimpin oleh Ketua II Ir. Hj. Tati Nuryanti Aristianto — menaungi Al-Madinah Islamic Center KKMB dari jenjang TK, SD, SMP, hingga SMA di Sektor III.2 BSD City.',
                'content'          => '<p><strong>II. Bidang Pendidikan</strong> Yayasan KKMB, dipimpin oleh <strong>Ketua II Ir. Hj. Tati Nuryanti Aristianto</strong>, mengelola kompleks pendidikan resmi <strong>Al-Madinah Islamic Center KKMB</strong> yang beralamat di Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City, Serpong, Tangerang Selatan.</p><p>Menaungi empat satuan pendidikan berjenjang — <strong>TK Islam Al-Madinah KKMB</strong>, <strong>SD Al-Madinah Islamic Center</strong> (NPSN 69754602), <strong>SMP Al-Madinah Islamic Center KKMB</strong> (NPSN 69761906), dan <strong>SMA Al-Madinah Islamic Center KKMB</strong> (NPSN 69830370) — program pendidikan memadukan kurikulum nasional, pembinaan akhlak Islami, tahfidz Al-Qur’an, dan akses beasiswa bagi anak yatim serta dhuafa.</p>',
                'learning_points'  => implode("\n", [
                    'TK Islam Al-Madinah KKMB — pondasi akhlak Islami, literasi awal, dan pembiasaan ibadah',
                    'SD Al-Madinah Islamic Center (NPSN 69754602) — pendidikan dasar terpadu dan tahfidz',
                    'SMP Al-Madinah Islamic Center KKMB (NPSN 69761906) — penguatan akademik, sains, dan adab remaja',
                    'SMA Al-Madinah Islamic Center KKMB (NPSN 69830370) — persiapan studi lanjut dan kepemimpinan',
                    'Portal resmi pendidikan terintegrasi di almadinahkkmb.sch.id',
                ]),
                'career_prospects' => implode("\n", [
                    'Ketua II Bidang Pendidikan: Ir. Hj. Tati Nuryanti Aristianto',
                    '4 Jenjang Pendidikan Formal Terintegrasi (TK–SMA)',
                    'Generasi Muslim Berilmu, Beriman & Berakhlak Mulia',
                    'Akses Pendidikan Berkualitas bagi Warga & Anak Yatim',
                ]),
                'icon'             => 'graduation-cap',
                'media_type'       => 'image',
                'image'            => 'themes/ykkmb/img/hero-pendidikan.jpg',
                'sort_order'       => 2,
            ],
            [
                'title'            => 'III. Bidang Sosial Kemanusiaan & Rumah Yatim',
                'slug'             => 'bidang-sosial-kemanusiaan-dan-rumah-yatim',
                'description'      => 'Dipimpin oleh Ketua III Hj. Ruby Tirzana, SE, MM — mengelola Rumah Yatim KKMB, santunan dhuafa, beasiswa pendidikan, dan aksi kemanusiaan warga Muslim BSD.',
                'content'          => '<p><strong>III. Bidang Sosial Kemanusiaan &amp; Rumah Yatim</strong> Yayasan KKMB, dipimpin oleh <strong>Ketua III Hj. Ruby Tirzana, SE, MM</strong>, hadir mewujudkan misi kepedulian sosial warga Muslim BSD melalui pengelolaan <strong>Rumah Yatim KKMB</strong>, santunan rutin anak yatim dan kaum dhuafa, serta respon aksi kemanusiaan.</p><p>Anak-anak binaan Rumah Yatim mendapatkan pengasuhan penuh kasih, dukungan pendidikan di Al-Madinah Islamic Center KKMB, pembinaan karakter Qur’ani, serta bantuan kebutuhan dasar yang dikelola secara amanah dan transparan.</p>',
                'learning_points'  => implode("\n", [
                    'Pengelolaan dan pengasuhan terpadu Rumah Yatim KKMB di Kompleks Al-Madinah BSD',
                    'Program beasiswa pendidikan dan perlengkapan sekolah bagi anak yatim serta dhuafa',
                    'Santunan rutin bulanan, paket sembako, dan kebahagiaan Ramadhan bersama dhuafa',
                    'Aksi tanggap sosial kemanusiaan dan bakti sosial kesehatan di wilayah Serpong & Tangsel',
                    'Pelaporan amanah donatur dan zakat-infak-sedekah secara terbuka',
                ]),
                'career_prospects' => implode("\n", [
                    'Ketua III Bidang Sosial & Rumah Yatim: Hj. Ruby Tirzana, SE, MM',
                    'Hak Pendidikan & Pengasuhan Anak Yatim Terjamin',
                    'Penyaluran Kepedulian Warga BSD Tepat Sasaran',
                    'Sinergi Filantropi & Kemanusiaan Berkelanjutan',
                ]),
                'icon'             => 'heart-handshake',
                'media_type'       => 'image',
                'image'            => 'themes/ykkmb/img/hero-yatim.jpg',
                'sort_order'       => 3,
            ],
            [
                'title'            => 'IV. Bidang Usaha & Pemakaman',
                'slug'             => 'bidang-usaha-dan-pemakaman',
                'description'      => 'Dipimpin oleh Ketua IV H. Heri Subagyo, SH, MH — menggerakkan pemberdayaan ekonomi ummat, unit usaha kemandirian yayasan, serta layanan pemakaman muslim bagi warga BSD.',
                'content'          => '<p><strong>IV. Bidang Usaha &amp; Pemakaman</strong> Yayasan KKMB, dipimpin oleh <strong>Ketua IV H. Heri Subagyo, SH, MH</strong>, menjalankan amanah penting dalam dua mandat utama: memperkuat kemandirian dan pemberdayaan ekonomi ummat melalui pengelolaan unit usaha yayasan, sekaligus memberikan layanan penyelenggaraan dan fasilitas <strong>pemakaman muslim</strong> bagi keluarga besar warga Muslim BSD.</p><p>Keberadaan Bidang Usaha &amp; Pemakaman menjadi penopang keberlanjutan amal usaha KKMB sekaligus layanan sosial yang sangat dibutuhkan oleh keluarga muslim di kawasan Bumi Serpong Damai.</p>',
                'learning_points'  => implode("\n", [
                    'Pengelolaan layanan dan koordinasi fasilitas pemakaman muslim bagi warga Muslim BSD',
                    'Pendampingan tata laksana pemulasaraan jenazah sesuai syariat Islam bagi keluarga warga',
                    'Pengembangan unit usaha produktif yayasan untuk mendukung kemandirian operasional sosial & pendidikan',
                    'Program pemberdayaan ekonomi ummat dan pendampingan usaha mikro keluarga binaan',
                    'Layanan informasi cepat sekretariat melalui (021) 2223 2616, (021) 5382 993, dan 0877 7164 5274',
                ]),
                'career_prospects' => implode("\n", [
                    'Ketua IV Bidang Usaha & Pemakaman: H. Heri Subagyo, SH, MH',
                    'Layanan Pemakaman Muslim Amanah bagi Warga BSD',
                    'Kemandirian Unit Usaha & Pemberdayaan Ekonomi Ummat',
                    'Keberlanjutan Program Sosial & Pendidikan KKMB',
                ]),
                'icon'             => 'briefcase',
                'media_type'       => 'image',
                'image'            => 'themes/ykkmb/img/pillar-pemberdayaan.jpg',
                'sort_order'       => 4,
            ],
        ];

        $this->db->table('programs')->insertBatch($data);
    }
}
