<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PharmacyMedication extends Model
{
    use HasFactory;

    protected $fillable = [
        'pharmacy_id',
        'medication_id',
        'medication_name',
        'description',
        'price',
        'stock_quantity',
        'expiry_date',
        'batch_number',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'price' => 'decimal:2',
    ];

    /**
     * Boot method to auto-generate medication_id.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($medication) {
            if (empty($medication->medication_id)) {
                $lastId = static::max('id') ?? 0;
                $nextId = $lastId + 1;
                $newId = 'MED-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

                // تأكد أنه فريد
                while (static::where('medication_id', $newId)->exists()) {
                    $nextId++;
                    $newId = 'MED-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);
                }

                $medication->medication_id = $newId;
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | العلاقات
    |--------------------------------------------------------------------------
    */

    public function pharmacy()
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function sales()
    {
        return $this->hasMany(PharmacySale::class, 'medication_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    // بحث بالاسم أو الكود
    public function scopeSearch($query, $search)
    {
        if (!empty($search)) {
            return $query->where(function ($q) use ($search) {
                $q->where('medication_name', 'LIKE', "%{$search}%")
                  ->orWhere('medication_id', 'LIKE', "%{$search}%");
            });
        }
        return $query;
    }

    // أدوية منتهية الصلاحية
    public function scopeExpired($query)
    {
        return $query->where('expiry_date', '<', now());
    }

    // أدوية قليلة المخزون
    public function scopeLowStock($query, $threshold = 10)
    {
        return $query->where('stock_quantity', '<=', $threshold);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    // حالة الدواء (صالح - منتهي - قليل مخزون)
    public function getStatusAttribute()
    {
        if ($this->expiry_date && $this->expiry_date->isPast()) {
            return 'Expired';
        }

        if ($this->stock_quantity <= 10) {
            return 'Low Stock';
        }

        return 'Available';
    }
}
