<?php

namespace App\Models;

use Database\Factories\CompanyProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    /** @use HasFactory<CompanyProfileFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'tagline',
        'about',
        'vision',
        'mission',
        'address',
        'phone',
        'email',
        'image',
    ];

    /**
     * Profil perusahaan hanya satu baris; kembalikan baris pertama atau instance default.
     */
    public static function current(): self
    {
        return static::first() ?? new static([
            'name' => 'NexaTech Solutions',
            'tagline' => 'Solusi Rekayasa Perangkat Lunak & Transformasi Digital',
            'about' => 'NexaTech Solutions adalah perusahaan konsultan teknologi informasi dan software house yang berfokus pada rekayasa perangkat lunak, sistem enterprise, arsitektur cloud, dan transformasi digital.',
            'vision' => 'Menjadi sentra inovasi rekayasa perangkat lunak dan arsitektur digital paling terpercaya.',
            'mission' => "Mengembangkan software berstandar kualitas dan keamanan tinggi.\nMemberikan konsultasi arsitektur sistem yang transparan dan solutif.\nMendukung pemeliharaan sistem jangka panjang dengan dedikasi penuh.",
            'address' => 'Menara Cyber Lt. 18, Jl. H.R. Rasuna Said, Jakarta Selatan',
            'phone' => '+62 21 5550 8899',
            'email' => 'contact@nexatech.id',
        ]);
    }
}
