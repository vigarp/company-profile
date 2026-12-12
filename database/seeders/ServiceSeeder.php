<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'title' => 'Web Application Development',
                'slug' => 'web-application-development',
                'category' => 'Software Engineering',
                'description' => 'Pengembangan aplikasi web modern, responsif, dan scalable menggunakan teknologi mutakhir seperti Laravel, Vue, React, dan Tailwind CSS. Dirancang untuk performa tinggi, keamanan berstandar enterprise, dan kemudahan pemeliharaan jangka panjang.',
                'technologies' => 'Laravel, Vue.js, MySQL, Tailwind CSS',
                'status' => 'Tersedia',
                'image' => '/images/services/web-development.svg',
                'features' => [
                    'Arsitektur Modular & Scalable',
                    'Desain Responsif Mobile-First',
                    'Integrasi Database & RESTful API',
                    'Optimasi Kecepatan & SEO-Ready',
                    'Garansi Maintenance & Support',
                ],
                'is_active' => true,
            ],
            [
                'title' => 'Mobile Application Development',
                'slug' => 'mobile-application-development',
                'category' => 'Mobile Development',
                'description' => 'Solusi pembuatan aplikasi mobile native dan cross-platform (Flutter & React Native) untuk platform Android dan iOS dengan pengalaman antarmuka yang intuitif, performa mulus, dan integrasi backend yang solid.',
                'technologies' => 'Flutter, React Native, Firebase, REST API',
                'status' => 'Tersedia',
                'image' => '/images/services/mobile-apps.svg',
                'features' => [
                    'Dukungan Multi-Platform (Android & iOS)',
                    'Integrasi Push Notification',
                    'Sinkronisasi Data Offline-First',
                    'Publikasi Google Play & App Store',
                    'Sistem Pembayaran In-App',
                ],
                'is_active' => true,
            ],
            [
                'title' => 'UI/UX Design & Design System',
                'slug' => 'ui-ux-design-system',
                'category' => 'Product Design',
                'description' => 'Riset mendalam mengenai perilaku pengguna, perancangan wireframe, prototyping interaktif di Figma, hingga penyusunan Comprehensive Design System yang konsisten dan siap diimplementasikan tim engineering.',
                'technologies' => 'Figma, Adobe XD, Design Tokens, Prototyping',
                'status' => 'Tersedia',
                'image' => '/images/services/ui-ux-design.svg',
                'features' => [
                    'User Research & Journey Mapping',
                    'Wireframing & Interactive Prototyping',
                    'Design System & Component Library',
                    'Usability Testing & Iteration',
                    'Developer Handoff Guide',
                ],
                'is_active' => true,
            ],
            [
                'title' => 'Cloud Infrastructure & DevOps CI/CD',
                'slug' => 'cloud-infrastructure-devops',
                'category' => 'Cloud & DevOps',
                'description' => 'Otomatisasi deployment, konfigurasi cloud berbasis AWS/GCP/DigitalOcean, containerization dengan Docker & Kubernetes, serta pipeline CI/CD modern untuk mempercepat rilis produk dengan downtime nol.',
                'technologies' => 'Docker, Kubernetes, AWS, GitHub Actions',
                'status' => 'Tersedia',
                'image' => '/images/services/cloud-devops.svg',
                'features' => [
                    'Setup Arsitektur Cloud AWS / GCP',
                    'Automated CI/CD Pipeline (GitHub Actions)',
                    'Docker & Kubernetes Orchestration',
                    'Server Monitoring 24/7 & Alerting',
                    'Auto-Scaling & Disaster Recovery',
                ],
                'is_active' => true,
            ],
            [
                'title' => 'Cybersecurity Assessment & Pentest',
                'slug' => 'cybersecurity-audit-pentest',
                'category' => 'Cybersecurity',
                'description' => 'Audit keamanan sistem secara menyeluruh meliputi vulnerability assessment, simulasi serangan (penetration testing), review konfigurasi server, dan pelaporan rekomendasi perbaikan sesuai standar ISO 27001 dan OWASP Top 10.',
                'technologies' => 'Kali Linux, OWASP ZAP, Burp Suite, Wireshark',
                'status' => 'Tersedia',
                'image' => '/images/services/cybersecurity.svg',
                'features' => [
                    'Black-Box & Gray-Box Pentesting',
                    'Audit Kerentanan OWASP Top 10',
                    'Network & Server Hardening',
                    'Laporan Analisis Eksekutif & Teknis',
                    'Verifikasi Pasca Remediasi',
                ],
                'is_active' => true,
            ],
            [
                'title' => 'Enterprise ERP & Custom CRM Solutions',
                'slug' => 'enterprise-erp-crm',
                'category' => 'Enterprise Solutions',
                'description' => 'Sistem informasi terpadu enterprise yang disesuaikan dengan alur operasional bisnis perusahaan Anda: manajemen inventaris, keuangan, SDM, supply chain, dan relasi pelanggan dalam satu dashboard terpusat.',
                'technologies' => 'Laravel, PostgreSQL, Redis, Vue.js',
                'status' => 'Tersedia',
                'image' => '/images/services/enterprise-erp.svg',
                'features' => [
                    'Kustomisasi Modul Sesuai Workflow Bisnis',
                    'Manajemen Inventori & Keuangan Terpadu',
                    'Multi-Level Hak Akses & Audit Trail',
                    'Dashboard Analytics Real-Time',
                    'Dukungan Migrasi Data Lama',
                ],
                'is_active' => true,
            ],
            [
                'title' => 'High-Performance E-Commerce Platform',
                'slug' => 'ecommerce-solutions',
                'category' => 'Software Engineering',
                'description' => 'Platform toko online bertenaga tinggi yang siap menangani lonjakan traffic flash sale, terintegrasi payment gateway lokal (Midtrans, Xendit), kurir logistik otomatis (JNE, SiCepat, Gosend), dan katalog multi-varian.',
                'technologies' => 'Laravel, Midtrans, Alpine.js, Tailwind CSS',
                'status' => 'Tersedia',
                'image' => '/images/services/ecommerce.svg',
                'features' => [
                    'Payment Gateway (QRIS, VA, CC, E-Wallet)',
                    'Integrasi Ekspedisi & Cek Ongkir Otomatis',
                    'Manajemen Promosi, Diskon & Voucher',
                    'Dashboard Penjualan & Laporan Finansial',
                    'Proteksi Keamanan Transaksi',
                ],
                'is_active' => true,
            ],
            [
                'title' => 'API Gateway & System Integration',
                'slug' => 'api-system-integration',
                'category' => 'System Integration',
                'description' => 'Pembangunan middleware dan API gateway terstandarisasi untuk menghubungkan berbagai sistem internal (legacy) dengan aplikasi pihak ketiga secara aman, stabil, dan berkecepatan tinggi.',
                'technologies' => 'REST, GraphQL, Redis, Nginx, Docker',
                'status' => 'Tersedia',
                'image' => '/images/services/api-integration.svg',
                'features' => [
                    'Desain Arsitektur REST & GraphQL',
                    'Rate Limiting & Authentication Token',
                    'Logging, Tracking & APM Monitoring',
                    'Dokumentasi Interaktif (Swagger / OpenAPI)',
                    'SLA Uptime 99.9%',
                ],
                'is_active' => true,
            ],
            [
                'title' => 'AI & Machine Learning Integration',
                'slug' => 'ai-machine-learning-solutions',
                'category' => 'Artificial Intelligence',
                'description' => 'Penerapan kecerdasan buatan untuk mengotomatisasi proses bisnis, customer support bot cerdas (LLM), analisis sentimen, peramalan tren penjualan (forecasting), dan klasifikasi dokumen otomatis.',
                'technologies' => 'Python, OpenAI API, PyTorch, LangChain',
                'status' => 'Tersedia',
                'image' => '/images/services/ai-solutions.svg',
                'features' => [
                    'Custom AI Agent & Chatbot Assistant',
                    'Integrasi LLM (OpenAI, Gemini, Claude)',
                    'Prediksi Data & Machine Learning Pipeline',
                    'Otomatisasi Ekstraksi Dokumen (OCR)',
                    'Fine-Tuning Model Sesuai Data Perusahaan',
                ],
                'is_active' => true,
            ],
            [
                'title' => 'Big Data Analytics & Business Intelligence',
                'slug' => 'big-data-bi-analytics',
                'category' => 'Data Science',
                'description' => 'Transformasi data mentah perusahaan menjadi wawasan strategis yang dapat ditindaklanjuti. Membangun data warehouse, pipeline ETL, dan dashboard visualisasi interaktif untuk mendukung keputusan manajemen berbasis data.',
                'technologies' => 'PostgreSQL, Apache Superset, Python, Pandas',
                'status' => 'Tersedia',
                'image' => '/images/services/data-analytics.svg',
                'features' => [
                    'Data Pipeline & Automated ETL',
                    'Pembuatan Data Warehouse Terstruktur',
                    'Dashboard Visualisasi Real-Time',
                    'Analisis KPI & Forecasting Tren',
                    'Export Laporan Otomatis (PDF & Excel)',
                ],
                'is_active' => true,
            ],
        ];

        foreach ($services as $serviceData) {
            Service::updateOrCreate(
                ['slug' => $serviceData['slug']],
                $serviceData
            );
        }
    }
}
