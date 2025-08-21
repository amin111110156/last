<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'user_id',
        'specialization',
        'license_number',
        'phone',
        'bio',
        'address',
        'start_work_time',
        'end_work_time',
        'break_start',
        'break_end',
        'slot_duration',
        'buffer_time',
        'work_days', // ← إضافة هذا الحقل
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    // إضافة Accessor للحصول على أيام العمل
    public function getWorkDaysArrayAttribute()
    {
        if (!$this->work_days) {
            return [];
        }
        
        return json_decode($this->work_days, true);
    }

    // التحقق من أن الطبيب يعمل في يوم معين
    public function worksOnDay($day)
    {
        $workDays = $this->work_days_array;
        return isset($workDays[$day]) && $workDays[$day];
    }

    // الحصول على أيام العمل النشطة
    public function getActiveWorkDaysAttribute()
    {
        $workDays = $this->work_days_array;
        $activeDays = [];
        
        foreach ($workDays as $day => $isActive) {
            if ($isActive) {
                $activeDays[] = $day;
            }
        }
        
        return $activeDays;
    }

    // التحقق من أن الطبيب يعمل اليوم
    public function isWorkingToday()
    {
        $today = strtolower(date('l')); // sunday, monday, etc.
        return $this->worksOnDay($today);
    }

    // التحقق من أن الطبيب يعمل في تاريخ معين
    public function isWorkingOnDate($date)
    {
        $dayName = strtolower(date('l', strtotime($date))); // sunday, monday, etc.
        return $this->worksOnDay($dayName);
    }
}