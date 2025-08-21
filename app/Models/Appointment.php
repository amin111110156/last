<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id', 
        'doctor_id', 
        'service_id', 
        'appointment_time', 
        'status',
        'notes',
    ];

    protected $casts = [
        'appointment_time' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function prescription()
    {
        return $this->hasOne(Prescription::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function labTests()
    {
        return $this->hasMany(LabTest::class);
    }

    // ← الحصول على تاريخ الموعد فقط
    public function getAppointmentDateAttribute()
    {
        return Carbon::parse($this->appointment_time)->format('Y-m-d');
    }

    // ← الحصول على وقت الموعد فقط
    public function getAppointmentTimeOnlyAttribute()
    {
        return Carbon::parse($this->appointment_time)->format('H:i');
    }

    // ← الحصول على الوقت المنسق
    public function getFormattedTimeAttribute()
    {
        return Carbon::parse($this->appointment_time)->format('g:i A');
    }

    // ← التحقق من أن الموعد في المستقبل
    public function getIsFutureAttribute()
    {
        return Carbon::parse($this->appointment_time)->isFuture();
    }

    // ← التحقق من أن الموعد اليوم
    public function getIsTodayAttribute()
    {
        return Carbon::parse($this->appointment_time)->isToday();
    }

    // ← التحقق من أن الموعد قد مر
    public function getIsPastAttribute()
    {
        return Carbon::parse($this->appointment_time)->isPast();
    }

    // ← الحصول على مدة الانتظار المتوقعة (بالدقائق)
    public function getExpectedWaitTimeAttribute()
    {
        $doctor = $this->doctor;
        if (!$doctor) return 0;

        $slotDuration = $doctor->slot_duration ?? 20;
        $bufferTime = $doctor->buffer_time ?? 5;
        $totalSlotTime = $slotDuration + $bufferTime;

        // حساب عدد المواعيد قبل هذا الموعد في نفس اليوم
        $previousAppointments = self::where('doctor_id', $this->doctor_id)
            ->whereDate('appointment_time', $this->appointment_date)
            ->where('appointment_time', '<', $this->appointment_time)
            ->where('status', '!=', 'cancelled')
            ->count();

        return $previousAppointments * $totalSlotTime;
    }

    // ← الحصول على نهاية وقت الكشف
    public function getEndTimeAttribute()
    {
        $doctor = $this->doctor;
        if (!$doctor) return null;

        $slotDuration = $doctor->slot_duration ?? 20;
        $appointmentTime = Carbon::parse($this->appointment_time);
        
        return $appointmentTime->copy()->addMinutes($slotDuration);
    }

    // ← التحقق من أن الموعد في فترة الاستراحة
    public function getIsInBreakTimeAttribute()
    {
        $doctor = $this->doctor;
        if (!$doctor || !$doctor->break_start || !$doctor->break_end) return false;

        $appointmentTime = Carbon::parse($this->appointment_time);
        $breakStart = Carbon::parse($doctor->break_start)->setDate(
            $appointmentTime->year, 
            $appointmentTime->month, 
            $appointmentTime->day
        );
        $breakEnd = Carbon::parse($doctor->break_end)->setDate(
            $appointmentTime->year, 
            $appointmentTime->month, 
            $appointmentTime->day
        );

        return $appointmentTime->between($breakStart, $breakEnd);
    }

    // ← الحصول على حالة الموعد باللغة العربية
    public function getStatusArabicAttribute()
    {
        $statuses = [
            'pending' => 'معلق',
            'confirmed' => 'مؤكد',
            'completed' => 'مكتمل',
            'cancelled' => 'ملغى',
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    // ← الحصول على لون الحالة
    public function getStatusColorAttribute()
    {
        $colors = [
            'pending' => 'warning',
            'confirmed' => 'primary',
            'completed' => 'success',
            'cancelled' => 'danger',
        ];

        return $colors[$this->status] ?? 'secondary';
    }

    // ← نطاق للحصول على المواعيد المستقبلية
    public function scopeFuture($query)
    {
        return $query->where('appointment_time', '>', now());
    }

    // ← نطاق للحصول على المواعيد اليوم
    public function scopeToday($query)
    {
        return $query->whereDate('appointment_time', today());
    }

    // ← نطاق للحصول على المواعيد حسب الحالة
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // ← نطاق للحصول على المواعيد حسب الطبيب
    public function scopeByDoctor($query, $doctorId)
    {
        return $query->where('doctor_id', $doctorId);
    }

    // ← نطاق للحصول على المواعيد حسب المريض
    public function scopeByPatient($query, $patientId)
    {
        return $query->where('patient_id', $patientId);
    }
}