<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'NexaTech Solutions',
                'tagline' => 'Solusi Rekayasa Perangkat Lunak & Transformasi Digital',
                'about' => 'NexaTech Solutions adalah perusahaan konsultan teknologi informasi dan software house yang berfokus pada rekayasa perangkat lunak, sistem enterprise, arsitektur cloud, dan transformasi digital. Kami berdedikasi menghadirkan solusi teknologi handal, efisien, dan berskala tinggi untuk mendukung pertumbuhan bisnis mitra kami.',
                'vision' => 'Menjadi sentra inovasi rekayasa perangkat lunak dan arsitektur digital paling terpercaya yang mendorong keunggulan kompetitif mitra bisnis melalui teknologi modern dan berdaya saing tinggi.',
                'mission' => "Mengembangkan software berstandar kualitas dan keamanan tinggi.\nMemberikan konsultasi arsitektur sistem yang transparan dan solutif.\nMendukung pemeliharaan sistem jangka panjang dengan dedikasi penuh.",
                'address' => 'Menara Cyber Lt. 18, Jl. H.R. Rasuna Said, Jakarta Selatan',
                'phone' => '+62 21 5550 8899',
                'email' => 'contact@nexatech.id',
                'image' => '/images/services/enterprise-erp.svg',
            ]
        );
    }
}
