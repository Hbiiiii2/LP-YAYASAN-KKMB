<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TeacherSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('teachers')->truncate();

        // Susunan resmi 28 tokoh Yayasan KKMB (2026 / 1447-1448 H) sesuai profil kalender resmi
        // Kolom `experience` menyimpan nama organ yayasan agar tampilan dapat mengelompokkan 3 dewan secara rapi.
        $data = [
            // === DEWAN PEMBINA YAYASAN KKMB (8) ===
            [
                'name'       => 'Ir. H. Eko Ariwandono',
                'photo'      => '/themes/ykkmb/img/pengurus/ketua-pembina-eko-ariwandono.jpg',
                'role'       => 'Ketua Dewan Pembina Yayasan KKMB',
                'experience' => 'Dewan Pembina Yayasan KKMB',
                'education'  => 'Ketua Dewan Pembina',
                'sort_order' => 1,
            ],
            [
                'name'       => 'Drs. H. Taufiq Kamil',
                'photo'      => '',
                'role'       => 'Anggota Dewan Pembina',
                'experience' => 'Dewan Pembina Yayasan KKMB',
                'education'  => 'Anggota',
                'sort_order' => 2,
            ],
            [
                'name'       => 'Drs. H. Sardjono',
                'photo'      => '',
                'role'       => 'Anggota Dewan Pembina',
                'experience' => 'Dewan Pembina Yayasan KKMB',
                'education'  => 'Anggota',
                'sort_order' => 3,
            ],
            [
                'name'       => 'H. Saifullah A.R., MBA',
                'photo'      => '',
                'role'       => 'Anggota Dewan Pembina',
                'experience' => 'Dewan Pembina Yayasan KKMB',
                'education'  => 'Anggota',
                'sort_order' => 4,
            ],
            [
                'name'       => 'Dr. H.M. Taufik Chaldun, Sp.OG',
                'photo'      => '',
                'role'       => 'Anggota Dewan Pembina',
                'experience' => 'Dewan Pembina Yayasan KKMB',
                'education'  => 'Anggota',
                'sort_order' => 5,
            ],
            [
                'name'       => 'DR. H. Bachtiar Chamsyah, SE',
                'photo'      => '',
                'role'       => 'Anggota Dewan Pembina',
                'experience' => 'Dewan Pembina Yayasan KKMB',
                'education'  => 'Anggota',
                'sort_order' => 6,
            ],
            [
                'name'       => 'Drs. H. Israwandi Buono Wikarto',
                'photo'      => '',
                'role'       => 'Anggota Dewan Pembina',
                'experience' => 'Dewan Pembina Yayasan KKMB',
                'education'  => 'Anggota',
                'sort_order' => 7,
            ],
            [
                'name'       => 'Dra. Hj. Saraswati Chazanah, MM',
                'photo'      => '',
                'role'       => 'Anggota Dewan Pembina',
                'experience' => 'Dewan Pembina Yayasan KKMB',
                'education'  => 'Anggota',
                'sort_order' => 8,
            ],

            // === DEWAN PENGAWAS (7) ===
            [
                'name'       => 'H. Djodjo Subagdja, SE',
                'photo'      => '/themes/ykkmb/img/pengurus/ketua-pengawas-djodjo-subagdja.jpg',
                'role'       => 'Ketua Dewan Pengawas',
                'experience' => 'Dewan Pengawas',
                'education'  => 'Ketua Dewan Pengawas',
                'sort_order' => 9,
            ],
            [
                'name'       => 'Drs. H. Sugeng Palono, MM',
                'photo'      => '',
                'role'       => 'Anggota Dewan Pengawas',
                'experience' => 'Dewan Pengawas',
                'education'  => 'Anggota',
                'sort_order' => 10,
            ],
            [
                'name'       => 'Ir. H. Wahidin Sitompul, MM',
                'photo'      => '',
                'role'       => 'Anggota Dewan Pengawas',
                'experience' => 'Dewan Pengawas',
                'education'  => 'Anggota',
                'sort_order' => 11,
            ],
            [
                'name'       => 'H. Na\'im Machzyumi',
                'photo'      => '',
                'role'       => 'Anggota Dewan Pengawas',
                'experience' => 'Dewan Pengawas',
                'education'  => 'Anggota',
                'sort_order' => 12,
            ],
            [
                'name'       => 'H. Dedi Arifin',
                'photo'      => '',
                'role'       => 'Anggota Dewan Pengawas',
                'experience' => 'Dewan Pengawas',
                'education'  => 'Anggota',
                'sort_order' => 13,
            ],
            [
                'name'       => 'Ir. H. Djuhaedi Mustar, MM',
                'photo'      => '',
                'role'       => 'Anggota Dewan Pengawas',
                'experience' => 'Dewan Pengawas',
                'education'  => 'Anggota',
                'sort_order' => 14,
            ],
            [
                'name'       => 'Ir. H. Tarsilo Prihandoko',
                'photo'      => '',
                'role'       => 'Anggota Dewan Pengawas',
                'experience' => 'Dewan Pengawas',
                'education'  => 'Anggota',
                'sort_order' => 15,
            ],

            // === DEWAN PENGURUS (13) ===
            [
                'name'       => 'H. Herman A.E',
                'photo'      => '/themes/ykkmb/img/pengurus/ketua-umum-herman-ae.jpg',
                'role'       => 'Ketua Umum Dewan Pengurus',
                'experience' => 'Dewan Pengurus',
                'education'  => 'Ketua Umum Dewan Pengurus',
                'sort_order' => 16,
            ],
            [
                'name'       => 'H. Amarmono',
                'photo'      => '',
                'role'       => 'Sekretaris Umum',
                'experience' => 'Dewan Pengurus',
                'education'  => 'Sekretariat Umum',
                'sort_order' => 17,
            ],
            [
                'name'       => 'H. Suhaimi Ismodi, SH',
                'photo'      => '',
                'role'       => 'Wakil Sekretaris Umum',
                'experience' => 'Dewan Pengurus',
                'education'  => 'Sekretariat Umum',
                'sort_order' => 18,
            ],
            [
                'name'       => 'H. Darmawan Sutanto, SE, MM',
                'photo'      => '',
                'role'       => 'Bendahara Umum',
                'experience' => 'Dewan Pengurus',
                'education'  => 'Keuangan Yayasan',
                'sort_order' => 19,
            ],
            [
                'name'       => 'DR. H. Agus Wahyudi',
                'photo'      => '',
                'role'       => 'Ketua I Bidang Keagamaan',
                'experience' => 'Dewan Pengurus',
                'education'  => 'I. Bidang Keagamaan',
                'sort_order' => 20,
            ],
            [
                'name'       => 'Ir. Hj. Tati Nuryanti Aristianto',
                'photo'      => '',
                'role'       => 'Ketua II Bidang Pendidikan',
                'experience' => 'Dewan Pengurus',
                'education'  => 'II. Bidang Pendidikan',
                'sort_order' => 21,
            ],
            [
                'name'       => 'Hj. Ruby Tirzana, SE, MM',
                'photo'      => '',
                'role'       => 'Ketua III Bid. Sosial Kemanusiaan & Rumah Yatim',
                'experience' => 'Dewan Pengurus',
                'education'  => 'III. Bidang Sosial Kemanusiaan & Rumah Yatim',
                'sort_order' => 22,
            ],
            [
                'name'       => 'H. Heri Subagyo, SH, MH',
                'photo'      => '',
                'role'       => 'Ketua IV Bidang Usaha & Pemakaman',
                'experience' => 'Dewan Pengurus',
                'education'  => 'IV. Bidang Usaha & Pemakaman',
                'sort_order' => 23,
            ],
            [
                'name'       => 'Iwan S. Hadikusumo',
                'photo'      => '',
                'role'       => 'Sekretaris I',
                'experience' => 'Dewan Pengurus',
                'education'  => 'Kesekretariatan',
                'sort_order' => 24,
            ],
            [
                'name'       => 'Ir. Hj. Erni Yunianti',
                'photo'      => '',
                'role'       => 'Sekretaris II',
                'experience' => 'Dewan Pengurus',
                'education'  => 'Kesekretariatan',
                'sort_order' => 25,
            ],
            [
                'name'       => 'Ir. Hj. Dwiyanti Artriata',
                'photo'      => '',
                'role'       => 'Sekretaris III',
                'experience' => 'Dewan Pengurus',
                'education'  => 'Kesekretariatan',
                'sort_order' => 26,
            ],
            [
                'name'       => 'Drh. H. Zainal Zakir',
                'photo'      => '',
                'role'       => 'Sekretaris IV',
                'experience' => 'Dewan Pengurus',
                'education'  => 'Kesekretariatan',
                'sort_order' => 27,
            ],
            [
                'name'       => 'Rizky Prihadi Tjahyanto, S.Sos, M.E',
                'photo'      => '',
                'role'       => 'Bendahara I',
                'experience' => 'Dewan Pengurus',
                'education'  => 'Keuangan Yayasan',
                'sort_order' => 28,
            ],
        ];

        $now = date('Y-m-d H:i:s');
        foreach ($data as &$row) {
            $row['social_facebook']  = '';
            $row['social_instagram'] = '';
            $row['social_linkedin']  = '';
            $row['show']             = 1;
            $row['created_at']       = $now;
            $row['updated_at']       = $now;
        }

        $this->db->table('teachers')->insertBatch($data);
    }
}
