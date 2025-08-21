<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeAttendance extends Model
{
    protected $fillable = [
        'employee_id',
        'date',
        'check_in',   // وقت الحضور
        'check_out',  // وقت الانصراف
        'status',     // present, absent, late, early_leave
    ];

    protected $casts = [
        'date' => 'date',
        'check_in' => 'datetime',   // يُخزن كـ datetime، نعرضه بالتنسيق المطلوب في الواجهات
        'check_out' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * تحقق مما إذا كان الموظف قد حضر اليوم.
     */
    public function isPresent()
    {
        return $this->status === 'present';
    }

    /**
     * تحقق مما إذا كان الموظف قد سجل الانصراف.
     */
    public function hasCheckedOut()
    {
        return !is_null($this->check_out);
    }
}
