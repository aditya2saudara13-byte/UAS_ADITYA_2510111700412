<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $table = 'company_profiles';

    protected $fillable = [
        'name', 'about', 'vision', 'mission', 'address', 'phone',
        'email', 'hours', 'instagram', 'gofood', 'grabfood',
    ];

    // Satu baris pada "about" = satu paragraf, satu baris pada "mission" = satu poin.
     public const DEFAULTS = [
        'name' => 'Mangkuto Minang',
        'about' => "Mangkuto Minang lahir dari kecintaan pada cita rasa autentik Minangkabau yang kaya rempah dan penuh cerita di setiap hidangan.\n"
            . "Kami menyajikan beragam lauk khas Padang, gulai rempah, sambal lado, hingga minuman tradisional yang diolah dari bahan segar pilihan untuk menemani santap Anda.",
        'vision' => 'Menjadi rumah makan Padang pilihan yang dikenal karena cita rasa autentik Minang, pelayanan ramah, dan suasana yang nyaman bagi semua kalangan.',
        'mission' => "Menyajikan hidangan khas Minangkabau dengan racikan bumbu asli dan bahan berkualitas.\n"
            . "Memberikan pelayanan yang ramah, sigap, dan cepat kepada setiap pelanggan.\n"
            . 'Menghadirkan beragam pilihan menu Padang dengan harga yang terjangkau.',
        'address' => 'Jl. Raya Serpong, Tangerang Selatan',
        'phone' => '089525884615',
        'email' => 'info@mangkutominang.test',
        'hours' => 'Senin - Minggu, 10.00 - 22.00 WIB',
        'instagram' => 'mangkutominang',
        'gofood' => 'Mangkuto Minang',
        'grabfood' => 'Mangkuto Minang',
    ];

    public static function current(): self
    {
        try {
            return static::first() ?? new static(self::DEFAULTS);
        } catch (\Throwable $e) {
            return new static(self::DEFAULTS);
        }
    }
}