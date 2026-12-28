<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('settings')->truncate();
        $settings = [
            // Site identity (resmi sesuai profil Yayasan KKMB / Al-Madinah Islamic Center KKMB 2026)
            ['site_name', 'Yayasan Kerukunan Keluarga Muslim BSD'],
            ['site_tagline', 'Al-Madinah Islamic Center KKMB · Al-Ukhuwah Al-Islamiyah'],
            ['site_description', 'Yayasan Kerukunan Keluarga Muslim BSD (KKMB / YKKMB) — Al-Madinah Islamic Center KKMB, berkhidmat di Bidang Keagamaan, Pendidikan, Sosial Kemanusiaan & Rumah Yatim, serta Usaha & Pemakaman di BSD City, Tangerang Selatan.'],
            ['site_logo_text', 'YKKMB BSD'],
            ['site_logo_icon', 'school'],
            ['site_url', 'https://almadinahkkmb.sch.id'],

            // Contact info (resmi dari profil Yayasan KKMB 2026)
            ['contact_phone', '(021) 2223 2616 / (021) 5382 993 / 0877 7164 5274'],
            ['contact_email', 'sekretariat@almadinahkkmb.sch.id'],
            ['contact_address', 'Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City, Serpong - Tangsel 15321'],
            ['contact_hours', 'Senin – Jumat, 07.30 – 16.00 WIB · Fax. (021) 5382 993'],

            // Social media
            ['social_facebook', 'https://www.facebook.com/'],
            ['social_instagram', 'https://www.instagram.com/'],
            ['social_youtube', 'https://www.youtube.com/'],
            ['social_tiktok', ''],

            // SEO / Meta
            ['meta_author', 'Yayasan Kerukunan Keluarga Muslim BSD (KKMB)'],
            ['meta_keywords', 'YKKMB, KKMB BSD, Yayasan Kerukunan Keluarga Muslim BSD, Al-Madinah Islamic Center KKMB, almadinahkkmb.sch.id, Bidang Keagamaan, Bidang Pendidikan, Rumah Yatim BSD, Pemakaman Muslim BSD'],
            ['meta_description', 'Website resmi Yayasan Kerukunan Keluarga Muslim BSD (KKMB) — Al-Madinah Islamic Center KKMB, Jl. Puspita Raya L1 No. 1A Sektor III.2 BSD City, Serpong, Tangsel 15321.'],

            // Hero section
            ['hero_badge', 'Al-Madinah Islamic Center KKMB · 2026 / 1447–1448 H'],
            ['hero_title', 'Meningkatkan Iman, Ukhuwah & Kepedulian Sosial Warga Muslim BSD.'],
            ['hero_subtitle', 'Yayasan Kerukunan Keluarga Muslim BSD (KKMB) bergerak di Bidang Keagamaan, Pendidikan, Sosial Kemanusiaan & Rumah Yatim, serta Bidang Usaha & Pemakaman di BSD City, Serpong, Tangerang Selatan.'],
            ['hero_btn_primary_text', 'Daftar PPDB Al-Madinah'],
            ['hero_btn_primary_url', 'spmb'],
            ['hero_btn_secondary_text', 'Profil & Pengurus KKMB'],
            ['hero_btn_secondary_url', 'profile'],
            ['spmb_url', 'https://almadinahkkmb.sch.id'],

            // Hero stats (JSON)
            ['hero_stats', json_encode([
                ['label' => 'Bidang Resmi', 'value' => '4 Bidang', 'icon' => 'layers'],
                ['label' => 'Organ Pengurus', 'value' => '28 Tokoh', 'icon' => 'users'],
                ['label' => 'Berdiri Sejak', 'value' => '1993', 'icon' => 'calendar'],
            ])],

            // Principal / Ketua Umum Dewan Pengurus Yayasan KKMB 2026 (JSON)
            ['principal', json_encode([
                'name' => 'H. Herman A.E',
                'photo' => '/themes/ykkmb/img/pengurus/ketua-umum-herman-ae.jpg',
                'role' => 'Ketua Umum Dewan Pengurus',
                'role_title' => 'Ketua Umum Dewan Pengurus Yayasan KKMB',
                'quote' => 'Yayasan KKMB berkhidmat meningkatkan iman dan taqwa, mempererat tali silaturrahim antar warga Muslim BSD, serta menumbuhkan kepedulian sosial dalam rangka pemberdayaan ekonomi ummat.',
                'welcome_message' => 'Assalamu’alaikum warahmatullahi wabarakatuh. Bersama Dewan Pembina (dipimpin Ir. H. Eko Ariwandono), Dewan Pengawas (dipimpin H. Djodjo Subagdja, SE), dan seluruh jajaran Dewan Pengurus Yayasan Kerukunan Keluarga Muslim BSD (KKMB), kami terus menguatkan empat bidang pengabdian: Bidang Keagamaan, Bidang Pendidikan melalui Al-Madinah Islamic Center KKMB, Bidang Sosial Kemanusiaan & Rumah Yatim, serta Bidang Usaha & Pemakaman demi kemaslahatan warga Muslim BSD dan sekitarnya.',
                'sambutan' => 'Assalamu’alaikum warahmatullahi wabarakatuh. Selamat datang di portal resmi Yayasan Kerukunan Keluarga Muslim BSD (KKMB) — Al-Madinah Islamic Center KKMB.',
                'education' => 'Al-Madinah Islamic Center KKMB · Periode 2026 (1447–1448 H)',
                'years_of_service' => 'Yayasan Kerukunan Keluarga Muslim BSD',
            ])],

            // About — Visi, Misi & Tujuan Resmi Yayasan KKMB (JSON)
            ['about', json_encode([
                'image' => '/themes/ykkmb/img/gedung-almadinah-kkmb.jpg',
                'content_title' => 'Yayasan Kerukunan Keluarga Muslim BSD — Al-Madinah Islamic Center KKMB',
                'content_1' => 'Yayasan Kerukunan Keluarga Muslim BSD (KKMB / YKKMB) merupakan lembaga sosial, keagamaan, kemanusiaan, dan pendidikan warga Muslim di kawasan Bumi Serpong Damai (BSD) yang berpusat di Al-Madinah Islamic Center KKMB, Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City, Serpong, Tangerang Selatan.',
                'content_2' => 'Dengan semangat Al-Ukhuwah Al-Islamiyah (الأخوة الإسلامية), Yayasan KKMB menjalankan empat bidang utama: I. Bidang Keagamaan, II. Bidang Pendidikan (menaungi Perguruan Islam Al-Madinah TK, SD, SMP, SMA), III. Bidang Sosial Kemanusiaan & Rumah Yatim, serta IV. Bidang Usaha & Pemakaman.',
                'visi' => 'Yayasan KKMB memiliki Visi, Misi dan Tujuan di Bidang Sosial, Keagamaan, Kemanusiaan dan Pendidikan untuk meningkatkan Iman dan Taqwa, mempererat silaturrahim warga Muslim BSD, serta pemberdayaan ekonomi ummat.',
                'misi' => "Meningkatkan Iman dan Taqwa warga Muslim BSD;\nMeningkatkan tali silaturrahim antar warga Muslim BSD;\nMeningkatkan kepedulian sosial dalam rangka pemberdayaan ekonomi ummat",
                'accreditation' => '1447–1448 H',
                'accreditation_label' => 'Al-Madinah Islamic Center KKMB · Sektor III.2 BSD City',
                'highlights' => [
                    ['title' => 'I. Bidang Keagamaan', 'desc' => 'Dipimpin Ketua I DR. H. Agus Wahyudi — kajian keislaman, pembinaan ibadah, majelis taklim, dan peningkatan iman serta taqwa warga Muslim BSD.'],
                    ['title' => 'II. Bidang Pendidikan', 'desc' => 'Dipimpin Ketua II Ir. Hj. Tati Nuryanti Aristianto — pengelolaan pendidikan formal Al-Madinah Islamic Center KKMB jenjang TK, SD, SMP, dan SMA.'],
                    ['title' => 'III. Bidang Sosial Kemanusiaan & Rumah Yatim', 'desc' => 'Dipimpin Ketua III Hj. Ruby Tirzana, SE, MM — pengasuhan Rumah Yatim, santunan dhuafa, kepedulian sosial, dan aksi kemanusiaan.'],
                    ['title' => 'IV. Bidang Usaha & Pemakaman', 'desc' => 'Dipimpin Ketua IV H. Heri Subagyo, SH, MH — pemberdayaan ekonomi ummat, pengelolaan unit usaha yayasan, serta layanan pemakaman muslim bagi warga BSD.'],
                ],
            ])],

            // Section settings (JSON)
            ['section_settings', json_encode([
                'hero' => ['title' => 'Yayasan Kerukunan Keluarga Muslim BSD', 'subtitle' => 'Al-Madinah Islamic Center KKMB · Sektor III.2 BSD City', 'icon' => 'school', 'show' => true],
                'profile' => ['title' => 'Tentang Yayasan KKMB', 'subtitle' => 'Visi, misi, tujuan, dan struktur Dewan Pembina, Pengawas & Pengurus', 'icon' => 'compass', 'show' => true],
                'programs' => ['title' => 'Empat Bidang Resmi Yayasan KKMB', 'subtitle' => 'Keagamaan, Pendidikan, Sosial Kemanusiaan & Rumah Yatim, serta Usaha & Pemakaman', 'icon' => 'layers', 'show' => true],
                'extracurriculars' => ['title' => 'Pembinaan & Ekstrakurikuler', 'subtitle' => 'Tahfidz, sains, kepemimpinan, dan bakat peserta didik Al-Madinah', 'icon' => 'sparkles', 'show' => true],
                'teachers' => ['title' => 'Struktur Kepengurusan Yayasan KKMB', 'subtitle' => 'Dewan Pembina, Dewan Pengawas, dan Dewan Pengurus Yayasan KKMB 2026', 'icon' => 'users', 'show' => true],
                'achievements' => ['title' => 'Prestasi & Capaian', 'subtitle' => 'Rekam jejak capaian akademik, tahfidz, dan kompetisi siswa Al-Madinah', 'icon' => 'trophy', 'show' => true],
                'testimonials' => ['title' => 'Suara Komunitas', 'subtitle' => 'Kisah wali murid, alumni Al-Madinah, dan warga Muslim BSD', 'icon' => 'message-circle', 'show' => true],
                'news' => ['title' => 'Kabar Terbaru dari Lapangan', 'subtitle' => 'Liputan kegiatan Bidang Keagamaan, Pendidikan, Rumah Yatim, dan Usaha', 'icon' => 'newspaper', 'show' => true],
                'events' => ['title' => 'Agenda Yayasan & Kajian', 'subtitle' => 'Kalender kegiatan resmi Yayasan KKMB dan Al-Madinah Islamic Center', 'icon' => 'calendar', 'show' => true],
                'gallery' => ['title' => 'Galeri Kegiatan', 'subtitle' => 'Dokumentasi gedung Al-Madinah Islamic Center, Halal Bi Halal, dan kegiatan umat', 'icon' => 'images', 'show' => true],
                'faq' => ['title' => 'Tanya Jawab (FAQ)', 'subtitle' => 'Informasi seputar Yayasan KKMB, PPDB Al-Madinah, Rumah Yatim, dan layanan pemakaman', 'icon' => 'help-circle', 'show' => true],
                'downloads' => ['title' => 'Laporan & Publikasi', 'subtitle' => 'Brosur PPDB, profil yayasan, dan dokumen publikasi resmi KKMB', 'icon' => 'file-text', 'show' => true],
                'contact' => ['title' => 'Kontak & Kemitraan', 'subtitle' => 'Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City, Serpong - Tangsel 15321', 'icon' => 'map-pin', 'show' => true],
            ])],

            // Page banners (JSON)
            ['page_banners', json_encode([
                'news' => ['badge' => 'Kabar dari Lapangan', 'title' => 'Berita & Kegiatan Yayasan KKMB BSD', 'subtitle' => 'Liputan kegiatan Bidang Keagamaan, Pendidikan Al-Madinah, Sosial & Rumah Yatim, serta Usaha & Pemakaman'],
                'single_post' => ['badge' => 'Publikasi KKMB', 'title' => 'Baca Kabar', 'subtitle' => 'Dokumentasi lengkap kegiatan Yayasan Kerukunan Keluarga Muslim BSD'],
                'pages' => ['badge' => 'Informasi Resmi', 'title' => 'Informasi Yayasan KKMB BSD', 'subtitle' => 'Informasi resmi Al-Madinah Islamic Center KKMB'],
                'downloads' => ['badge' => 'Laporan & Publikasi', 'title' => 'Pusat Dokumen & Publikasi KKMB', 'subtitle' => 'Brosur PPDB Al-Madinah, profil & struktur pengurus KKMB, serta informasi layanan yayasan'],
            ])],

            // Footer
            ['footer_description', 'Yayasan Kerukunan Keluarga Muslim BSD (KKMB) — Al-Madinah Islamic Center KKMB. Meningkatkan iman dan taqwa, silaturrahim warga Muslim BSD, serta kepedulian sosial dan pemberdayaan ekonomi ummat.'],
            ['footer_copyright', '© 1993–2026 Yayasan Kerukunan Keluarga Muslim BSD (KKMB) · almadinahkkmb.sch.id'],
            ['footer_services', json_encode([
                ['label' => 'I. Bidang Keagamaan', 'url' => 'program/bidang-keagamaan'],
                ['label' => 'II. Bidang Pendidikan', 'url' => 'program/bidang-pendidikan'],
                ['label' => 'III. Bidang Sosial & Rumah Yatim', 'url' => 'program/bidang-sosial-kemanusiaan-dan-rumah-yatim'],
                ['label' => 'IV. Bidang Usaha & Pemakaman', 'url' => 'program/bidang-usaha-dan-pemakaman'],
            ])],
            ['footer_links', json_encode([
                ['label' => 'PPDB Al-Madinah', 'url' => 'spmb'],
                ['label' => 'Visi, Misi & Profil', 'url' => 'profile'],
                ['label' => 'Dewan Pembina & Pengurus', 'url' => 'teachers'],
                ['label' => 'Laporan & Publikasi', 'url' => 'downloads'],
                ['label' => 'Kontak & Sekretariat', 'url' => 'contact'],
            ])],

            // Active Theme -> YKKMB
            ['active_theme', 'ykkmb'],

            // Counter stats (JSON) — strictly grounded in official 2026 KKMB facts
            ['counter_stats', json_encode([
                ['icon' => 'calendar', 'number' => '1993', 'suffix' => '', 'label' => 'Berdiri di BSD City'],
                ['icon' => 'layers', 'number' => '4', 'suffix' => '', 'label' => 'Bidang Resmi Yayasan'],
                ['icon' => 'graduation-cap', 'number' => '4', 'suffix' => '', 'label' => 'Jenjang Al-Madinah (TK–SMA)'],
                ['icon' => 'users', 'number' => '28', 'suffix' => '', 'label' => 'Pembina, Pengawas & Pengurus'],
            ])],

            // SPMB steps (JSON)
            ['spmb_steps', json_encode([
                ['title' => 'Pilih Jenjang Al-Madinah', 'desc' => 'Pilih unit TK, SD, SMP, atau SMA Al-Madinah Islamic Center KKMB'],
                ['title' => 'Isi Formulir Daring', 'desc' => 'Lengkapi biodata calon siswa dan data orang tua/wali'],
                ['title' => 'Unggah Berkas Persyaratan', 'desc' => 'KK, Akta Kelahiran, Ijazah/SKL/Rapor, dan pas foto'],
                ['title' => 'Verifikasi & Observasi', 'desc' => 'Konfirmasi jadwal observasi & silaturahim via WhatsApp panitia'],
                ['title' => 'Pengumuman & Daftar Ulang', 'desc' => 'Penerbitan surat penerimaan resmi Al-Madinah Islamic Center KKMB'],
            ])],

            // Integrated portals (JSON)
            ['school_apps', json_encode(default_school_apps(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)],
        ];

        $this->db->table('settings')->insertBatch(
            array_map(fn($s) => ['key' => $s[0], 'value' => $s[1]], $settings)
        );
    }
}
