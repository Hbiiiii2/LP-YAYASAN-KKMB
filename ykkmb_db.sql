-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: ykkmb_db
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `achievements`
--

DROP TABLE IF EXISTS `achievements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `achievements` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `student_name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `class_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `achievement` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `level` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `year` year DEFAULT NULL,
  `medal` enum('gold','silver','bronze') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'gold',
  `sort_order` tinyint unsigned DEFAULT '0',
  `show` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `achievements`
--

LOCK TABLES `achievements` WRITE;
/*!40000 ALTER TABLE `achievements` DISABLE KEYS */;
INSERT INTO `achievements` VALUES (1,'Kontingen Tahfidz Al-Madinah',NULL,'SMP Al-Madinah IC KKMB','Juara 1 Musabaqah Hifdzil Qur’an (MHQ) Pelajar Tingkat Kecamatan Serpong','Kota Tangerang Selatan',2026,'gold',1,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(2,'Tim Olimpiade Sains Al-Madinah',NULL,'SMA Al-Madinah IC KKMB','Penghargaan Peserta Terbaik Olimpiade Sains Nasional (OSN) Tingkat Kota','Kota Tangerang Selatan',2026,'silver',2,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(3,'Delegasi Pidato Bahasa Arab & Inggris',NULL,'SMP Al-Madinah IC KKMB','Juara 1 Lomba Khitobah & Dai Cilik Pelajar Islam BSD','Kota Tangerang Selatan',2025,'gold',3,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(4,'Siswa SD Al-Madinah IC',NULL,'SD Al-Madinah Islamic Center','Juara 2 Festival Tunas Bahasa Ibu & Kaligrafi Islam','Provinsi Banten',2025,'silver',4,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(5,'Tim Pramuka & Paskibra Al-Madinah',NULL,'Perguruan Islam Al-Madinah','Juara 3 Lomba Ketangkasan & Kedisiplinan Pramuka Penggalang','Kota Tangerang Selatan',2025,'bronze',5,1,'2026-12-28 20:25:10','2026-12-28 20:25:10');
/*!40000 ALTER TABLE `achievements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_messages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_messages_read` (`is_read`),
  KEY `idx_messages_created` (`created_at`,`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `downloads`
--

DROP TABLE IF EXISTS `downloads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `downloads` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `url` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `file_size` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sort_order` int unsigned DEFAULT '0',
  `show` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_downloads_category` (`category`),
  KEY `idx_downloads_sort_order` (`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `downloads`
--

