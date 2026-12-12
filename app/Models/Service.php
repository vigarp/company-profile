<?php

namespace App\Models;

use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;

    /**
     * Daftar kategori layanan standar yang tersedia pada dropdown admin.
     *
     * @var list<string>
     */
    public const CATEGORIES = [
        'Software Engineering',
        'Mobile Development',
        'Product Design',
        'Cloud & DevOps',
        'Cybersecurity',
        'Enterprise Solutions',
        'System Integration',
        'Artificial Intelligence',
        'Data Science',
    ];

    /**
     * Daftar status layanan standar.
     *
     * @var list<string>
     */
    public const STATUSES = [
        'Tersedia',
        'Tidak Tersedia',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'technologies',
        'status',
        'image',
        'features',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'features' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
