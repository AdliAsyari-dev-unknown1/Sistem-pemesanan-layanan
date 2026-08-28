<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Pemesanan;

class Layanan extends Model
{
    protected $fillable = [
        'nama',
        'deskripsi',
        'harga',
        'status',
    ];

    public function pemesanans(): HasMany
    {
        return $this->hasMany(Pemesanan::class);
    }
}