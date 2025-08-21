<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $fillable = [
        'appointment_id',
        'notes',
        'followup_date',
        'followup_reason',
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    // ✅ التحديث هنا - تغيير اسم العمود الأخير
    public function medications()
    {
        return $this->belongsToMany(
            PharmacyMedication::class,
            'prescription_medications',
            'prescription_id',
            'pharmacy_medication_id' // ← اسم العمود الصحيح في جدول الوسيط
        )->withPivot('dosage', 'frequency', 'duration_days', 'instructions');
    }

    // للحصول على اسم المريض مباشرة
    public function getPatientNameAttribute()
    {
        return $this->appointment->patient->user->name ?? '-';
    }

    // للحصول على اسم الطبيب مباشرة
    public function getDoctorNameAttribute()
    {
        return $this->appointment->doctor->user->name ?? '-';
    }
}