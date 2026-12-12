-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: localhost    Database: db_company_profile
-- ------------------------------------------------------
-- Server version	8.0.46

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
-- Table structure for table `articles`
--

DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `author` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Terbit',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articles`
--

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` VALUES (1,'Arsitektur Microservices vs Monolith Modular untuk Aplikasi Enterprise','arsitektur-microservices-vs-monolith-modular','Tim Engineering NexaTech','Memilih arsitektur perangkat lunak yang tepat merupakan keputusan strategis bagi perusahaan yang sedang bertumbuh. Monolith modular sering kali menjadi titik awal terbaik karena kesederhanaan deployment dan biaya operasional yang terukur.\n\nSeiring meningkatnya skala tim dan kompleksitas domain bisnis, memecah layanan kritikal ke dalam microservices memungkinkan skalabilitas independen serta isolasi kegagalan yang lebih baik.','/images/services/cloud-devops.svg','Terbit','2026-12-12 01:22:10','2026-12-12 01:22:10'),(2,'Standar Keamanan OWASP Top 10 dalam Pengembangan Aplikasi Web Modern','standar-keamanan-owasp-top-10-web-modern','Divisi Cybersecurity NexaTech','Keamanan aplikasi bukan lagi fitur tambahan, melainkan fondasi utama sejak tahap perancangan. Penerapan validasi input ketat, hashing password modern, proteksi CSRF, dan manajemen sesi yang aman mampu meminimalkan risiko kebocoran data.\n\nNexaTech Solutions menerapkan audit keamanan berkala serta pengujian penetrasi sebelum aplikasi dirilis ke lingkungan produksi.','/images/services/cybersecurity.svg','Terbit','2026-12-12 01:22:10','2026-12-12 01:22:10'),(3,'Mengoptimalkan Pipeline CI/CD untuk Rilis Tanpa Downtime','mengoptimalkan-pipeline-cicd-tanpa-downtime','DevOps Lead NexaTech','Otomatisasi pengujian dan deployment mempercepat siklus rilis fitur tanpa mengorbankan stabilitas sistem. Dengan containerization berbasis Docker serta strategi blue-green deployment, tim dapat merilis pembaruan secara aman kapan saja.','/images/services/api-integration.svg','Terbit','2026-12-12 01:22:10','2026-12-12 01:22:10');
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_profiles`
--

DROP TABLE IF EXISTS `company_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tagline` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `about` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `vision` text COLLATE utf8mb4_unicode_ci,
  `mission` text COLLATE utf8mb4_unicode_ci,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_profiles`
--

LOCK TABLES `company_profiles` WRITE;
/*!40000 ALTER TABLE `company_profiles` DISABLE KEYS */;
INSERT INTO `company_profiles` VALUES (1,'NexaTech Solutions','Solusi Rekayasa Perangkat Lunak & Transformasi Digital','NexaTech Solutions adalah perusahaan konsultan teknologi informasi dan software house yang berfokus pada rekayasa perangkat lunak, sistem enterprise, arsitektur cloud, dan transformasi digital. Kami berdedikasi menghadirkan solusi teknologi handal, efisien, dan berskala tinggi untuk mendukung pertumbuhan bisnis mitra kami.','Menjadi sentra inovasi rekayasa perangkat lunak dan arsitektur digital paling terpercaya yang mendorong keunggulan kompetitif mitra bisnis melalui teknologi modern dan berdaya saing tinggi.','Mengembangkan software berstandar kualitas dan keamanan tinggi.\nMemberikan konsultasi arsitektur sistem yang transparan dan solutif.\nMendukung pemeliharaan sistem jangka panjang dengan dedikasi penuh.','Menara Cyber Lt. 18, Jl. H.R. Rasuna Said, Jakarta Selatan','+62 21 5550 8899','contact@nexatech.id','/images/services/enterprise-erp.svg','2026-12-12 01:22:10','2026-12-12 01:22:10');
/*!40000 ALTER TABLE `company_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `galleries`
--

DROP TABLE IF EXISTS `galleries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `galleries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `galleries`
--

