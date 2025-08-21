<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Prescription;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\PharmacyMedication;
use Carbon\Carbon;

class PrescriptionController extends Controller
{
    public function index()
    {
        $prescriptions = Prescription::with([
            'appointment.patient.user',
            'appointment.doctor.user',
            'appointment.service'
        ])->orderBy('created_at', 'desc')->get();

        return view('admin.prescriptions.index', compact('prescriptions'));
    }

    public function create()
    {
        $appointments = Appointment::with(['patient.user', 'doctor.user', 'service'])
            ->whereDoesntHave('prescription')
            ->orderBy('appointment_time', 'desc')
            ->get();
            
        $medications = PharmacyMedication::select('id', 'medication_name')->get();

        return view('admin.prescriptions.create', compact('appointments', 'medications'));
    }

    public function store(Request $request)
    {
        // Normalize incoming medications to always have 'id'
        $data = $request->all();
        if (isset($data['medications']) && is_array($data['medications'])) {
            foreach ($data['medications'] as $k => $m) {
                if (!isset($m['id'])) {
                    if (isset($m['medication_id'])) {
                        $data['medications'][$k]['id'] = $m['medication_id'];
                    } elseif (isset($m['name'])) {
                        $found = PharmacyMedication::where('medication_name', $m['name'])->first();
                        if ($found) {
                            $data['medications'][$k]['id'] = $found->id;
                        }
                    }
                }
            }
        }

        $validator = Validator::make($data, [
            'appointment_id' => 'required|exists:appointments,id',
            'notes' => 'nullable|string',
            'followup_date' => 'nullable|date|after:today',
            'followup_reason' => 'nullable|string|max:255',

            // ✅ جعل الأدوية اختيارية بدل required
            'medications' => 'nullable|array',
            'medications.*.id' => 'nullable|exists:pharmacy_medications,id',
            'medications.*.dosage' => 'nullable|string|max:100',
            'medications.*.frequency' => 'nullable|string|max:100',
            'medications.*.duration' => 'nullable|integer|min:1',
            'medications.*.instructions' => 'nullable|string',
        ], [
            'medications.*.id.required' => 'يرجى اختيار الدواء.',
        ]);

        $validated = $validator->validate();

        $prescription = Prescription::create([
            'appointment_id' => $validated['appointment_id'],
            'notes' => $validated['notes'] ?? null,
            'followup_date' => $validated['followup_date'] ?? null,
            'followup_reason' => $validated['followup_reason'] ?? null,
        ]);

        // ✅ استخدام attach() لربط الأدوية (لو موجودة فقط)
        if (!empty($validated['medications'])) {
            foreach ($validated['medications'] as $medication) {
                if (!empty($medication['id'])) {
                    $prescription->medications()->attach($medication['id'], [
                        'dosage' => $medication['dosage'] ?? '',
                        'frequency' => $medication['frequency'] ?? '',
                        'duration_days' => $medication['duration'] ?? 1,
                        'instructions' => $medication['instructions'] ?? null,
                    ]);
                }
            }
        }

        // إنشاء موعد المراجعة القادم إذا تم تحديده
        if ($request->filled('followup_date')) {
            $this->createFollowupAppointment($prescription, $request);
        }

        return redirect()->route('admin.prescriptions.index')->with('success', 'تم إنشاء الروشته بنجاح');
    }

    public function show(Prescription $prescription)
    {
        $prescription->load([
            'appointment.patient.user',
            'appointment.doctor.user',
            'appointment.service',
            'medications'
        ]);

        return view('admin.prescriptions.show', compact('prescription'));
    }

    // ✅ دالة الطباعة الجديدة
    public function print(Prescription $prescription)
    {
        $prescription->load([
            'appointment.patient.user',
            'appointment.doctor.user',
            'medications'
        ]);

        return view('admin.prescriptions.print', compact('prescription'));
    }

    public function edit(Prescription $prescription)
    {
        // تحميل الأدوية مع العلاقة pivot
        $prescription->load('medications');
        $appointments = Appointment::with(['patient.user', 'doctor.user', 'service'])->get();
        $medications = PharmacyMedication::select('id', 'medication_name')->get();
        return view('admin.prescriptions.edit', compact('prescription', 'appointments', 'medications'));
    }

    public function update(Request $request, Prescription $prescription)
    {
        // التحقق من البيانات الأساسية
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'notes' => 'nullable|string',
            'followup_date' => 'nullable|date|after:today',
            'followup_reason' => 'nullable|string|max:255',

            // ✅ جعل الأدوية اختيارية بدل required
            'medications' => 'nullable|array',
            'medications.*.medication_id' => 'nullable|exists:pharmacy_medications,id',
            'medications.*.dosage' => 'nullable|string|max:100',
            'medications.*.frequency' => 'nullable|string|max:100',
            'medications.*.duration' => 'nullable|integer|min:1',
            'medications.*.instructions' => 'nullable|string',
        ], [
            'medications.*.medication_id.required' => 'يرجى اختيار الدواء.',
        ]);

        // تحديث البيانات الأساسية للروشتة
        $prescription->update($request->only([
            'appointment_id', 'notes', 'followup_date', 'followup_reason'
        ]));

        // حذف الأدوية القديمة
        $prescription->medications()->detach();

        // إضافة الأدوية الجديدة (لو فيه)
        if ($request->filled('medications')) {
            foreach ($request->medications as $medication) {
                if (!empty($medication['medication_id'])) {
                    $prescription->medications()->attach($medication['medication_id'], [
                        'dosage' => $medication['dosage'] ?? '',
                        'frequency' => $medication['frequency'] ?? '',
                        'duration_days' => $medication['duration'] ?? 1,
                        'instructions' => $medication['instructions'] ?? null,
                    ]);
                }
            }
        }

        // إنشاء موعد المراجعة القادم إذا تم تحديده
        if ($request->filled('followup_date')) {
            $this->createFollowupAppointment($prescription, $request);
        }

        return redirect()->route('admin.prescriptions.index')->with('success', 'تم تحديث الروشته بنجاح');
    }

    /**
     * إنشاء موعد المراجعة القادم
     */
    private function createFollowupAppointment(Prescription $prescription, Request $request)
    {
        // التحقق من عدم وجود موعد مراجعة مسبق لنفس التاريخ
        $existingFollowup = Appointment::where('patient_id', $prescription->appointment->patient_id)
            ->where('doctor_id', $prescription->appointment->doctor_id)
            ->whereDate('appointment_time', Carbon::parse($request->followup_date)->toDateString())
            ->where('status', '!=', 'cancelled')
            ->first();

        if (!$existingFollowup) {
            Appointment::create([
                'patient_id' => $prescription->appointment->patient_id,
                'doctor_id' => $prescription->appointment->doctor_id,
                'service_id' => $prescription->appointment->service_id,
                'appointment_time' => $request->followup_date,
                'notes' => 'موعد مراجعة - ' . ($request->followup_reason ?? 'متابعة الحالة'),
                'status' => 'pending',
            ]);
        }
    }

    public function destroy(Prescription $prescription)
    {
        // حذف الأدوية أولاً
        $prescription->medications()->detach();
        // ثم حذف الروشتة
        $prescription->delete();
        return redirect()->route('admin.prescriptions.index')->with('success', 'تم حذف الروشته بنجاح');
    }
}
