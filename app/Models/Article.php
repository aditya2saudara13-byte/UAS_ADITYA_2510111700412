<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $table = 'articles';

    protected $fillable = ['title', 'author', 'content', 'image'];

    // URL gambar artikel: cari di uploads/articles dulu, lalu images.
    // Mengembalikan null jika file tidak ada (gambar tidak ditampilkan).
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        foreach (['uploads/articles/', 'images/'] as $dir) {
            if (file_exists(public_path($dir . $this->image))) {
                return asset($dir . $this->image);
            }
        }

        return null;
    }
}