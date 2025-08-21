<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\PatientCRM;
use App\Models\Doctor;
use Illuminate\Support\Facades\Schema;

class PatientCRMController extends Controller
{
    public function index()
    {
        $patients = Patient::with(['user', 'crm'])->get();
        return view('admin.patient-crm.index', compact('patients'));
    }

    public function show(Patient $patient)
    {
        try {
            $relations = ['user', 'crm.preferredDoctor.user', 'appointments.doctor.user'];
            
            // التحقق من وجود جداول التذكيرات والتقييمات
            if (Schema::hasTable('patient_reminders') && Schema::hasTable('patient_crms')) {
                $relations[] = 'crm.reminders';
            }
            
            if (Schema::hasTable('patient_feedbacks') && Schema::hasTable('patient_crms')) {
                $relations[] = 'crm.feedback';
            }
            
            $patient->load($relations);
        } catch (\Exception $e) {
            // في حالة وجود خطأ، تحميل العلاقات الأساسية فقط
            $patient->load(['user', 'crm.preferredDoctor.user', 'appointments.doctor.user']);
        }
        return view('admin.patient-crm.show', compact('patient'));
    }

    // ✅ إضافة دالة عرض نموذج تعديل الملف
    public function editProfile(Patient $patient)
    {
        try {
            // تحميل العلاقات المطلوبة
            $patient->load(['user', 'crm.preferredDoctor.user']);
            
            // الحصول على جميع الأطباء للقائمة المنسدلة
            $doctors = Doctor::with('user')->get();
            
            return view('admin.patient-crm.edit-profile', compact('patient', 'doctors'));
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء تحميل الصفحة: ' . $e->getMessage());
        }
    }

    public function updateProfile(Request $request, Patient $patient)
    {
        $request->validate([
            'preferred_doctor' => 'nullable|exists:doctors,id',
            'preferred_time' => 'nullable|string|max:50',
            'allergies' => 'nullable|array',
            'chronic_conditions' => 'nullable|array',
            'family_history' => 'nullable|array',
            'insurance_info' => 'nullable|string',
            'emergency_contact' => 'nullable|string',
        ]);

        $crmData = $request->only([
            'preferred_doctor',
            'preferred_time',
            'allergies',
            'chronic_conditions',
            'family_history',
            'insurance_info',
            'emergency_contact'
        ]);

        try {
            if ($patient->crm) {
                $patient->crm->update($crmData);
            } else {
                $crmData['patient_id'] = $patient->id;
                PatientCRM::create($crmData);
            }
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء تحديث الملف: ' . $e->getMessage());
        }

        return redirect()->route('admin.patient-crm.show', $patient)->with('success', 'تم تحديث ملف المريض بنجاح');
    }

    // ✅ هذه هي الدالة المفقودة
    public function getReminders(Patient $patient)
    {
        // التحقق من وجود جدول التذكيرات
        if (!Schema::hasTable('patient_reminders')) {
            return back()->with('error', 'جدول التذكيرات غير متوفر');
        }
        
        try {
            $reminders = $patient->crm ? $patient->crm->reminders : collect();
            return view('admin.patient-crm.reminders', compact('patient', 'reminders'));
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء تحميل التذكيرات');
        }
    }

