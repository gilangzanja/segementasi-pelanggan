<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TintaUsage extends Model
{
    use HasFactory;

    protected $fillable = [
        'tinta_id',
        'order_id',
        'ml_used',
        'harga_per_ml',
        'total_harga',
        'keterangan',
    ];

    /**
     * Get the tinta that owns this usage.
     */
    public function tinta()
    {
        return $this->belongsTo(Tinta::class);
    }

    /**
     * Get the order that owns this usage.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
