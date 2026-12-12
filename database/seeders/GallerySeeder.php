<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $galleries = [
            [
                'title' => 'Workshop Arsitektur Cloud & Kubernetes',
                'description' => 'Sesi pelatihan internal tim DevOps NexaTech dalam membangun infrastruktur high-availability.',
                'image' => '/images/services/cloud-devops.svg',
            ],
            [
                'title' => 'Design Sprint & UI/UX Prototyping',
                'description' => 'Kolaborasi tim Product Design bersama klien enterprise untuk menyusun Design System.',
                'image' => '/images/services/ui-ux-design.svg',
            ],
            [
                'title' => 'Peluncuran Platform E-Commerce Skala Nasional',
                'description' => 'Dokumentasi go-live sistem e-commerce berkinerja tinggi dengan integrasi payment gateway.',
                'image' => '/images/services/ecommerce.svg',
            ],
            [
                'title' => 'Implementasi AI & Data Analytics Dashboard',
                'description' => 'Integrasi pipeline Business Intelligence dan asisten AI untuk analitik keputusan manajemen.',
                'image' => '/images/services/ai-solutions.svg',
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::updateOrCreate(['title' => $gallery['title']], $gallery);
        }
    }
}
