<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $fillable = ['no_hp', 'poin'];

    public function pembelian()
    {
        return $this->hasMany(Pembelian::class);
    }
}