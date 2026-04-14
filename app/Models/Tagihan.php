<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $fillable = [
        'penghuni_id',
        'bulan',
        'tahun',
        'sewa',
        'air',
        'listrik',
        'lain_lain',
        'total',
        'status',
        'jatuh_tempo'
    ];

    public function penghuni()
    {
        return $this->belongsTo(Penghuni::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }protected static function boot()
{
    parent::boot();

    static::saving(function ($tagihan) {
        $tagihan->total =
            $tagihan->sewa +
            $tagihan->air +
            $tagihan->listrik +
            $tagihan->lain_lain;
    });
}
}
