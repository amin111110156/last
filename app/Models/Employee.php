<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'employee_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'department',
        'position',
        'salary',
        'hire_date',
        'birth_date',
        'address',
        'emergency_contact',
        'status',   // active, inactive, suspended
        'photo',    // مسار الصورة
    ];

    protected $casts = [
        'hire_date' => 'date',
        'birth_date' => 'date',
    ];

    /**
     * علاقة الموظف بالمستخدم (User)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * علاقة الموظف بالحضور والانصراف
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(EmployeeAttendance::class);
    }

    /**
     * علاقة الموظف بالإجازات
     */
    public function leaves(): HasMany
    {
        return $this->hasMany(EmployeeLeave::class);
    }

    /**
     * علاقة الموظف بالرواتب
     */
    public function salaries(): HasMany
    {
        return $this->hasMany(EmployeeSalary::class);
    }

    /**
     * اسم الموظف الكامل
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * تحقق إذا كان الموظف نشط
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * تحقق إذا كان الموظف غير نشط
     */
    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    /**
     * تحقق إذا كان الموظف معلق
     */
    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }
}
