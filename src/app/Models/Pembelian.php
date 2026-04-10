<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    protected $fillable = [
        'nama_pelanggan',
        'pelanggan_id',
        'tanggal_pembelian',
        'total_harga',
        'total_bayar',
        'kembalian',
        'dibuat_oleh',
        'no_hp',
        'poin',
    ];

    public function details()
    {
        return $this->hasMany(DetailPembelian::class);
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }
}