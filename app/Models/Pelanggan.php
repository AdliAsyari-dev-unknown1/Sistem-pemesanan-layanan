<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Pemesanan;

class Pelanggan extends Model
{
    protected $fillable = [
        'nama',
        'email',
        'telepon',
        'alamat',
    ];

    public function pemesanans(): HasMany
    {
        return $this->hasMany(Pemesanan::class);
    }
}