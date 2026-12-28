<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ExtracurricularSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('extracurriculars')->truncate();
        $data = [
            ['title' => 'Tahfidz & Tahsin Al-Qur’an', 'description' => 'Pembinaan hafalan Al-Qur’an berjenjang dan perbaikan bacaan tajwid bagi siswa TK, SD, SMP, SMA Al-Madinah serta santri asrama.', 'icon' => 'book-open', 'icon_color' => '#2b923f', 'sort_order' => 1],
            ['title' => 'Karya Ilmiah & Klub Sains', 'description' => 'Wadah eksperimen sains, matematika, literasi teknologi, dan pembinaan kompetisi akademik pelajar.', 'icon' => 'flask-conical', 'icon_color' => '#47649e', 'sort_order' => 2],
            ['title' => 'Pramuka & Kepemimpinan', 'description' => 'Pembentukan karakter mandiri, disiplin, tangguh, dan kepedulian sosial melalui kegiatan kepramukaan dan OSIS.', 'icon' => 'compass', 'icon_color' => '#165229', 'sort_order' => 3],
            ['title' => 'Seni Islami, Kaligrafi & Hadroh', 'description' => 'Pelestarian seni kaligrafi Arab, nasyid, hadroh, dan pidato dakwah untuk menumbuhkan kepercayaan diri siswa.', 'icon' => 'sparkles', 'icon_color' => '#9376ae', 'sort_order' => 4],
            ['title' => 'Olahraga & Bela Diri', 'description' => 'Pembinaan kebugaran jasmani dan sportivitas melalui futsal, panahan, bulu tangkis, dan pencak silat.', 'icon' => 'trophy', 'icon_color' => '#47649e', 'sort_order' => 5],
            ['title' => 'Klub Bahasa Arab & Inggris', 'description' => 'Latihan percakapan harian, debat pelajar, dan penguasaan dua bahasa internasional sebagai bekal masa depan.', 'icon' => 'globe', 'icon_color' => '#2b923f', 'sort_order' => 6],
        ];

        $this->db->table('extracurriculars')->insertBatch($data);
    }
}
