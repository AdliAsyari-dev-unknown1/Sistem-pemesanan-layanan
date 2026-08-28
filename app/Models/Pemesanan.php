<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Pelanggan;
use App\Models\Layanan;
class Pemesanan extends Model
{
    protected $fillable = [
        'pelanggan_id',
        'layanan_id',
        'tanggal',
        'status',
        'catatan',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class);
    }
}