LOCK TABLES `downloads` WRITE;
/*!40000 ALTER TABLE `downloads` DISABLE KEYS */;
INSERT INTO `downloads` VALUES (1,'Profil Yayasan KKMB','Profil & Susunan Pengurus Yayasan KKMB 2026 (1447–1448 H)','Visi, misi, 4 bidang resmi, serta susunan Dewan Pembina, Dewan Pengawas, dan Dewan Pengurus Yayasan KKMB.','/themes/ykkmb/img/poster-ykkmb-2026.jpg','380 KB',1,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(2,'PPDB Al-Madinah','Brosur PPDB Al-Madinah Islamic Center KKMB (TK, SD, SMP, SMA)','Informasi lengkap jenjang pendidikan Al-Madinah, kurikulum terpadu, syarat pendaftaran, dan alur PPDB Online.','/spmb','1.6 MB',2,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(3,'Layanan Bidang Yayasan','Panduan Program Sosial Kemanusiaan & Rumah Yatim KKMB','Informasi program beasiswa pendidikan yatim-dhuafa dan tata cara penyaluran kepedulian sosial warga Muslim BSD.','/program/bidang-sosial-kemanusiaan-dan-rumah-yatim','1.1 MB',3,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(4,'Layanan Bidang Yayasan','Informasi Layanan Bidang Usaha & Pemakaman Muslim BSD','Panduan layanan pemakaman muslim bagi warga BSD serta kolaborasi pemberdayaan ekonomi ummat.','/program/bidang-usaha-dan-pemakaman','920 KB',4,1,'2026-12-28 20:25:10','2026-12-28 20:25:10');
/*!40000 ALTER TABLE `downloads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `events` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `event_date` date NOT NULL,
  `event_time` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sort_order` tinyint unsigned DEFAULT '0',
  `status` enum('upcoming','ongoing','completed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'upcoming',
  `show` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_events_date` (`event_date`),
  KEY `idx_events_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `events`
--

LOCK TABLES `events` WRITE;
/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES (1,'Open House & Sosialisasi PPDB Perguruan Islam Al-Madinah','open-house-ppdb-perguruan-islam-al-madinah-2027','Kunjungan fasilitas TK, SD, SMP, dan SMA Al-Madinah Islamic Center serta dialog kurikulum terpadu bersama pimpinan sekolah dan pengurus YKKMB.','Kompleks Al-Madinah, Jl. Puspita Raya Blok L1 No. 1A BSD','2027-01-16','08.30 WIB',1,'upcoming',1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(2,'Kajian Ahad Pagi & Silaturahim Warga Muslim BSD','kajian-ahad-pagi-ukhuwah-muslim-bsd','Kajian tematik pembinaan keluarga sakinah dan pendidikan anak dalam Islam terbuka untuk seluruh warga BSD City dan sekitarnya.','Masjid Kompleks Islamic Center Al-Madinah BSD','2027-01-24','07.30 WIB',2,'upcoming',1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(3,'Santunan Rutin Anak Yatim & Bakti Sosial Sektor III.2','santunan-rutin-anak-yatim-bakti-sosial-bsd','Penyaluran paket kebutuhan belajar, santunan bulanan anak yatim mukim & non-mukim, serta silaturahim bersama donatur YKKMB.','Aula Asrama Rumah Yatim Al-Madinah BSD','2027-02-06','09.00 WIB',3,'upcoming',1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(4,'Tarhib Ramadhan & Musabaqah Tahfidz Siswa Al-Madinah','tarhib-ramadhan-musabaqah-tahfidz-al-madinah','Menyambut bulan suci Ramadhan dengan lomba tahfidz Al-Qur’an antar jenjang TK–SMA serta penggalangan program Ramadhan Berbagi YKKMB.','Kompleks Perguruan Islam Al-Madinah BSD City','2027-02-14','08.00 WIB',4,'upcoming',1,'2026-12-28 20:25:10','2026-12-28 20:25:10');
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `extracurriculars`
--

DROP TABLE IF EXISTS `extracurriculars`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `extracurriculars` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `icon` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'star',
  `icon_color` varchar(7) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT '#14b8a6',
  `sort_order` tinyint unsigned DEFAULT '0',
  `show` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `extracurriculars`
--

LOCK TABLES `extracurriculars` WRITE;
/*!40000 ALTER TABLE `extracurriculars` DISABLE KEYS */;
INSERT INTO `extracurriculars` VALUES (1,'Tahfidz & Tahsin Al-Qur’an','Pembinaan hafalan Al-Qur’an berjenjang dan perbaikan bacaan tajwid bagi siswa TK, SD, SMP, SMA Al-Madinah serta santri asrama.','book-open','#2b923f',1,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(2,'Karya Ilmiah & Klub Sains','Wadah eksperimen sains, matematika, literasi teknologi, dan pembinaan kompetisi akademik pelajar.','flask-conical','#47649e',2,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(3,'Pramuka & Kepemimpinan','Pembentukan karakter mandiri, disiplin, tangguh, dan kepedulian sosial melalui kegiatan kepramukaan dan OSIS.','compass','#165229',3,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(4,'Seni Islami, Kaligrafi & Hadroh','Pelestarian seni kaligrafi Arab, nasyid, hadroh, dan pidato dakwah untuk menumbuhkan kepercayaan diri siswa.','sparkles','#9376ae',4,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(5,'Olahraga & Bela Diri','Pembinaan kebugaran jasmani dan sportivitas melalui futsal, panahan, bulu tangkis, dan pencak silat.','trophy','#47649e',5,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(6,'Klub Bahasa Arab & Inggris','Latihan percakapan harian, debat pelajar, dan penguasaan dua bahasa internasional sebagai bekal masa depan.','globe','#2b923f',6,1,'2026-12-28 20:25:10','2026-12-28 20:25:10');
/*!40000 ALTER TABLE `extracurriculars` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `faq`
--

DROP TABLE IF EXISTS `faq`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `faq` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `question` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `answer` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `category` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sort_order` tinyint unsigned DEFAULT '0',
  `show` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faq`
--

LOCK TABLES `faq` WRITE;
/*!40000 ALTER TABLE `faq` DISABLE KEYS */;
INSERT INTO `faq` VALUES (1,'Apa saja 4 Bidang Resmi di Yayasan Kerukunan Keluarga Muslim BSD (KKMB)?','Yayasan KKMB menjalankan 4 bidang utama: (I) Bidang Keagamaan, (II) Bidang Pendidikan (Al-Madinah Islamic Center KKMB TK–SMA), (III) Bidang Sosial Kemanusiaan & Rumah Yatim, serta (IV) Bidang Usaha & Pemakaman.',NULL,1,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(2,'Apa Visi, Misi, dan Tujuan resmi Yayasan KKMB BSD?','Yayasan KKMB memiliki Visi, Misi, dan Tujuan di Bidang Sosial, Keagamaan, Kemanusiaan, dan Pendidikan yaitu: (1) Meningkatkan Iman dan Taqwa warga Muslim BSD, (2) Meningkatkan tali silaturrahim antar warga Muslim BSD, dan (3) Meningkatkan kepedulian sosial dalam rangka pemberdayaan ekonomi ummat.',NULL,2,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(3,'Di mana alamat dan nomor telepon resmi Al-Madinah Islamic Center KKMB?','Alamat resmi: Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City, Serpong - Tangsel 15321. Telepon: (021) 2223 2616, (021) 5382 993, dan 0877 7164 5274 · Fax. (021) 5382 993 · Website: almadinahkkmb.sch.id.',NULL,3,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(4,'Bagaimana cara mendaftar PPDB Al-Madinah Islamic Center KKMB (TK, SD, SMP, SMA)?','Orang tua / wali murid dapat mengisi formulir pendaftaran daring di menu PPDB / SPMB Online (/spmb) pada website ini, atau datang langsung ke Kompleks Al-Madinah Islamic Center KKMB di Sektor III.2 BSD City.',NULL,4,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(5,'Bagaimana cara menghubungi layanan Rumah Yatim atau Bidang Usaha & Pemakaman?','Untuk program santunan/beasiswa Rumah Yatim maupun layanan pemakaman muslim bagi warga Muslim BSD, silakan menghubungi sekretariat Yayasan KKMB di (021) 2223 2616, (021) 5382 993, 0877 7164 5274, atau kirim pesan melalui halaman Kontak.',NULL,5,1,'2026-12-28 20:25:10','2026-12-28 20:25:10');
/*!40000 ALTER TABLE `faq` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `galleries`
--

DROP TABLE IF EXISTS `galleries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `galleries` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `caption` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT '0',
  `sort_order` tinyint unsigned DEFAULT '0',
  `show` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `galleries`
--

LOCK TABLES `galleries` WRITE;
/*!40000 ALTER TABLE `galleries` DISABLE KEYS */;
INSERT INTO `galleries` VALUES (1,'Kompleks','/themes/ykkmb/img/gedung-almadinah-kkmb.jpg','Gedung Al-Madinah Islamic Center — Kerukunan Keluarga Muslim BSD, Sektor III.2 BSD City',1,1,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(2,'Pendidikan','/themes/ykkmb/img/hero-pendidikan.jpg','Pembelajaran kolaboratif siswa Al-Madinah Islamic Center KKMB BSD',1,2,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(3,'Sosial & Yatim','/themes/ykkmb/img/hero-yatim.jpg','Pendampingan belajar dan santunan Rumah Yatim KKMB BSD',1,3,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(4,'Keagamaan','/themes/ykkmb/img/hero-dakwah.jpg','Suasana kebersamaan jamaah dan kegiatan Bidang Keagamaan KKMB BSD',1,4,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(5,'Ukhuwah','/themes/ykkmb/img/about-ukhuwah.jpg','Silaturrahim pengurus, pendidik, dan keluarga besar Muslim BSD',1,5,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(6,'Usaha & Pemakaman','/themes/ykkmb/img/pillar-pemberdayaan.jpg','Pemberdayaan ekonomi ummat & kegiatan Bidang Usaha KKMB',0,6,1,'2026-12-28 20:25:10','2026-12-28 20:25:10');
/*!40000 ALTER TABLE `galleries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menu_items`
--

DROP TABLE IF EXISTS `menu_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu_items` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int unsigned DEFAULT NULL,
  `title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `target` enum('_self','_blank') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT '_self',
  `icon` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `section_key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sort_order` int unsigned DEFAULT '0',
  `status` tinyint(1) DEFAULT '1',
  `type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'custom',
  `page_id` int unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`),
  KEY `page_id` (`page_id`),
  CONSTRAINT `menu_items_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `menu_items_ibfk_2` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu_items`
--

LOCK TABLES `menu_items` WRITE;
/*!40000 ALTER TABLE `menu_items` DISABLE KEYS */;
INSERT INTO `menu_items` VALUES (1,NULL,'Beranda','','_self',NULL,NULL,0,1,'system',NULL,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(2,NULL,'Profil','#profile','_self',NULL,'profile',1,1,'system',NULL,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(3,NULL,'Program','#programs','_self',NULL,'programs',2,1,'system',NULL,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(4,NULL,'Berita','news','_self',NULL,NULL,3,1,'system',NULL,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(5,NULL,'Kontak','#contact','_self',NULL,'contact',4,1,'system',NULL,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(6,NULL,'Lainnya','#','_self',NULL,NULL,5,1,'system',NULL,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(7,6,'Pengajar','#teachers','_self',NULL,'teachers',0,1,'system',NULL,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(8,6,'Prestasi','#achievements','_self',NULL,'achievements',1,1,'system',NULL,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(9,6,'Ekstrakurikuler','#extracurriculars','_self',NULL,'extracurriculars',2,1,'system',NULL,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(10,6,'Testimoni','#testimonials','_self',NULL,'testimonials',3,1,'system',NULL,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(11,6,'Galeri','#gallery','_self',NULL,'gallery',4,1,'system',NULL,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(12,6,'Agenda','#events','_self',NULL,'events',5,1,'system',NULL,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(13,6,'FAQ','#faq','_self',NULL,'faq',6,1,'system',NULL,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(14,6,'Download','downloads','_self',NULL,NULL,7,1,'system',NULL,'2026-12-28 20:25:10','2026-12-28 20:25:10');
/*!40000 ALTER TABLE `menu_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026-07-06-000001','App\\Database\\Migrations\\CreateDownloadsTable','default','App',1798462694,1),(2,'2026-07-06-000002','App\\Database\\Migrations\\DropImageFromEvents','default','App',1798462694,1),(3,'2026-07-07-000001','App\\Database\\Migrations\\CreatePagesAndMenuItems','default','App',1798462694,1),(4,'2026-07-08-000001','App\\Database\\Migrations\\AddTypeAndPageIdToMenuItems','default','App',1798462694,1),(5,'2026-07-22-000001','App\\Database\\Migrations\\AddUpdatedAtToGalleries','default','App',1798462694,1),(6,'2026-11-15-000001','App\\Database\\Migrations\\AddDetailAndMediaFieldsToPrograms','default','App',1798462694,1),(7,'2026-11-15-000002','App\\Database\\Migrations\\CreateSpmbApplicationsTable','default','App',1798462694,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `news`
--

DROP TABLE IF EXISTS `news`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `news` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tags` json DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `excerpt` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `author` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'Admin',
  `published_at` datetime DEFAULT NULL,
  `status` enum('draft','published','archived') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'draft',
  `is_featured` tinyint(1) DEFAULT '0',
  `meta_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `meta_description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `view_count` int unsigned DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_news_status` (`status`),
  KEY `idx_news_published` (`published_at`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `news`
--

LOCK TABLES `news` WRITE;
/*!40000 ALTER TABLE `news` DISABLE KEYS */;
INSERT INTO `news` VALUES (1,'Keagamaan','[\"halal-bi-halal\", \"silaturrahim\", \"kkmb\", \"bsd\"]','Halal Bi Halal & Silaturrahim Dewan Pembina, Pengawas, Pengurus, dan Warga Muslim BSD','halal-bi-halal-silaturrahim-keluarga-besar-yayasan-kkmb-bsd','Keluarga besar Yayasan KKMB bersama Dewan Pembina, Dewan Pengawas, Dewan Pengurus, dan pendidik Al-Madinah Islamic Center menggelar Halal Bi Halal untuk mempererat tali silaturrahim warga Muslim BSD.','<p>Dalam rangka mempererat tali silaturrahim antar warga Muslim BSD, <strong>Yayasan Kerukunan Keluarga Muslim BSD (KKMB)</strong> melalui <strong>Bidang Keagamaan</strong> menyelenggarakan kegiatan <strong>Halal Bi Halal dan Silaturrahim Keluarga Besar KKMB</strong> yang dihadiri jajaran Dewan Pembina, Dewan Pengawas, Dewan Pengurus, pimpinan unit pendidikan Al-Madinah Islamic Center, serta tokoh masyarakat BSD.</p><p>Acara berlangsung hangat dalam nuansa <em>Al-Ukhuwah Al-Islamiyah</em> dan meneguhkan komitmen bersama dalam menjalankan amanah empat bidang yayasan: Keagamaan, Pendidikan, Sosial Kemanusiaan &amp; Rumah Yatim, serta Usaha &amp; Pemakaman.</p>','/themes/ykkmb/img/hero-dakwah.jpg','I. Bidang Keagamaan KKMB','2026-12-18 08:30:00','published',1,NULL,NULL,0,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(2,'Pendidikan','[\"ppdb\", \"al-madinah\", \"pendidikan\", \"kkmb\"]','Penerimaan Murid Baru Al-Madinah Islamic Center KKMB (TK–SMA) Tahun Ajaran 2026/2027','ppdb-al-madinah-islamic-center-kkmb-2026-2027','Bidang Pendidikan Yayasan KKMB membuka pendaftaran peserta didik baru jenjang TK, SD, SMP, dan SMA Al-Madinah Islamic Center di Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City.','<p><strong>II. Bidang Pendidikan Yayasan KKMB</strong> resmi membuka <strong>Penerimaan Peserta Didik Baru (PPDB / SPMB) Tahun Ajaran 2026/2027</strong> untuk seluruh satuan pendidikan <strong>Al-Madinah Islamic Center KKMB</strong>, meliputi TK Islam Al-Madinah KKMB, SD Al-Madinah Islamic Center, SMP Al-Madinah Islamic Center KKMB, dan SMA Al-Madinah Islamic Center KKMB.</p><p>Pendaftaran dapat dilakukan melalui menu <strong>PPDB / SPMB Online</strong> atau berkunjung langsung ke kompleks Al-Madinah Islamic Center KKMB di Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City, Serpong - Tangsel 15321, Telp. (021) 2223 2616 / 5382 993 / 0877 7164 5274.</p>','/themes/ykkmb/img/hero-pendidikan.jpg','II. Bidang Pendidikan KKMB','2026-12-12 09:00:00','published',1,NULL,NULL,0,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(3,'Sosial & Yatim','[\"rumah-yatim\", \"sosial\", \"kemanusiaan\", \"santunan\"]','Penyaluran Beasiswa & Santunan Rutin Rumah Yatim KKMB Sektor III.2 BSD','penyaluran-beasiswa-santunan-rumah-yatim-kkmb-bsd','Bidang Sosial Kemanusiaan & Rumah Yatim menyalurkan dukungan pendidikan, perlengkapan belajar, dan santunan berkala bagi anak yatim serta keluarga dhuafa di sekitar BSD.','<p>Melalui <strong>III. Bidang Sosial Kemanusiaan &amp; Rumah Yatim</strong>, Yayasan KKMB kembali menyalurkan santunan berkala serta dukungan pendidikan bagi anak-anak binaan Rumah Yatim dan kaum dhuafa di wilayah BSD dan Serpong.</p><blockquote>“Kepedulian sosial warga Muslim BSD adalah kekuatan utama untuk memastikan anak-anak yatim dapat tumbuh, belajar di Al-Madinah, dan meraih masa depan yang mandiri.”</blockquote><p>Seluruh amanah donatur dicatat dan dilaporkan secara tertib sebagai wujud transparansi pengelolaan dana umat Yayasan KKMB.</p>','/themes/ykkmb/img/hero-yatim.jpg','III. Bidang Sosial & Rumah Yatim','2026-11-28 10:15:00','published',1,NULL,NULL,0,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(4,'Usaha & Pemakaman','[\"usaha\", \"pemakaman\", \"ekonomi-ummat\", \"kkmb\"]','Penguatan Layanan Pemakaman Muslim & Program Pemberdayaan Ekonomi Ummat BSD','penguatan-layanan-pemakaman-muslim-pemberdayaan-ekonomi-ummat-bsd','Bidang Usaha & Pemakaman Yayasan KKMB terus meningkatkan kualitas layanan pemakaman muslim bagi warga BSD sekaligus menggerakkan program pemberdayaan ekonomi keluarga.','<p><strong>IV. Bidang Usaha &amp; Pemakaman Yayasan KKMB</strong> menghadirkan layanan terpadu bagi warga Muslim BSD, mencakup koordinasi fasilitas dan tata laksana pemakaman muslim sesuai syariat Islam serta pengembangan unit usaha produktif dan pendampingan ekonomi ummat.</p><p>Warga Muslim BSD yang membutuhkan informasi layanan maupun ingin berkolaborasi dalam pemberdayaan ekonomi ummat dapat menghubungi sekretariat Yayasan KKMB di nomor (021) 2223 2616, (021) 5382 993, atau 0877 7164 5274.</p>','/themes/ykkmb/img/pillar-pemberdayaan.jpg','IV. Bidang Usaha & Pemakaman','2026-11-15 11:00:00','published',1,NULL,NULL,0,'2026-12-28 20:25:10','2026-12-28 20:25:10');
/*!40000 ALTER TABLE `news` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `news_comments`
--

DROP TABLE IF EXISTS `news_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `news_comments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `news_id` int unsigned NOT NULL,
  `parent_id` int unsigned DEFAULT NULL,
  `name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_approved` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `news_id` (`news_id`),
  KEY `parent_id` (`parent_id`),
  KEY `idx_comments_approved` (`is_approved`),
  KEY `idx_comments_created` (`created_at`,`id`),
  CONSTRAINT `news_comments_ibfk_1` FOREIGN KEY (`news_id`) REFERENCES `news` (`id`) ON DELETE CASCADE,
  CONSTRAINT `news_comments_ibfk_2` FOREIGN KEY (`parent_id`) REFERENCES `news_comments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `news_comments`
--

LOCK TABLES `news_comments` WRITE;
/*!40000 ALTER TABLE `news_comments` DISABLE KEYS */;
/*!40000 ALTER TABLE `news_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `excerpt` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('draft','published') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'draft',
  `meta_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `meta_description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `programs`
--

DROP TABLE IF EXISTS `programs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `programs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `slug` varchar(220) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `content` longtext COLLATE utf8mb4_general_ci,
  `learning_points` text COLLATE utf8mb4_general_ci,
  `career_prospects` text COLLATE utf8mb4_general_ci,
  `icon` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'star',
  `media_type` varchar(20) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'icon',
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link_text` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'Selengkapnya',
  `sort_order` tinyint unsigned DEFAULT '0',
  `show` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `programs`
--

LOCK TABLES `programs` WRITE;
/*!40000 ALTER TABLE `programs` DISABLE KEYS */;
INSERT INTO `programs` VALUES (1,'I. Bidang Keagamaan','bidang-keagamaan','Dipimpin oleh Ketua I DR. H. Agus Wahyudi — meningkatkan iman dan taqwa serta mempererat tali silaturrahim antar warga Muslim BSD melalui dakwah, kajian, dan kegiatan keagamaan.','<p><strong>I. Bidang Keagamaan</strong> Yayasan Kerukunan Keluarga Muslim BSD (KKMB), dipimpin oleh <strong>Ketua I DR. H. Agus Wahyudi</strong>, bertugas menggerakkan syiar Islam, kajian keilmuan, dan pembinaan ruhani warga Muslim BSD agar iman dan taqwa serta kerukunan antar keluarga muslim senantiasa terjaga.</p><p>Kegiatan yang diselenggarakan meliputi kajian rutin dan tematik keluarga sakinah, Halal Bi Halal dan silaturrahim akbar Dewan Pembina, Dewan Pengawas, Dewan Pengurus, dan warga BSD, peringatan Hari Besar Islam, serta layanan pembinaan ibadah di kompleks Al-Madinah Islamic Center KKMB.</p>','Kajian rutin keislaman, fiqih muamalah, dan peningkatan iman serta taqwa warga Muslim BSD\nForum silaturrahim dan Halal Bi Halal antar warga Muslim BSD lintas sektor\nMajelis taklim, tahsin Al-Qur’an, dan pembinaan keluarga sakinah\nPenyelenggaraan syiar Ramadhan, shalat Id, peringatan Hari Besar Islam, dan ibadah Qurban\nKoordinasi dakwah sejuk dan harmonis dalam semangat Al-Ukhuwah Al-Islamiyah','Ketua I Bidang Keagamaan: DR. H. Agus Wahyudi\nPeningkatan Iman & Taqwa Warga Muslim BSD\nTerjalinnya Silaturrahim Antar Keluarga Muslim BSD\nSyiar Islam Rahmatan lil ‘Alamin di Sektor III.2 BSD','book-open','image','themes/ykkmb/img/hero-dakwah.jpg',NULL,'Selengkapnya',1,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(2,'II. Bidang Pendidikan','bidang-pendidikan','Dipimpin oleh Ketua II Ir. Hj. Tati Nuryanti Aristianto — menaungi Al-Madinah Islamic Center KKMB dari jenjang TK, SD, SMP, hingga SMA di Sektor III.2 BSD City.','<p><strong>II. Bidang Pendidikan</strong> Yayasan KKMB, dipimpin oleh <strong>Ketua II Ir. Hj. Tati Nuryanti Aristianto</strong>, mengelola kompleks pendidikan resmi <strong>Al-Madinah Islamic Center KKMB</strong> yang beralamat di Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City, Serpong, Tangerang Selatan.</p><p>Menaungi empat satuan pendidikan berjenjang — <strong>TK Islam Al-Madinah KKMB</strong>, <strong>SD Al-Madinah Islamic Center</strong> (NPSN 69754602), <strong>SMP Al-Madinah Islamic Center KKMB</strong> (NPSN 69761906), dan <strong>SMA Al-Madinah Islamic Center KKMB</strong> (NPSN 69830370) — program pendidikan memadukan kurikulum nasional, pembinaan akhlak Islami, tahfidz Al-Qur’an, dan akses beasiswa bagi anak yatim serta dhuafa.</p>','TK Islam Al-Madinah KKMB — pondasi akhlak Islami, literasi awal, dan pembiasaan ibadah\nSD Al-Madinah Islamic Center (NPSN 69754602) — pendidikan dasar terpadu dan tahfidz\nSMP Al-Madinah Islamic Center KKMB (NPSN 69761906) — penguatan akademik, sains, dan adab remaja\nSMA Al-Madinah Islamic Center KKMB (NPSN 69830370) — persiapan studi lanjut dan kepemimpinan\nPortal resmi pendidikan terintegrasi di almadinahkkmb.sch.id','Ketua II Bidang Pendidikan: Ir. Hj. Tati Nuryanti Aristianto\n4 Jenjang Pendidikan Formal Terintegrasi (TK–SMA)\nGenerasi Muslim Berilmu, Beriman & Berakhlak Mulia\nAkses Pendidikan Berkualitas bagi Warga & Anak Yatim','graduation-cap','image','themes/ykkmb/img/hero-pendidikan.jpg',NULL,'Selengkapnya',2,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(3,'III. Bidang Sosial Kemanusiaan & Rumah Yatim','bidang-sosial-kemanusiaan-dan-rumah-yatim','Dipimpin oleh Ketua III Hj. Ruby Tirzana, SE, MM — mengelola Rumah Yatim KKMB, santunan dhuafa, beasiswa pendidikan, dan aksi kemanusiaan warga Muslim BSD.','<p><strong>III. Bidang Sosial Kemanusiaan &amp; Rumah Yatim</strong> Yayasan KKMB, dipimpin oleh <strong>Ketua III Hj. Ruby Tirzana, SE, MM</strong>, hadir mewujudkan misi kepedulian sosial warga Muslim BSD melalui pengelolaan <strong>Rumah Yatim KKMB</strong>, santunan rutin anak yatim dan kaum dhuafa, serta respon aksi kemanusiaan.</p><p>Anak-anak binaan Rumah Yatim mendapatkan pengasuhan penuh kasih, dukungan pendidikan di Al-Madinah Islamic Center KKMB, pembinaan karakter Qur’ani, serta bantuan kebutuhan dasar yang dikelola secara amanah dan transparan.</p>','Pengelolaan dan pengasuhan terpadu Rumah Yatim KKMB di Kompleks Al-Madinah BSD\nProgram beasiswa pendidikan dan perlengkapan sekolah bagi anak yatim serta dhuafa\nSantunan rutin bulanan, paket sembako, dan kebahagiaan Ramadhan bersama dhuafa\nAksi tanggap sosial kemanusiaan dan bakti sosial kesehatan di wilayah Serpong & Tangsel\nPelaporan amanah donatur dan zakat-infak-sedekah secara terbuka','Ketua III Bidang Sosial & Rumah Yatim: Hj. Ruby Tirzana, SE, MM\nHak Pendidikan & Pengasuhan Anak Yatim Terjamin\nPenyaluran Kepedulian Warga BSD Tepat Sasaran\nSinergi Filantropi & Kemanusiaan Berkelanjutan','heart-handshake','image','themes/ykkmb/img/hero-yatim.jpg',NULL,'Selengkapnya',3,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(4,'IV. Bidang Usaha & Pemakaman','bidang-usaha-dan-pemakaman','Dipimpin oleh Ketua IV H. Heri Subagyo, SH, MH — menggerakkan pemberdayaan ekonomi ummat, unit usaha kemandirian yayasan, serta layanan pemakaman muslim bagi warga BSD.','<p><strong>IV. Bidang Usaha &amp; Pemakaman</strong> Yayasan KKMB, dipimpin oleh <strong>Ketua IV H. Heri Subagyo, SH, MH</strong>, menjalankan amanah penting dalam dua mandat utama: memperkuat kemandirian dan pemberdayaan ekonomi ummat melalui pengelolaan unit usaha yayasan, sekaligus memberikan layanan penyelenggaraan dan fasilitas <strong>pemakaman muslim</strong> bagi keluarga besar warga Muslim BSD.</p><p>Keberadaan Bidang Usaha &amp; Pemakaman menjadi penopang keberlanjutan amal usaha KKMB sekaligus layanan sosial yang sangat dibutuhkan oleh keluarga muslim di kawasan Bumi Serpong Damai.</p>','Pengelolaan layanan dan koordinasi fasilitas pemakaman muslim bagi warga Muslim BSD\nPendampingan tata laksana pemulasaraan jenazah sesuai syariat Islam bagi keluarga warga\nPengembangan unit usaha produktif yayasan untuk mendukung kemandirian operasional sosial & pendidikan\nProgram pemberdayaan ekonomi ummat dan pendampingan usaha mikro keluarga binaan\nLayanan informasi cepat sekretariat melalui (021) 2223 2616, (021) 5382 993, dan 0877 7164 5274','Ketua IV Bidang Usaha & Pemakaman: H. Heri Subagyo, SH, MH\nLayanan Pemakaman Muslim Amanah bagi Warga BSD\nKemandirian Unit Usaha & Pemberdayaan Ekonomi Ummat\nKeberlanjutan Program Sosial & Pendidikan KKMB','briefcase','image','themes/ykkmb/img/pillar-pemberdayaan.jpg',NULL,'Selengkapnya',4,1,'2026-12-28 20:25:10','2026-12-28 20:25:10');
/*!40000 ALTER TABLE `programs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `key` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'site_name','Yayasan Kerukunan Keluarga Muslim BSD','2026-12-28 20:25:09','2026-12-28 20:25:09'),(2,'site_tagline','Al-Madinah Islamic Center KKMB · Al-Ukhuwah Al-Islamiyah','2026-12-28 20:25:09','2026-12-28 20:25:09'),(3,'site_description','Yayasan Kerukunan Keluarga Muslim BSD (KKMB / YKKMB) — Al-Madinah Islamic Center KKMB, berkhidmat di Bidang Keagamaan, Pendidikan, Sosial Kemanusiaan & Rumah Yatim, serta Usaha & Pemakaman di BSD City, Tangerang Selatan.','2026-12-28 20:25:09','2026-12-28 20:25:09'),(4,'site_logo_text','YKKMB BSD','2026-12-28 20:25:09','2026-12-28 20:25:09'),(5,'site_logo_icon','school','2026-12-28 20:25:09','2026-12-28 20:25:09'),(6,'site_url','https://almadinahkkmb.sch.id','2026-12-28 20:25:09','2026-12-28 20:25:09'),(7,'contact_phone','(021) 2223 2616 / (021) 5382 993 / 0877 7164 5274','2026-12-28 20:25:09','2026-12-28 20:25:09'),(8,'contact_email','sekretariat@almadinahkkmb.sch.id','2026-12-28 20:25:09','2026-12-28 20:25:09'),(9,'contact_address','Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City, Serpong - Tangsel 15321','2026-12-28 20:25:09','2026-12-28 20:25:09'),(10,'contact_hours','Senin – Jumat, 07.30 – 16.00 WIB · Fax. (021) 5382 993','2026-12-28 20:25:09','2026-12-28 20:25:09'),(11,'social_facebook','https://www.facebook.com/','2026-12-28 20:25:09','2026-12-28 20:25:09'),(12,'social_instagram','https://www.instagram.com/','2026-12-28 20:25:09','2026-12-28 20:25:09'),(13,'social_youtube','https://www.youtube.com/','2026-12-28 20:25:09','2026-12-28 20:25:09'),(14,'social_tiktok','','2026-12-28 20:25:09','2026-12-28 20:25:09'),(15,'meta_author','Yayasan Kerukunan Keluarga Muslim BSD (KKMB)','2026-12-28 20:25:09','2026-12-28 20:25:09'),(16,'meta_keywords','YKKMB, KKMB BSD, Yayasan Kerukunan Keluarga Muslim BSD, Al-Madinah Islamic Center KKMB, almadinahkkmb.sch.id, Bidang Keagamaan, Bidang Pendidikan, Rumah Yatim BSD, Pemakaman Muslim BSD','2026-12-28 20:25:09','2026-12-28 20:25:09'),(17,'meta_description','Website resmi Yayasan Kerukunan Keluarga Muslim BSD (KKMB) — Al-Madinah Islamic Center KKMB, Jl. Puspita Raya L1 No. 1A Sektor III.2 BSD City, Serpong, Tangsel 15321.','2026-12-28 20:25:09','2026-12-28 20:25:09'),(18,'hero_badge','Al-Madinah Islamic Center KKMB · 2026 / 1447–1448 H','2026-12-28 20:25:09','2026-12-28 20:25:09'),(19,'hero_title','Meningkatkan Iman, Ukhuwah & Kepedulian Sosial Warga Muslim BSD.','2026-12-28 20:25:09','2026-12-28 20:25:09'),(20,'hero_subtitle','Yayasan Kerukunan Keluarga Muslim BSD (KKMB) bergerak di Bidang Keagamaan, Pendidikan, Sosial Kemanusiaan & Rumah Yatim, serta Bidang Usaha & Pemakaman di BSD City, Serpong, Tangerang Selatan.','2026-12-28 20:25:09','2026-12-28 20:25:09'),(21,'hero_btn_primary_text','Daftar PPDB Al-Madinah','2026-12-28 20:25:09','2026-12-28 20:25:09'),(22,'hero_btn_primary_url','spmb','2026-12-28 20:25:09','2026-12-28 20:25:09'),(23,'hero_btn_secondary_text','Profil & Pengurus KKMB','2026-12-28 20:25:09','2026-12-28 20:25:09'),(24,'hero_btn_secondary_url','profile','2026-12-28 20:25:09','2026-12-28 20:25:09'),(25,'spmb_url','https://almadinahkkmb.sch.id','2026-12-28 20:25:09','2026-12-28 20:25:09'),(26,'hero_stats','[{\"label\":\"Bidang Resmi\",\"value\":\"4 Bidang\",\"icon\":\"layers\"},{\"label\":\"Organ Pengurus\",\"value\":\"28 Tokoh\",\"icon\":\"users\"},{\"label\":\"Berdiri Sejak\",\"value\":\"1993\",\"icon\":\"calendar\"}]','2026-12-28 20:25:09','2026-12-28 20:25:09'),(27,'principal','{\"name\":\"H. Herman A.E\",\"photo\":\"\\/themes\\/ykkmb\\/img\\/pengurus\\/ketua-umum-herman-ae.jpg\",\"role\":\"Ketua Umum Dewan Pengurus\",\"role_title\":\"Ketua Umum Dewan Pengurus Yayasan KKMB\",\"quote\":\"Yayasan KKMB berkhidmat meningkatkan iman dan taqwa, mempererat tali silaturrahim antar warga Muslim BSD, serta menumbuhkan kepedulian sosial dalam rangka pemberdayaan ekonomi ummat.\",\"welcome_message\":\"Assalamu\\u2019alaikum warahmatullahi wabarakatuh. Bersama Dewan Pembina (dipimpin Ir. H. Eko Ariwandono), Dewan Pengawas (dipimpin H. Djodjo Subagdja, SE), dan seluruh jajaran Dewan Pengurus Yayasan Kerukunan Keluarga Muslim BSD (KKMB), kami terus menguatkan empat bidang pengabdian: Bidang Keagamaan, Bidang Pendidikan melalui Al-Madinah Islamic Center KKMB, Bidang Sosial Kemanusiaan & Rumah Yatim, serta Bidang Usaha & Pemakaman demi kemaslahatan warga Muslim BSD dan sekitarnya.\",\"sambutan\":\"Assalamu\\u2019alaikum warahmatullahi wabarakatuh. Selamat datang di portal resmi Yayasan Kerukunan Keluarga Muslim BSD (KKMB) \\u2014 Al-Madinah Islamic Center KKMB.\",\"education\":\"Al-Madinah Islamic Center KKMB \\u00b7 Periode 2026 (1447\\u20131448 H)\",\"years_of_service\":\"Yayasan Kerukunan Keluarga Muslim BSD\"}','2026-12-28 20:25:09','2026-12-28 20:25:09'),(28,'about','{\"image\":\"\\/themes\\/ykkmb\\/img\\/gedung-almadinah-kkmb.jpg\",\"content_title\":\"Yayasan Kerukunan Keluarga Muslim BSD \\u2014 Al-Madinah Islamic Center KKMB\",\"content_1\":\"Yayasan Kerukunan Keluarga Muslim BSD (KKMB \\/ YKKMB) merupakan lembaga sosial, keagamaan, kemanusiaan, dan pendidikan warga Muslim di kawasan Bumi Serpong Damai (BSD) yang berpusat di Al-Madinah Islamic Center KKMB, Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City, Serpong, Tangerang Selatan.\",\"content_2\":\"Dengan semangat Al-Ukhuwah Al-Islamiyah (\\u0627\\u0644\\u0623\\u062e\\u0648\\u0629 \\u0627\\u0644\\u0625\\u0633\\u0644\\u0627\\u0645\\u064a\\u0629), Yayasan KKMB menjalankan empat bidang utama: I. Bidang Keagamaan, II. Bidang Pendidikan (menaungi Perguruan Islam Al-Madinah TK, SD, SMP, SMA), III. Bidang Sosial Kemanusiaan & Rumah Yatim, serta IV. Bidang Usaha & Pemakaman.\",\"visi\":\"Yayasan KKMB memiliki Visi, Misi dan Tujuan di Bidang Sosial, Keagamaan, Kemanusiaan dan Pendidikan untuk meningkatkan Iman dan Taqwa, mempererat silaturrahim warga Muslim BSD, serta pemberdayaan ekonomi ummat.\",\"misi\":\"Meningkatkan Iman dan Taqwa warga Muslim BSD;\\nMeningkatkan tali silaturrahim antar warga Muslim BSD;\\nMeningkatkan kepedulian sosial dalam rangka pemberdayaan ekonomi ummat\",\"accreditation\":\"1447\\u20131448 H\",\"accreditation_label\":\"Al-Madinah Islamic Center KKMB \\u00b7 Sektor III.2 BSD City\",\"highlights\":[{\"title\":\"I. Bidang Keagamaan\",\"desc\":\"Dipimpin Ketua I DR. H. Agus Wahyudi \\u2014 kajian keislaman, pembinaan ibadah, majelis taklim, dan peningkatan iman serta taqwa warga Muslim BSD.\"},{\"title\":\"II. Bidang Pendidikan\",\"desc\":\"Dipimpin Ketua II Ir. Hj. Tati Nuryanti Aristianto \\u2014 pengelolaan pendidikan formal Al-Madinah Islamic Center KKMB jenjang TK, SD, SMP, dan SMA.\"},{\"title\":\"III. Bidang Sosial Kemanusiaan & Rumah Yatim\",\"desc\":\"Dipimpin Ketua III Hj. Ruby Tirzana, SE, MM \\u2014 pengasuhan Rumah Yatim, santunan dhuafa, kepedulian sosial, dan aksi kemanusiaan.\"},{\"title\":\"IV. Bidang Usaha & Pemakaman\",\"desc\":\"Dipimpin Ketua IV H. Heri Subagyo, SH, MH \\u2014 pemberdayaan ekonomi ummat, pengelolaan unit usaha yayasan, serta layanan pemakaman muslim bagi warga BSD.\"}]}','2026-12-28 20:25:09','2026-12-28 20:25:09'),(29,'section_settings','{\"hero\":{\"title\":\"Yayasan Kerukunan Keluarga Muslim BSD\",\"subtitle\":\"Al-Madinah Islamic Center KKMB \\u00b7 Sektor III.2 BSD City\",\"icon\":\"school\",\"show\":true},\"profile\":{\"title\":\"Tentang Yayasan KKMB\",\"subtitle\":\"Visi, misi, tujuan, dan struktur Dewan Pembina, Pengawas & Pengurus\",\"icon\":\"compass\",\"show\":true},\"programs\":{\"title\":\"Empat Bidang Resmi Yayasan KKMB\",\"subtitle\":\"Keagamaan, Pendidikan, Sosial Kemanusiaan & Rumah Yatim, serta Usaha & Pemakaman\",\"icon\":\"layers\",\"show\":true},\"extracurriculars\":{\"title\":\"Pembinaan & Ekstrakurikuler\",\"subtitle\":\"Tahfidz, sains, kepemimpinan, dan bakat peserta didik Al-Madinah\",\"icon\":\"sparkles\",\"show\":true},\"teachers\":{\"title\":\"Struktur Kepengurusan Yayasan KKMB\",\"subtitle\":\"Dewan Pembina, Dewan Pengawas, dan Dewan Pengurus Yayasan KKMB 2026\",\"icon\":\"users\",\"show\":true},\"achievements\":{\"title\":\"Prestasi & Capaian\",\"subtitle\":\"Rekam jejak capaian akademik, tahfidz, dan kompetisi siswa Al-Madinah\",\"icon\":\"trophy\",\"show\":true},\"testimonials\":{\"title\":\"Suara Komunitas\",\"subtitle\":\"Kisah wali murid, alumni Al-Madinah, dan warga Muslim BSD\",\"icon\":\"message-circle\",\"show\":true},\"news\":{\"title\":\"Kabar Terbaru dari Lapangan\",\"subtitle\":\"Liputan kegiatan Bidang Keagamaan, Pendidikan, Rumah Yatim, dan Usaha\",\"icon\":\"newspaper\",\"show\":true},\"events\":{\"title\":\"Agenda Yayasan & Kajian\",\"subtitle\":\"Kalender kegiatan resmi Yayasan KKMB dan Al-Madinah Islamic Center\",\"icon\":\"calendar\",\"show\":true},\"gallery\":{\"title\":\"Galeri Kegiatan\",\"subtitle\":\"Dokumentasi gedung Al-Madinah Islamic Center, Halal Bi Halal, dan kegiatan umat\",\"icon\":\"images\",\"show\":true},\"faq\":{\"title\":\"Tanya Jawab (FAQ)\",\"subtitle\":\"Informasi seputar Yayasan KKMB, PPDB Al-Madinah, Rumah Yatim, dan layanan pemakaman\",\"icon\":\"help-circle\",\"show\":true},\"downloads\":{\"title\":\"Laporan & Publikasi\",\"subtitle\":\"Brosur PPDB, profil yayasan, dan dokumen publikasi resmi KKMB\",\"icon\":\"file-text\",\"show\":true},\"contact\":{\"title\":\"Kontak & Kemitraan\",\"subtitle\":\"Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City, Serpong - Tangsel 15321\",\"icon\":\"map-pin\",\"show\":true}}','2026-12-28 20:25:09','2026-12-28 20:25:09'),(30,'page_banners','{\"news\":{\"badge\":\"Kabar dari Lapangan\",\"title\":\"Berita & Kegiatan Yayasan KKMB BSD\",\"subtitle\":\"Liputan kegiatan Bidang Keagamaan, Pendidikan Al-Madinah, Sosial & Rumah Yatim, serta Usaha & Pemakaman\"},\"single_post\":{\"badge\":\"Publikasi KKMB\",\"title\":\"Baca Kabar\",\"subtitle\":\"Dokumentasi lengkap kegiatan Yayasan Kerukunan Keluarga Muslim BSD\"},\"pages\":{\"badge\":\"Informasi Resmi\",\"title\":\"Informasi Yayasan KKMB BSD\",\"subtitle\":\"Informasi resmi Al-Madinah Islamic Center KKMB\"},\"downloads\":{\"badge\":\"Laporan & Publikasi\",\"title\":\"Pusat Dokumen & Publikasi KKMB\",\"subtitle\":\"Brosur PPDB Al-Madinah, profil & struktur pengurus KKMB, serta informasi layanan yayasan\"}}','2026-12-28 20:25:09','2026-12-28 20:25:09'),(31,'footer_description','Yayasan Kerukunan Keluarga Muslim BSD (KKMB) — Al-Madinah Islamic Center KKMB. Meningkatkan iman dan taqwa, silaturrahim warga Muslim BSD, serta kepedulian sosial dan pemberdayaan ekonomi ummat.','2026-12-28 20:25:09','2026-12-28 20:25:09'),(32,'footer_copyright','© 1993–2026 Yayasan Kerukunan Keluarga Muslim BSD (KKMB) · almadinahkkmb.sch.id','2026-12-28 20:25:09','2026-12-28 20:25:09'),(33,'footer_services','[{\"label\":\"I. Bidang Keagamaan\",\"url\":\"program\\/bidang-keagamaan\"},{\"label\":\"II. Bidang Pendidikan\",\"url\":\"program\\/bidang-pendidikan\"},{\"label\":\"III. Bidang Sosial & Rumah Yatim\",\"url\":\"program\\/bidang-sosial-kemanusiaan-dan-rumah-yatim\"},{\"label\":\"IV. Bidang Usaha & Pemakaman\",\"url\":\"program\\/bidang-usaha-dan-pemakaman\"}]','2026-12-28 20:25:09','2026-12-28 20:25:09'),(34,'footer_links','[{\"label\":\"PPDB Al-Madinah\",\"url\":\"spmb\"},{\"label\":\"Visi, Misi & Profil\",\"url\":\"profile\"},{\"label\":\"Dewan Pembina & Pengurus\",\"url\":\"teachers\"},{\"label\":\"Laporan & Publikasi\",\"url\":\"downloads\"},{\"label\":\"Kontak & Sekretariat\",\"url\":\"contact\"}]','2026-12-28 20:25:09','2026-12-28 20:25:09'),(35,'active_theme','ykkmb','2026-12-28 20:25:09','2026-12-28 20:25:09'),(36,'counter_stats','[{\"icon\":\"calendar\",\"number\":\"1993\",\"suffix\":\"\",\"label\":\"Berdiri di BSD City\"},{\"icon\":\"layers\",\"number\":\"4\",\"suffix\":\"\",\"label\":\"Bidang Resmi Yayasan\"},{\"icon\":\"graduation-cap\",\"number\":\"4\",\"suffix\":\"\",\"label\":\"Jenjang Al-Madinah (TK\\u2013SMA)\"},{\"icon\":\"users\",\"number\":\"28\",\"suffix\":\"\",\"label\":\"Pembina, Pengawas & Pengurus\"}]','2026-12-28 20:25:09','2026-12-28 20:25:09'),(37,'spmb_steps','[{\"title\":\"Pilih Jenjang Al-Madinah\",\"desc\":\"Pilih unit TK, SD, SMP, atau SMA Al-Madinah Islamic Center KKMB\"},{\"title\":\"Isi Formulir Daring\",\"desc\":\"Lengkapi biodata calon siswa dan data orang tua\\/wali\"},{\"title\":\"Unggah Berkas Persyaratan\",\"desc\":\"KK, Akta Kelahiran, Ijazah\\/SKL\\/Rapor, dan pas foto\"},{\"title\":\"Verifikasi & Observasi\",\"desc\":\"Konfirmasi jadwal observasi & silaturahim via WhatsApp panitia\"},{\"title\":\"Pengumuman & Daftar Ulang\",\"desc\":\"Penerbitan surat penerimaan resmi Al-Madinah Islamic Center KKMB\"}]','2026-12-28 20:25:09','2026-12-28 20:25:09'),(38,'school_apps','[{\"title\":\"PPDB Perguruan Al-Madinah\",\"code\":\"PPDB\",\"desc\":\"Portal pendaftaran murid baru daring jenjang TK, SD, SMP, dan SMA Al-Madinah Islamic Center KKMB.\",\"url\":\"/spmb\",\"icon\":\"graduation-cap\"},{\"title\":\"Program Sosial & Yatim\",\"code\":\"Sosial\",\"desc\":\"Informasi Asrama Rumah Yatim & Dhuafa, program beasiswa, serta pengelolaan ZISWAF YKKMB BSD.\",\"url\":\"/program/asrama-rumah-yatim-dan-dhuafa\",\"icon\":\"heart-handshake\"},{\"title\":\"Laporan & Publikasi\",\"code\":\"Publikasi\",\"desc\":\"Akses brosur PPDB, kalender kegiatan dakwah, dan dokumen transparansi program yayasan.\",\"url\":\"/downloads\",\"icon\":\"file-text\"}]','2026-12-28 20:25:09','2026-12-28 20:25:09');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spmb_applications`
--

DROP TABLE IF EXISTS `spmb_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `spmb_applications` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `registration_no` varchar(32) COLLATE utf8mb4_general_ci NOT NULL,
  `full_name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `nisn` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nik` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `gender` varchar(5) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'L',
  `birth_place` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `religion` varchar(40) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `origin_school` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `graduation_year` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `student_phone` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_general_ci,
  `program_choice_1` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `program_choice_2` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `parent_name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `parent_relationship` varchar(40) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Orang Tua',
  `parent_phone` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `parent_email` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `parent_occupation` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `doc_kk` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `doc_akta` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `doc_ijazah` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `doc_foto` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `docs_complete` tinyint(1) NOT NULL DEFAULT '0',
  `status` varchar(30) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `admin_notes` text COLLATE utf8mb4_general_ci,
  `wa_notified_at` datetime DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `registration_no` (`registration_no`),
  KEY `status` (`status`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spmb_applications`
--

LOCK TABLES `spmb_applications` WRITE;
/*!40000 ALTER TABLE `spmb_applications` DISABLE KEYS */;
INSERT INTO `spmb_applications` VALUES (1,'SPMB-2026-0001','Ahmad Fauzan Ramadhan','0098123456','3674011505090001','L','Tangerang Selatan','2011-05-15','Islam','SMP Negeri 1 Serpong','2026','081298765432','Jl. Raya Serpong KM 8, Serpong, Tangerang Selatan','TEKNIK KOMPUTER DAN JARINGAN','Rekayasa Perangkat Lunak','Budi Santoso','Ayah','081234567890','budi.santoso@contoh.id','Karyawan Swasta',NULL,NULL,NULL,NULL,1,'verified','Data calon siswa dan berkas persyaratan fisik telah diverifikasi panitia. Menunggu jadwal daftar ulang.',NULL,1,'2026-12-28 12:58:14','2026-12-28 12:58:14'),(2,'SPMB-2026-0002','Siti Aisyah Putri','0098765432','3674015208110004','P','Tangerang','2011-08-12','Islam','SMP Negeri 3 Tangerang Selatan','2026','085611223344','Perumahan Puri Serpong Blok B3 No. 12, Serpong','Rekayasa Perangkat Lunak','TEKNIK KOMPUTER DAN JARINGAN','Hendra Wijaya','Ayah','081398761234','hendra.wijaya@contoh.id','Wiraswasta',NULL,NULL,NULL,NULL,0,'pending',NULL,NULL,0,'2026-12-28 12:58:14','2026-12-28 12:58:14');
/*!40000 ALTER TABLE `spmb_applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `teachers`
--

DROP TABLE IF EXISTS `teachers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `teachers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `experience` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `education` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `social_facebook` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `social_instagram` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `social_linkedin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sort_order` tinyint unsigned DEFAULT '0',
  `show` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `teachers`
--

LOCK TABLES `teachers` WRITE;
/*!40000 ALTER TABLE `teachers` DISABLE KEYS */;
INSERT INTO `teachers` VALUES (1,'Ir. H. Eko Ariwandono','/themes/ykkmb/img/pengurus/ketua-pembina-eko-ariwandono.jpg','Ketua Dewan Pembina Yayasan KKMB','Dewan Pembina Yayasan KKMB','Ketua Dewan Pembina','','','',1,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(2,'Drs. H. Taufiq Kamil','','Anggota Dewan Pembina','Dewan Pembina Yayasan KKMB','Anggota','','','',2,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(3,'Drs. H. Sardjono','','Anggota Dewan Pembina','Dewan Pembina Yayasan KKMB','Anggota','','','',3,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(4,'H. Saifullah A.R., MBA','','Anggota Dewan Pembina','Dewan Pembina Yayasan KKMB','Anggota','','','',4,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(5,'Dr. H.M. Taufik Chaldun, Sp.OG','','Anggota Dewan Pembina','Dewan Pembina Yayasan KKMB','Anggota','','','',5,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(6,'DR. H. Bachtiar Chamsyah, SE','','Anggota Dewan Pembina','Dewan Pembina Yayasan KKMB','Anggota','','','',6,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(7,'Drs. H. Israwandi Buono Wikarto','','Anggota Dewan Pembina','Dewan Pembina Yayasan KKMB','Anggota','','','',7,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(8,'Dra. Hj. Saraswati Chazanah, MM','','Anggota Dewan Pembina','Dewan Pembina Yayasan KKMB','Anggota','','','',8,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(9,'H. Djodjo Subagdja, SE','/themes/ykkmb/img/pengurus/ketua-pengawas-djodjo-subagdja.jpg','Ketua Dewan Pengawas','Dewan Pengawas','Ketua Dewan Pengawas','','','',9,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(10,'Drs. H. Sugeng Palono, MM','','Anggota Dewan Pengawas','Dewan Pengawas','Anggota','','','',10,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(11,'Ir. H. Wahidin Sitompul, MM','','Anggota Dewan Pengawas','Dewan Pengawas','Anggota','','','',11,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(12,'H. Na\'im Machzyumi','','Anggota Dewan Pengawas','Dewan Pengawas','Anggota','','','',12,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(13,'H. Dedi Arifin','','Anggota Dewan Pengawas','Dewan Pengawas','Anggota','','','',13,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(14,'Ir. H. Djuhaedi Mustar, MM','','Anggota Dewan Pengawas','Dewan Pengawas','Anggota','','','',14,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(15,'Ir. H. Tarsilo Prihandoko','','Anggota Dewan Pengawas','Dewan Pengawas','Anggota','','','',15,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(16,'H. Herman A.E','/themes/ykkmb/img/pengurus/ketua-umum-herman-ae.jpg','Ketua Umum Dewan Pengurus','Dewan Pengurus','Ketua Umum Dewan Pengurus','','','',16,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(17,'H. Amarmono','','Sekretaris Umum','Dewan Pengurus','Sekretariat Umum','','','',17,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(18,'H. Suhaimi Ismodi, SH','','Wakil Sekretaris Umum','Dewan Pengurus','Sekretariat Umum','','','',18,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(19,'H. Darmawan Sutanto, SE, MM','','Bendahara Umum','Dewan Pengurus','Keuangan Yayasan','','','',19,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(20,'DR. H. Agus Wahyudi','','Ketua I Bidang Keagamaan','Dewan Pengurus','I. Bidang Keagamaan','','','',20,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(21,'Ir. Hj. Tati Nuryanti Aristianto','','Ketua II Bidang Pendidikan','Dewan Pengurus','II. Bidang Pendidikan','','','',21,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(22,'Hj. Ruby Tirzana, SE, MM','','Ketua III Bid. Sosial Kemanusiaan & Rumah Yatim','Dewan Pengurus','III. Bidang Sosial Kemanusiaan & Rumah Yatim','','','',22,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(23,'H. Heri Subagyo, SH, MH','','Ketua IV Bidang Usaha & Pemakaman','Dewan Pengurus','IV. Bidang Usaha & Pemakaman','','','',23,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(24,'Iwan S. Hadikusumo','','Sekretaris I','Dewan Pengurus','Kesekretariatan','','','',24,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(25,'Ir. Hj. Erni Yunianti','','Sekretaris II','Dewan Pengurus','Kesekretariatan','','','',25,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(26,'Ir. Hj. Dwiyanti Artriata','','Sekretaris III','Dewan Pengurus','Kesekretariatan','','','',26,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(27,'Drh. H. Zainal Zakir','','Sekretaris IV','Dewan Pengurus','Kesekretariatan','','','',27,1,'2026-12-28 13:25:10','2026-12-28 13:25:10'),(28,'Rizky Prihadi Tjahyanto, S.Sos, M.E','','Bendahara I','Dewan Pengurus','Keuangan Yayasan','','','',28,1,'2026-12-28 13:25:10','2026-12-28 13:25:10');
/*!40000 ALTER TABLE `teachers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `quote` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `sort_order` tinyint unsigned DEFAULT '0',
  `show` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,'Wali Murid SMP Al-Madinah IC',NULL,'Orang Tua Siswa · BSD City Sektor III','Lingkungan Perguruan Islam Al-Madinah YKKMB sangat sejuk dan mendidik. Anak kami berkembang tidak hanya di bidang akademik, tetapi juga tertib ibadah dan sopan santunnya di rumah.',1,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(2,'Perwakilan Jamaah & Donatur YKKMB',NULL,'Warga Muslim BSD · Tangerang Selatan','Sejak awal hadir di BSD, YKKMB konsisten menjaga kerukunan warga dan menyalurkan kepedulian kepada anak yatim serta dhuafa secara terbuka dan amanah.',2,1,'2026-12-28 20:25:10','2026-12-28 20:25:10'),(3,'Alumni SMA Al-Madinah IC KKMB',NULL,'Mahasiswa Perguruan Tinggi Negeri','Bimbingan para guru dan pembiasaan akhlak di Al-Madinah menjadi bekal berharga saat saya melangkah ke bangku kuliah dan aktif di organisasi kemasyarakatan.',3,1,'2026-12-28 20:25:10','2026-12-28 20:25:10');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `full_name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` enum('superadmin','admin','editor') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'editor',
  `is_active` tinyint(1) DEFAULT '1',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'administrator','admin@smkpgri5serpong.sch.id','$2y$12$96nRvI31WWFNVYk4e5X7A.rCJ8aBUwFLn.XgPt.IyG9k/6qqPcOlC','Administrator',NULL,'superadmin',1,NULL,'2026-12-28 20:25:09','2026-12-28 20:25:09');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'ykkmb_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-28 20:33:45
