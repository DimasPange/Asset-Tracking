<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Asset extends Model
{
    use HasFactory;

    protected $table = 'assets';

    protected $fillable = [
        'category_id',
        'kode_barang',
        'nama_barang',
        'merk',
        'kondisi',
        'status',
        'lokasi',
        'foto',
        'qr_code',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function loanItems(): HasMany
    {
        return $this->hasMany(Loan_Item::class, 'asset_id');
    }

    public function loans(): BelongsToMany
    {
        return $this->belongsToMany(Loan::class, 'loan__items', 'asset_id', 'loan_id')
            ->withPivot(['kondisi_kembali'])
            ->withTimestamps();
    }
}