    public function storeReminder(Request $request, Patient $patient)
    {
        // التحقق من وجود الجداول المطلوبة
        if (!Schema::hasTable('patient_reminders') || !Schema::hasTable('patient_crms')) {
            return back()->with('error', 'الجداول المطلوبة غير متوفرة');
        }

        $request->validate([
            'reminder_type' => 'required|in:appointment,medication,followup,birthday,general',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'reminder_date' => 'required|date',
            'reminder_time' => 'nullable|date_format:H:i',
        ]);

        try {
            if (!$patient->crm) {
                $patient->crm()->create([]);
            }

            $patient->crm->reminders()->create([
                'reminder_type' => $request->reminder_type,
                'title' => $request->title,
                'description' => $request->description,
                'reminder_date' => $request->reminder_date,
                'reminder_time' => $request->reminder_time,
                'status' => 'pending',
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء إنشاء التذكير: ' . $e->getMessage());
        }

        return back()->with('success', 'تم إنشاء التذكير بنجاح');
    }

    public function markReminderAsSent($reminder)
    {
        // التحقق من وجود جدول التذكيرات
        if (!Schema::hasTable('patient_reminders')) {
            return back()->with('error', 'جدول التذكيرات غير متوفر');
        }

        try {
            $reminder = \App\Models\PatientReminder::findOrFail($reminder);
            $reminder->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء تحديث التذكير: ' . $e->getMessage());
        }

        return back()->with('success', 'تم تحديث حالة التذكير');
    }

    // ✅ هذه هي الدالة المفقودة
    public function getFeedback(Patient $patient)
    {
        // التحقق من وجود جدول التقييمات
        if (!Schema::hasTable('patient_feedbacks')) {
            return back()->with('error', 'جدول التقييمات غير متوفر');
        }
        
        try {
            $feedbacks = $patient->crm ? $patient->crm->feedback : collect();
            return view('admin.patient-crm.feedback', compact('patient', 'feedbacks'));
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء تحميل التقييمات');
        }
    }

    public function storeFeedback(Request $request, Patient $patient)
    {
        // التحقق من وجود الجداول المطلوبة
        if (!Schema::hasTable('patient_feedbacks') || !Schema::hasTable('patient_crms')) {
            return back()->with('error', 'الجداول المطلوبة غير متوفرة');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
            'category' => 'nullable|string|max:50',
        ]);

        try {
            if (!$patient->crm) {
                $patient->crm()->create([]);
            }

            $patient->crm->feedback()->create([
                'rating' => $request->rating,
                'comment' => $request->comment,
                'category' => $request->category,
                'status' => 'approved',
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء إضافة التقييم: ' . $e->getMessage());
        }

        return back()->with('success', 'تم إضافة التقييم بنجاح');
    }

    public function approveFeedback($feedback)
    {
        // التحقق من وجود جدول التقييمات
        if (!Schema::hasTable('patient_feedbacks')) {
            return back()->with('error', 'جدول التقييمات غير متوفر');
        }

        try {
            $feedback = \App\Models\PatientFeedback::findOrFail($feedback);
            $feedback->update(['status' => 'approved']);
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء الموافقة على التقييم: ' . $e->getMessage());
        }
        
        return back()->with('success', 'تم الموافقة على التقييم');
    }

    public function rejectFeedback($feedback)
    {
        // التحقق من وجود جدول التقييمات
        if (!Schema::hasTable('patient_feedbacks')) {
            return back()->with('error', 'جدول التقييمات غير متوفر');
        }

        try {
            $feedback = \App\Models\PatientFeedback::findOrFail($feedback);
            $feedback->update(['status' => 'rejected']);
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء رفض التقييم: ' . $e->getMessage());
        }
        
        return back()->with('success', 'تم رفض التقييم');
    }

    public function statistics()
    {
        try {
            $totalPatients = Patient::count();
            $newPatientsThisMonth = Patient::whereMonth('created_at', now()->month)->count();
            
            // التحقق من وجود جدول التقييمات قبل حساب المتوسط
            $averageRating = 0;
            $totalFeedbacks = 0;
            
            if (Schema::hasTable('patient_feedbacks')) {
                $averageRating = \App\Models\PatientFeedback::avg('rating') ?? 0;
                $totalFeedbacks = \App\Models\PatientFeedback::count();
            }
            
            $upcomingAppointments = \App\Models\Appointment::where('appointment_time', '>', now())
                ->where('appointment_time', '<', now()->addDays(7))
                ->count();

            return view('admin.patient-crm.statistics', compact(
                'totalPatients',
                'newPatientsThisMonth',
                'averageRating',
                'totalFeedbacks',
                'upcomingAppointments'
            ));
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء تحميل الإحصائيات: ' . $e->getMessage());
        }
    }

    public function reports()
    {
        // التحقق من وجود جدول CRM
        if (!Schema::hasTable('patient_crms')) {
            return back()->with('error', 'جدول CRM غير متوفر');
        }

        try {
            $patientsWithHighSpending = PatientCRM::orderBy('total_spent', 'desc')->limit(10)->get();
            $loyalPatients = PatientCRM::orderBy('loyalty_points', 'desc')->limit(10)->get();
            $frequentVisitors = PatientCRM::orderBy('total_visits', 'desc')->limit(10)->get();

            return view('admin.patient-crm.reports', compact(
                'patientsWithHighSpending',
                'loyalPatients',
                'frequentVisitors'
            ));
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء تحميل التقارير: ' . $e->getMessage());
        }
    }
}