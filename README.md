# Website Resmi Yayasan Kerukunan Keluarga Muslim BSD (YKKMB / KKMB)

Portal web dan CMS resmi **Yayasan Kerukunan Keluarga Muslim BSD (KKMB)** — **Al-Madinah Islamic Center KKMB** (Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City, Serpong, Tangerang Selatan 15321).

Dibangun menggunakan **CodeIgniter 4 (PHP 8.5)** dengan tema khusus **`ykkmb`** yang mengusung tata letak filantropi editorial modern serta palet warna resmi dari logo Yayasan KKMB.

## Fitur Utama
- **Beranda Editorial Yayasan:** Orbit Glass Hero Slider (3 slide), Strip Nilai, Band Jejak Pengabdian, Visi & Misi Resmi, 4 Bidang Resmi Yayasan, Sambutan Ketua Umum, Tata Kelola & Unit Al-Madinah, Kabar Terbaru, Laporan & Publikasi, serta Footer 5 Kolom.
- **Empat Bidang Resmi Yayasan KKMB:**
  1. I. Bidang Keagamaan
  2. II. Bidang Pendidikan (Al-Madinah Islamic Center KKMB: TK, SD, SMP, SMA)
  3. III. Bidang Sosial Kemanusiaan & Rumah Yatim
  4. IV. Bidang Usaha & Pemakaman
- **Struktur Kepengurusan Resmi 2026 (1447–1448 H):** Dewan Pembina (8 tokoh), Dewan Pengawas (7 tokoh), dan Dewan Pengurus (13 tokoh) pada halaman `/teachers`.
- **PPDB / SPMB Online (`/spmb`):** Formulir pendaftaran daring, unggah berkas persyaratan, dan cek status pendaftaran.
- **CMS Admin (`/admin`):** Manajemen berita, program, agenda, galeri, unduhan, pengurus, pesan masuk, SPMB, dan pengaturan tema.

---

## Menjalankan dengan Docker (Direkomendasikan)

### 1. Menjalankan Full Stack (Web + MySQL 8.4)
Database `ykkmb_db` akan terinisialisasi otomatis dari `docker/initdb/01-ykkmb_db.sql` saat pertama kali container dijalankan:

```bash
docker compose up -d --build
```

Akses website di: **http://localhost:8080**

### 2. Build Docker Image Secara Mandiri
```bash
docker build -t lp-yayasan-kkmb:latest .
```

### 3. Pull Image dari GitHub Container Registry (GHCR)
Setiap push ke branch `main` otomatis membangun dan mempublikasikan Docker image melalui GitHub Actions (`.github/workflows/docker-publish.yml`):

```bash
docker pull ghcr.io/hbiiiii2/lp-yayasan-kkmb:latest
```

---

## Menjalankan Secara Lokal (Laragon / PHP 8.5)
1. Salin `.env.example` menjadi `.env` dan sesuaikan koneksi MySQL.
2. Buat database `ykkmb_db` lalu jalankan migrasi & seeder:
   ```bash
   composer install
   php spark migrate
   php spark db:seed DatabaseSeeder
   php spark serve --port 8080
   ```
3. Buka **http://localhost:8080**.
