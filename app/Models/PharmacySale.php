<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PharmacySale extends Model
{
    protected $fillable = [
        'pharmacy_id',
        'patient_id',
        'total_amount',
        'discount',
        'tax',
        'status',
        'notes',
    ];

    protected $casts = [
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function pharmacy()
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function items()
    {
        return $this->hasMany(PharmacySaleItem::class, 'sale_id');
    }

    // علاقة افتراضية للـ doctor لتجنب الخطأ
    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id')->withDefault();
    }

    public function getTotalAmountAttribute()
    {
        return $this->items->sum('total_price');
    }

    public function getFinalAmountAttribute()
    {
        $subtotal = $this->total_amount;
        $subtotal -= $this->discount ?? 0;
        $subtotal += $this->tax ?? 0;

        return max($subtotal, 0);
    }
}
