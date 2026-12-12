<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MenuRestoran extends Model
{
    use HasFactory;

    protected $table = 'menus';
    protected $primaryKey = 'id_menu';

    protected $fillable = [
        'gambar',
        'nama_menu',
        'kategori',
        'harga',
        'deskripsi',
    ];

    // Harus sama dengan nilai kategori di MenuSeeder
    public const KATEGORI = ['Lauk Utama', 'Gulai', 'Lauk Pendamping', 'Paket Nasi', 'Minuman'];

    // Kode tampilan: MN001, MN002, ...
    public function getKodeMenuAttribute(): string
    {
        return 'MN' . str_pad($this->id_menu, 3, '0', STR_PAD_LEFT);
    }

    public function getHargaRupiahAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    // Sama seperti contoh: gambar dibaca dari public/images
    public function getGambarUrlAttribute(): string
    {
        return Str::startsWith($this->gambar, 'http')
            ? $this->gambar
            : asset('images/' . $this->gambar);
    }
}