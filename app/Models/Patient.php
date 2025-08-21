<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Patient extends Model
{
    protected $fillable = [
        'user_id',
        'phone',
        'dob',
        'gender',
        'address',
        'medical_history',
        'allergies',
        'chronic_conditions',
        'family_history',
        'insurance_info',
        'emergency_contact',
        'age',
    ];

    protected $casts = [
        'dob' => 'date',
        'allergies' => 'array',
        'chronic_conditions' => 'array',
        'family_history' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // ✅ Accessor: حساب العمر من تاريخ الميلاد
    public function getAgeAttribute()
    {
        if ($this->dob) {
            return $this->dob->age;
        }
        return null;
    }

    // ✅ Mutator: حفظ تاريخ الميلاد من العمر
    public function setAgeAttribute($value)
    {
        $this->attributes['age'] = $value;
        if ($value && is_numeric($value) && $value > 0) {
            // حساب تاريخ الميلاد من العمر
            $this->attributes['dob'] = Carbon::now()->subYears($value)->format('Y-m-d');
        }
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function prescriptions()
    {
        return $this->hasManyThrough(Prescription::class, Appointment::class);
    }

    public function invoices()
    {
        return $this->hasManyThrough(Invoice::class, Appointment::class);
    }

    public function payments()
    {
        return $this->hasManyThrough(Payment::class, Invoice::class);
    }

    public function labTests()
    {
        return $this->hasManyThrough(LabTest::class, Appointment::class);
    }

    public function teleconsultations()
    {
        return $this->hasMany(Teleconsultation::class);
    }

    // ✅ علاقة CRM مع التحقق من الجدول
    public function crm()
    {
        try {
            if (\Schema::hasTable('patient_crms')) {
                return $this->hasOne(PatientCRM::class);
            }
        } catch (\Exception $e) {
            return null;
        }
        
        return null;
    }

    // ✅ علاقة التذكيرات مع التحقق من الجداول
    public function reminders()
    {
        try {
            if (\Schema::hasTable('patient_reminders') && \Schema::hasTable('patient_crms')) {
                return $this->hasManyThrough(PatientReminder::class, PatientCRM::class);
            }
        } catch (\Exception $e) {
            return collect(); // إرجاع مجموعة فارغة
        }
        
        return collect(); // إرجاع مجموعة فارغة
    }

    // ✅ علاقة التقييمات مع التحقق من الجداول
    public function feedback()
    {
        try {
            if (\Schema::hasTable('patient_feedbacks') && \Schema::hasTable('patient_crms')) {
                return $this->hasManyThrough(PatientFeedback::class, PatientCRM::class);
            }
        } catch (\Exception $e) {
            return collect(); // إرجاع مجموعة فارغة
        }
        
        return collect(); // إرجاع مجموعة فارغة
    }
}