<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabTestFile extends Model
{
    use HasFactory;

    /**
     * اسم الجدول المرتبط بهذا الموديل في قاعدة البيانات.
     * هذا السطر مهم جدًا لضمان أن لارافيل يتفاعل مع الجدول الصحيح دائمًا.
     * @var string
     */
    protected $table = 'lab_test_files'; // <--- هذا هو السطر الذي تمت إضافته

    /**
     * الحقول التي يمكن تعبئتها بشكل جماعي (Mass Assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'lab_test_id',
        'file_path',
        'original_name',
    ];

    /**
     * تعريف العلاقة العكسية: كل ملف ينتمي إلى تحليل واحد.
     * The lab test that this file belongs to.
     */
    public function labTest()
    {
        return $this->belongsTo(LabTest::class, 'lab_test_id');
    }
}
