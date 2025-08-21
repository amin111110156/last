<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pharmacy extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone',
        'license_number',
        'manager_name',
        'status',
        'user_id',
    ];

    // علاقة مع User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // علاقة مع الأدوية
    public function medications()
    {
        return $this->hasMany(PharmacyMedication::class);
    }

    // علاقة مع المبيعات
    public function sales()
    {
        return $this->hasMany(PharmacySale::class);
    }
}
