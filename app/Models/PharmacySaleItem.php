<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PharmacySaleItem extends Model
{
    protected $fillable = [
        'sale_id',
        'medication_id',
        'quantity',
        'unit_price',
        'total_price',
        'instructions',
    ];

    public $timestamps = true;

    protected $casts = [
        'quantity'    => 'integer',
        'unit_price'  => 'decimal:2',
        'total_price' => 'decimal:2',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    public function sale()
    {
        return $this->belongsTo(PharmacySale::class, 'sale_id');
    }

    public function medication()
    {
        return $this->belongsTo(PharmacyMedication::class, 'medication_id');
    }

    protected static function booted()
    {
        static::saving(function ($item) {
            $quantity   = $item->quantity ?? 0;
            $unitPrice  = $item->unit_price ?? 0;
            $item->total_price = $quantity * $unitPrice;
            if ($item->total_price < 0) {
                $item->total_price = 0;
            }
        });

        static::creating(function ($item) {
            if ((!$item->unit_price || $item->unit_price == 0) && $item->medication) {
                $item->unit_price = $item->medication->price ?? 0;
                $item->total_price = ($item->quantity ?? 0) * $item->unit_price;
            }
        });
    }
}
