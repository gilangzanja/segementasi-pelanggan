<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tinta extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_tinta',
        'warna',
        'stok_ml',
        'min_stok',
        'harga_per_ml',
        'keterangan',
    ];

    /**
     * Get the tinta usages for this tinta.
     */
    public function tintaUsages()
    {
        return $this->hasMany(TintaUsage::class);
    }

    /**
     * Check if stock is low.
     */
    public function isLowStock()
    {
        return $this->stok_ml <= $this->min_stok;
    }
}
