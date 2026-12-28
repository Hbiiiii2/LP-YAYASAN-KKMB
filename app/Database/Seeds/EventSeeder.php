<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('events')->truncate();
        $data = [
            [
                'title'       => 'Open House & Sosialisasi PPDB Perguruan Islam Al-Madinah',
                'slug'        => 'open-house-ppdb-perguruan-islam-al-madinah-2027',
                'description' => 'Kunjungan fasilitas TK, SD, SMP, dan SMA Al-Madinah Islamic Center serta dialog kurikulum terpadu bersama pimpinan sekolah dan pengurus YKKMB.',
                'location'    => 'Kompleks Al-Madinah, Jl. Puspita Raya Blok L1 No. 1A BSD',
                'event_date'  => '2027-01-16',
                'event_time'  => '08.30 WIB',
                'sort_order'  => 1,
            ],
            [
                'title'       => 'Kajian Ahad Pagi & Silaturahim Warga Muslim BSD',
                'slug'        => 'kajian-ahad-pagi-ukhuwah-muslim-bsd',
                'description' => 'Kajian tematik pembinaan keluarga sakinah dan pendidikan anak dalam Islam terbuka untuk seluruh warga BSD City dan sekitarnya.',
                'location'    => 'Masjid Kompleks Islamic Center Al-Madinah BSD',
                'event_date'  => '2027-01-24',
                'event_time'  => '07.30 WIB',
                'sort_order'  => 2,
            ],
            [
                'title'       => 'Santunan Rutin Anak Yatim & Bakti Sosial Sektor III.2',
                'slug'        => 'santunan-rutin-anak-yatim-bakti-sosial-bsd',
                'description' => 'Penyaluran paket kebutuhan belajar, santunan bulanan anak yatim mukim & non-mukim, serta silaturahim bersama donatur YKKMB.',
                'location'    => 'Aula Asrama Rumah Yatim Al-Madinah BSD',
                'event_date'  => '2027-02-06',
                'event_time'  => '09.00 WIB',
                'sort_order'  => 3,
            ],
            [
                'title'       => 'Tarhib Ramadhan & Musabaqah Tahfidz Siswa Al-Madinah',
                'slug'        => 'tarhib-ramadhan-musabaqah-tahfidz-al-madinah',
                'description' => 'Menyambut bulan suci Ramadhan dengan lomba tahfidz Al-Qur’an antar jenjang TK–SMA serta penggalangan program Ramadhan Berbagi YKKMB.',
                'location'    => 'Kompleks Perguruan Islam Al-Madinah BSD City',
                'event_date'  => '2027-02-14',
                'event_time'  => '08.00 WIB',
                'sort_order'  => 4,
            ],
        ];

        $this->db->table('events')->insertBatch($data);
    }
}
