<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'categories';

    // Kolom yang boleh diisi lewat mass assignment (create / update)
    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    // Kolom timestamps aktif (created_at & updated_at)
    public $timestamps = true;
    public function assets()
    {
        return $this->hasMany(Asset::class, 'category_id');
    }
}