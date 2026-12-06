<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $fillable = [
        'nama_pelanggan',
        'no_telp',
    ];

    public function getKodePelangganAttribute(): string
    {
        return 'PLG-GL-'.str_pad((string) $this->getKey(), 3, '0', STR_PAD_LEFT);
    }

    /**
     * @return HasMany<Transaksi, $this>
     */
    public function transaksi(): HasMany
    {
        return $this->hasMany(
            Transaksi::class,
            'pelanggan_id'
        );
    }
}
