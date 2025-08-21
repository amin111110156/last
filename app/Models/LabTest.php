<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // من الأفضل إضافتها

class LabTest extends Model
{
    use HasFactory; // من الأفضل إضافتها

    protected $fillable = [
        'appointment_id',
        'test_type',
        'test_name',
        'description',
        'status',
        'result',
        // 'result_file', // ▼▼▼ الخطوة 1: تم حذف هذا السطر لأنه لم يعد موجودًا في الجدول
        'requested_by',
        'performed_by',
        'requested_at',
        'completed_at'
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'completed_at' => 'datetime'
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    // ▼▼▼ الخطوة 2: إضافة العلاقة الجديدة مع جدول الملفات ▼▼▼
    /**
     * الحصول على كل الملفات المرتبطة بهذا التحليل.
     */
    public function files()
    {
        // التحليل الواحد يملك عدة ملفات (one-to-many)
        return $this->hasMany(LabTestFile::class);
    }

    // ملاحظة: هذه العلاقات قد لا تعمل كما هو متوقع وتحتاج إلى تعريف أكثر دقة
    // لكنها خارج نطاق التعديل الحالي
    public function patient()
    {
        // هذه العلاقة تفترض أن `Appointment` لديه `patient_id`
        return $this->hasOneThrough(Patient::class, Appointment::class, 'id', 'id', 'appointment_id', 'patient_id');
    }

    public function doctor()
    {
        // هذه العلاقة تفترض أن `Appointment` لديه `doctor_id`
        return $this->hasOneThrough(Doctor::class, Appointment::class, 'id', 'id', 'appointment_id', 'doctor_id');
    }

    // ▼▼▼ الخطوة 3: إضافة علاقات مع المستخدمين (اختياري لكنه أفضل) ▼▼▼
    public function requestedBy()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function performedBy()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}
