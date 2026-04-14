<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'tagihan_id',
        'tanggal_bayar',
        'jumlah_bayar',
        'metode',
        'status'
    ];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class);
    }
}
