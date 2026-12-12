<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Arsitektur Microservices vs Monolith Modular untuk Aplikasi Enterprise',
                'slug' => 'arsitektur-microservices-vs-monolith-modular',
                'author' => 'Tim Engineering NexaTech',
                'content' => "Memilih arsitektur perangkat lunak yang tepat merupakan keputusan strategis bagi perusahaan yang sedang bertumbuh. Monolith modular sering kali menjadi titik awal terbaik karena kesederhanaan deployment dan biaya operasional yang terukur.\n\nSeiring meningkatnya skala tim dan kompleksitas domain bisnis, memecah layanan kritikal ke dalam microservices memungkinkan skalabilitas independen serta isolasi kegagalan yang lebih baik.",
                'image' => '/images/services/cloud-devops.svg',
                'status' => 'Terbit',
            ],
            [
                'title' => 'Standar Keamanan OWASP Top 10 dalam Pengembangan Aplikasi Web Modern',
                'slug' => 'standar-keamanan-owasp-top-10-web-modern',
                'author' => 'Divisi Cybersecurity NexaTech',
                'content' => "Keamanan aplikasi bukan lagi fitur tambahan, melainkan fondasi utama sejak tahap perancangan. Penerapan validasi input ketat, hashing password modern, proteksi CSRF, dan manajemen sesi yang aman mampu meminimalkan risiko kebocoran data.\n\nNexaTech Solutions menerapkan audit keamanan berkala serta pengujian penetrasi sebelum aplikasi dirilis ke lingkungan produksi.",
                'image' => '/images/services/cybersecurity.svg',
                'status' => 'Terbit',
            ],
            [
                'title' => 'Mengoptimalkan Pipeline CI/CD untuk Rilis Tanpa Downtime',
                'slug' => 'mengoptimalkan-pipeline-cicd-tanpa-downtime',
                'author' => 'DevOps Lead NexaTech',
                'content' => 'Otomatisasi pengujian dan deployment mempercepat siklus rilis fitur tanpa mengorbankan stabilitas sistem. Dengan containerization berbasis Docker serta strategi blue-green deployment, tim dapat merilis pembaruan secara aman kapan saja.',
                'image' => '/images/services/api-integration.svg',
                'status' => 'Terbit',
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(['slug' => $article['slug']], $article);
        }
    }
}