LOCK TABLES `galleries` WRITE;
/*!40000 ALTER TABLE `galleries` DISABLE KEYS */;
INSERT INTO `galleries` VALUES (1,'Workshop Arsitektur Cloud & Kubernetes','Sesi pelatihan internal tim DevOps NexaTech dalam membangun infrastruktur high-availability.','/images/services/cloud-devops.svg','2026-12-12 01:22:10','2026-12-12 01:22:10'),(2,'Design Sprint & UI/UX Prototyping','Kolaborasi tim Product Design bersama klien enterprise untuk menyusun Design System.','/images/services/ui-ux-design.svg','2026-12-12 01:22:10','2026-12-12 01:22:10'),(3,'Peluncuran Platform E-Commerce Skala Nasional','Dokumentasi go-live sistem e-commerce berkinerja tinggi dengan integrasi payment gateway.','/images/services/ecommerce.svg','2026-12-12 01:22:10','2026-12-12 01:22:10'),(4,'Implementasi AI & Data Analytics Dashboard','Integrasi pipeline Business Intelligence dan asisten AI untuk analitik keputusan manajemen.','/images/services/ai-solutions.svg','2026-12-12 01:22:10','2026-12-12 01:22:10');
/*!40000 ALTER TABLE `galleries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_10_16_113949_create_services_table',1),(5,'2026_12_12_100000_create_articles_table',2),(6,'2026_12_12_100100_create_galleries_table',2),(7,'2026_12_12_100200_create_company_profiles_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `technologies` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tersedia',
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `features` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,'Web Application Development','web-application-development','Software Engineering','Pengembangan aplikasi web modern, responsif, dan scalable menggunakan teknologi mutakhir seperti Laravel, Vue, React, dan Tailwind CSS. Dirancang untuk performa tinggi, keamanan berstandar enterprise, dan kemudahan pemeliharaan jangka panjang.','Laravel, Vue.js, MySQL, Tailwind CSS','Tersedia','/images/services/web-development.svg','[\"Arsitektur Modular & Scalable\", \"Desain Responsif Mobile-First\", \"Integrasi Database & RESTful API\", \"Optimasi Kecepatan & SEO-Ready\", \"Garansi Maintenance & Support\"]',1,'2026-10-16 12:25:49','2026-10-16 12:25:49'),(2,'Mobile Application Development','mobile-application-development','Mobile Development','Solusi pembuatan aplikasi mobile native dan cross-platform (Flutter & React Native) untuk platform Android dan iOS dengan pengalaman antarmuka yang intuitif, performa mulus, dan integrasi backend yang solid.','Flutter, React Native, Firebase, REST API','Tersedia','/images/services/mobile-apps.svg','[\"Dukungan Multi-Platform (Android & iOS)\", \"Integrasi Push Notification\", \"Sinkronisasi Data Offline-First\", \"Publikasi Google Play & App Store\", \"Sistem Pembayaran In-App\"]',1,'2026-10-16 12:25:49','2026-10-16 12:25:49'),(3,'UI/UX Design & Design System','ui-ux-design-system','Product Design','Riset mendalam mengenai perilaku pengguna, perancangan wireframe, prototyping interaktif di Figma, hingga penyusunan Comprehensive Design System yang konsisten dan siap diimplementasikan tim engineering.','Figma, Adobe XD, Design Tokens, Prototyping','Tersedia','/images/services/ui-ux-design.svg','[\"User Research & Journey Mapping\", \"Wireframing & Interactive Prototyping\", \"Design System & Component Library\", \"Usability Testing & Iteration\", \"Developer Handoff Guide\"]',1,'2026-10-16 12:25:49','2026-10-16 12:25:49'),(4,'Cloud Infrastructure & DevOps CI/CD','cloud-infrastructure-devops','Cloud & DevOps','Otomatisasi deployment, konfigurasi cloud berbasis AWS/GCP/DigitalOcean, containerization dengan Docker & Kubernetes, serta pipeline CI/CD modern untuk mempercepat rilis produk dengan downtime nol.','Docker, Kubernetes, AWS, GitHub Actions','Tersedia','/images/services/cloud-devops.svg','[\"Setup Arsitektur Cloud AWS / GCP\", \"Automated CI/CD Pipeline (GitHub Actions)\", \"Docker & Kubernetes Orchestration\", \"Server Monitoring 24/7 & Alerting\", \"Auto-Scaling & Disaster Recovery\"]',1,'2026-10-16 12:25:49','2026-10-16 12:25:49'),(5,'Cybersecurity Assessment & Pentest','cybersecurity-audit-pentest','Cybersecurity','Audit keamanan sistem secara menyeluruh meliputi vulnerability assessment, simulasi serangan (penetration testing), review konfigurasi server, dan pelaporan rekomendasi perbaikan sesuai standar ISO 27001 dan OWASP Top 10.','Kali Linux, OWASP ZAP, Burp Suite, Wireshark','Tersedia','/images/services/cybersecurity.svg','[\"Black-Box & Gray-Box Pentesting\", \"Audit Kerentanan OWASP Top 10\", \"Network & Server Hardening\", \"Laporan Analisis Eksekutif & Teknis\", \"Verifikasi Pasca Remediasi\"]',1,'2026-10-16 12:25:49','2026-10-16 12:25:49'),(6,'Enterprise ERP & Custom CRM Solutions','enterprise-erp-crm','Enterprise Solutions','Sistem informasi terpadu enterprise yang disesuaikan dengan alur operasional bisnis perusahaan Anda: manajemen inventaris, keuangan, SDM, supply chain, dan relasi pelanggan dalam satu dashboard terpusat.','Laravel, PostgreSQL, Redis, Vue.js','Tersedia','/images/services/enterprise-erp.svg','[\"Kustomisasi Modul Sesuai Workflow Bisnis\", \"Manajemen Inventori & Keuangan Terpadu\", \"Multi-Level Hak Akses & Audit Trail\", \"Dashboard Analytics Real-Time\", \"Dukungan Migrasi Data Lama\"]',1,'2026-10-16 12:25:49','2026-10-16 12:25:49'),(7,'High-Performance E-Commerce Platform','ecommerce-solutions','Software Engineering','Platform toko online bertenaga tinggi yang siap menangani lonjakan traffic flash sale, terintegrasi payment gateway lokal (Midtrans, Xendit), kurir logistik otomatis (JNE, SiCepat, Gosend), dan katalog multi-varian.','Laravel, Midtrans, Alpine.js, Tailwind CSS','Tersedia','/images/services/ecommerce.svg','[\"Payment Gateway (QRIS, VA, CC, E-Wallet)\", \"Integrasi Ekspedisi & Cek Ongkir Otomatis\", \"Manajemen Promosi, Diskon & Voucher\", \"Dashboard Penjualan & Laporan Finansial\", \"Proteksi Keamanan Transaksi\"]',1,'2026-10-16 12:25:49','2026-10-16 12:25:49'),(8,'API Gateway & System Integration','api-system-integration','System Integration','Pembangunan middleware dan API gateway terstandarisasi untuk menghubungkan berbagai sistem internal (legacy) dengan aplikasi pihak ketiga secara aman, stabil, dan berkecepatan tinggi.','REST, GraphQL, Redis, Nginx, Docker','Tersedia','/images/services/api-integration.svg','[\"Desain Arsitektur REST & GraphQL\", \"Rate Limiting & Authentication Token\", \"Logging, Tracking & APM Monitoring\", \"Dokumentasi Interaktif (Swagger / OpenAPI)\", \"SLA Uptime 99.9%\"]',1,'2026-10-16 12:25:49','2026-10-16 12:25:49'),(9,'AI & Machine Learning Integration','ai-machine-learning-solutions','Artificial Intelligence','Penerapan kecerdasan buatan untuk mengotomatisasi proses bisnis, customer support bot cerdas (LLM), analisis sentimen, peramalan tren penjualan (forecasting), dan klasifikasi dokumen otomatis.','Python, OpenAI API, PyTorch, LangChain','Tersedia','/images/services/ai-solutions.svg','[\"Custom AI Agent & Chatbot Assistant\", \"Integrasi LLM (OpenAI, Gemini, Claude)\", \"Prediksi Data & Machine Learning Pipeline\", \"Otomatisasi Ekstraksi Dokumen (OCR)\", \"Fine-Tuning Model Sesuai Data Perusahaan\"]',1,'2026-10-16 12:25:49','2026-10-16 12:25:49'),(10,'Big Data Analytics & Business Intelligence','big-data-bi-analytics','Data Science','Transformasi data mentah perusahaan menjadi wawasan strategis yang dapat ditindaklanjuti. Membangun data warehouse, pipeline ETL, dan dashboard visualisasi interaktif untuk mendukung keputusan manajemen berbasis data.','PostgreSQL, Apache Superset, Python, Pandas','Tersedia','/images/services/data-analytics.svg','[\"Data Pipeline & Automated ETL\", \"Pembuatan Data Warehouse Terstruktur\", \"Dashboard Visualisasi Real-Time\", \"Analisis KPI & Forecasting Tren\", \"Export Laporan Otomatis (PDF & Excel)\"]',1,'2026-10-16 12:25:49','2026-10-16 12:25:49');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('0EgzNea60UGENeNXvSnZqFltJf8xeONwIba0IFWg',NULL,'172.21.0.1','curl/8.18.0','eyJfdG9rZW4iOiJxY2NtYVBiNmlSTmM5RGVVRlZvUklxd2NCZVJVaDc1aENYSnZXRWI1IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1797038577),('1wUDsHCwhGkozFZmoZgpxFuYRCfdHApeCW0mTdM9',NULL,'172.21.0.1','curl/8.18.0','eyJfdG9rZW4iOiJMeEMzVHNaWk5IQ3hGZG9vSFhlNWNFbm1xRUtXUkRFUzlFOUl3ZUhCIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxXC9hcnRpa2VsIiwicm91dGUiOiJhcnRpY2xlcy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1797038577),('7jnqsg5YQ9feTNKysvnfT0bDOEhnf5lQzX7601g5',NULL,'172.21.0.1','curl/8.18.0','eyJfdG9rZW4iOiJsQWhSN3phdlFtblFKVXlrSmx1Q0tJam94dWxGVHNoOG5TNHZnV2RBIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxXC9sYXlhbmFuIiwicm91dGUiOiJzZXJ2aWNlcy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1797038577),('bUZfPgHEEP2fQ3lazD6jlhrGUxqGiO0MpIV8TOpo',NULL,'172.19.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','eyJfdG9rZW4iOiI1Y2lsNW9ERTdTa0dEZG9UaHYxT21GZVBQdXk5N1ZWdjVwd1RkNU1uIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1792203929),('ccaKDeD03O2X95dsajDl9XrBkKul79gjGc0C8Uq2',NULL,'172.19.0.1','curl/8.5.0','eyJfdG9rZW4iOiIxTGZzbUJrb09FUUswMTlpS0JpNnRmT3lOZTFyRGd6WnlUcmhmMEVvIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9sYXlhbmFuXC93ZWItYXBwbGljYXRpb24tZGV2ZWxvcG1lbnQiLCJyb3V0ZSI6InNlcnZpY2VzLnNob3cifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1792153574),('dYaStWRrUiEvcOM2eYj6igMdldtj7uHZoAPI8XRU',NULL,'172.21.0.1','curl/8.18.0','eyJfdG9rZW4iOiJjZUhPY2RPS1FFa2hsWFRweDFJa3hQdVd6V3dtNVcxTDU4VlRoVE5tIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxXC90ZW50YW5nLWthbWkiLCJyb3V0ZSI6ImFib3V0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1797038577),('g9dmpWIZdalqhz3CFzlpfz7S3n2Pc9tYT5cnpKQL',NULL,'172.19.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJsVGo2aUFpNmF2aDRVWDlGTUNZbEJndlE3Q1JTN0VxdXBlZUxoYnV6IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1792205805),('gwrfAYYwp6SqoI4XBGyiDUdqqA8hDOnwf2fnXAZ4',NULL,'172.19.0.1','curl/8.5.0','eyJfdG9rZW4iOiJzVzVoRmQ1QmUxc2t4TmZzVVNNTjdySW1jVjZTdGthNjdrQnhxakttIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9sYXlhbmFuXC9zbHVnLXRpZGFrLWFkYSIsInJvdXRlIjoic2VydmljZXMuc2hvdyJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1792198760),('KvQiWHH2pqy21xZpj1rZ78nErcUiQxGenCkb2Crn',NULL,'172.19.0.1','curl/8.5.0','eyJfdG9rZW4iOiJ4RDFFWDZxaHJtbXlYaEExaU9kUEQ4RkhBelhJdmVFZnVSS3ZsVEVZIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9sYXlhbmFuXC93ZWItYXBwbGljYXRpb24tZGV2ZWxvcG1lbnQiLCJyb3V0ZSI6InNlcnZpY2VzLnNob3cifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1792198754),('MXU9917OkhMH34k8kIXbeBccvjIkVrInQtL0P7H6',NULL,'172.19.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJkbmpKcnJ1SkdzbXlMQ2ZIR0ZnWEdXUjBaUDBlU25SNHdYMHZPbUpKIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxXC9sYXlhbmFuP3BhZ2U9MiIsInJvdXRlIjoic2VydmljZXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1792207758),('n1Qo7m4axqNKflvPoNVxJ7g5MwMdgTZuamc2fQhE',NULL,'172.21.0.1','curl/8.18.0','eyJfdG9rZW4iOiJ0MlhpbXppWkV0OGI1NVUyVFFpekxlRm5rbVh6NmNSTlBMTkE4dGJiIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxXC9hZG1pblwvbG9naW4iLCJyb3V0ZSI6ImFkbWluLmxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1797038577),('nJGhE5kes87ZkAifH8vUqRiuzq7eeJ6xneVa6vRk',NULL,'172.21.0.1','curl/8.18.0','eyJfdG9rZW4iOiJaNVNFVVMwcEF5bE9EQXhqbUpiZ3ZEcnZXZjA3V1J4Z3prQVN1TUVPIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1797037594),('oIRIm7akFvWb1AOdjmNQvQVZ613zTghGOrTza4JG',NULL,'172.21.0.1','Mozilla/5.0 (X11; Linux x86_64; rv:162.0) Gecko/20100101 Firefox/162.0','eyJfdG9rZW4iOiJ5V1NsbFpadFJsYVlkakptT2JTOHFldlVpOFV0SFUxWEtwQ2h5YWRwIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1797037454),('OVzLqURJlLqB9onsJ5rB5KdzYszLdVpV4mDemFHf',NULL,'172.19.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJMb0V6czZQSEFsaXExN2l1NHlzYVhMelVFVURqOVV2R1duQ09EaWJQIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1792228449),('ozzkulMKA07o7CFHSKiO8H02X5SJ0dyPZH07zukZ',NULL,'172.21.0.1','curl/8.18.0','eyJfdG9rZW4iOiJZdGU2ZVRtRUJHVThnUHBTUmdhU2FnQ3ppY0tGS2tEWFN5WU9FR3dUIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDFcL2FkbWluIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC9sb2NhbGhvc3Q6ODAwMVwvYWRtaW4iLCJyb3V0ZSI6ImFkbWluLmRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1797038577),('RScEkOYUzfjD14C20snkF3KrDOJJ1StMTQuIbeZi',NULL,'172.19.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJtMDFCM2h4eDdIdmZ2WU56WERXZ29QN0l0aG8xV2N1YTl3cGVuTXZ5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1792153636),('RSyogTdkY7lDO5ck0qEnkLVWcdRs6rbJoyavHCac',NULL,'172.21.0.1','curl/8.18.0','eyJfdG9rZW4iOiJHVWIxV1ZCSmp1bWE3SGYyNkFXOWQ1Z28zblJZbUtzdURwYXJXWUVFIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxXC9rb250YWsiLCJyb3V0ZSI6ImNvbnRhY3QifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1797038577),('TPqEMNwjFWlCwYxH5nVJ2zOZwZ1YVic23OHvS3K7',NULL,'172.19.0.1','curl/8.5.0','eyJfdG9rZW4iOiJDVUFWbWxWbmtpd283SmR6eUFrcVFDTGMwWEoweTdldHB6ZTZJT1BRIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9sYXlhbmFuP3BhZ2U9MiIsInJvdXRlIjoic2VydmljZXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1792197853),('VjRiTlQX5RREewE7HArSzuO9jepyPEUnsn1F54dK',NULL,'172.19.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJUbXpobEtOaXpFVXpnRWJhMk14bGdKbFEzMHJvTHZMNGxHSGhHYjlJIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1792204600),('xswTipPCgRndBedLNI7ENz0M2ciJEacn1ZHGv8yv',NULL,'172.21.0.1','curl/8.18.0','eyJfdG9rZW4iOiJLdjNuSndycmQwa3JwWkZrSmZJQzVKNGtzZ3RUcnN5dW5pbWRKTlFkIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxXC9nYWxlcmkiLCJyb3V0ZSI6ImdhbGxlcnkifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1797038577),('yGRfIWOfZ7CsSLiktMV9JwqMJGAm4iheU7rkRyPu',NULL,'172.19.0.1','curl/8.5.0','eyJfdG9rZW4iOiJCSEx1czVza1FHeWdBMVQwbTlZVGl2eFV0MHZHQ3Fxekg5ZWp3U2J6IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9sYXlhbmFuIiwicm91dGUiOiJzZXJ2aWNlcy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1792153573),('zoItqGpm10CJEtdtihbfB8jru443CKMBHr9AIDTC',NULL,'172.19.0.1','curl/8.5.0','eyJfdG9rZW4iOiJ4U0FwT0s1Zk5XYk41aTdCR3dFVFM0d0d3MEdsRXZrbW51WDFWeGdVIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9sYXlhbmFuIiwicm91dGUiOiJzZXJ2aWNlcy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1792197850);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator','admin@nexatech.id',NULL,'$2y$12$HY6d.wePxOcIft1drkAL/.NZJjSwYTp4u5XY6v39cG3hjskM3pkw6',NULL,'2026-12-12 01:22:10','2026-12-12 01:22:10');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'db_company_profile'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-12  1:24:27
