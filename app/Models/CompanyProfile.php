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
        'name' => 'Resto Nusantara',
        'about' => "Resto Nusantara lahir dari kecintaan pada cita rasa Nusantara yang kaya rempah dan penuh cerita di setiap hidangannya.\n"
            . "Kami menyajikan makanan berat, minuman, camilan, hingga dessert yang diolah dari bahan segar pilihan, untuk menemani makan bersama keluarga, teman, maupun rekan kerja.",
        'vision' => 'Menjadi restoran pilihan yang dikenal karena cita rasa autentik, pelayanan ramah, dan suasana yang hangat.',
        'mission' => "Menyajikan hidangan Nusantara dengan bahan segar dan berkualitas.\n"
            . "Memberikan pelayanan yang ramah dan cepat kepada setiap pelanggan.\n"
            . 'Menghadirkan menu yang beragam dengan harga yang terjangkau.',
        'address' => 'Jl. Raya Serpong, Tangerang Selatan',
        'phone' => '089525884615',
        'email' => 'info@restonusantara.test',
        'hours' => 'Senin - Minggu, 10.00 - 22.00 WIB',
        'instagram' => 'restonusantara',
        'gofood' => 'Resto Nusantara',
        'grabfood' => 'Resto Nusantara',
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