<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fines extends Model
{
    protected $table = 'fines';

    protected $fillable = [
        'loan_id',
        'jumlah_hari_terlambat',
        'tarif_per_hari',
        'total_denda',
        'status_bayar',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class, 'loan_id');
    }//
}
