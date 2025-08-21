<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\Invoice;
use App\Models\Payment;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['patient.user', 'doctor.user', 'service']);
        
        // فلترة حسب التاريخ
        if ($request->filled('start_date')) {
            $query->whereDate('appointment_time', '>=', $request->start_date);
        }
        
        if ($request->filled('end_date')) {
            $query->whereDate('appointment_time', '<=', $request->end_date);
        }
        
        // فلترة حسب الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // فلترة حسب الطبيب
        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        // فلترة حسب المريض
        if ($request->filled('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }
        
        // ترتيب حسب التاريخ وترقيم الصفحات
        $appointments = $query->orderBy('appointment_time', 'desc')->paginate(15);

        // جلب قوائم للفلاتر
        $doctors = Doctor::with('user')->get();
        $patients = Patient::with('user')->get();
        
        return view('admin.appointments.index', compact('appointments', 'doctors', 'patients'));
    }

    /**
     * عرض المواعيد القادمة فقط
     */
    public function upcoming(Request $request)
    {
        $query = Appointment::with(['patient.user', 'doctor.user', 'service'])
            ->where('appointment_time', '>', now())
            ->where('status', '!=', 'cancelled');
        
        // فلترة حسب الطبيب
        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        // فلترة حسب المريض
        if ($request->filled('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        // فلترة حسب نوع الموعد (مراجعة أم عادي)
        if ($request->filled('appointment_type')) {
            if ($request->appointment_type === 'followup') {
                $query->where('notes', 'like', '%موعد مراجعة%');
            } elseif ($request->appointment_type === 'regular') {
                $query->where('notes', 'not like', '%موعد مراجعة%');
            }
        }
        
        $appointments = $query->orderBy('appointment_time', 'asc')->paginate(15);
        
        // جلب قوائم للفلاتر
        $doctors = Doctor::with('user')->get();
        $patients = Patient::with('user')->get();
        
        return view('admin.appointments.upcoming', compact('appointments', 'doctors', 'patients'));
    }

    /**
     * عرض مواعيد المراجعة فقط
     */
    public function followups(Request $request)
    {
        $query = Appointment::with(['patient.user', 'doctor.user', 'service'])
            ->where('notes', 'like', '%موعد مراجعة%');
        
        // فلترة حسب التاريخ
        if ($request->filled('start_date')) {
            $query->whereDate('appointment_time', '>=', $request->start_date);
        }
        
        if ($request->filled('end_date')) {
            $query->whereDate('appointment_time', '<=', $request->end_date);
        }
        
        // فلترة حسب الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // فلترة حسب الطبيب
        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }
        
        $appointments = $query->orderBy('appointment_time', 'desc')->paginate(15);
        
        // جلب قوائم للفلاتر
        $doctors = Doctor::with('user')->get();
        
        return view('admin.appointments.followups', compact('appointments', 'doctors'));
    }

    public function create()
    {
        $patients = Patient::with('user')->get();
        $doctors = Doctor::with('user')->get();
        $services = Service::all();
        return view('admin.appointments.create', compact('patients', 'doctors', 'services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'service_id' => 'nullable|exists:services,id',
            'appointment_date' => 'required|date|after:yesterday',
            'appointment_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        // دمج التاريخ والوقت
        $appointmentDateTime = $request->appointment_date . ' ' . $request->appointment_time . ':00';
        $appointmentTime = Carbon::parse($appointmentDateTime);

        // التحقق من أن الطبيب يعمل في هذا اليوم
        if (!$this->isDoctorWorkingOnDate($request->doctor_id, $request->appointment_date)) {
            return back()->withErrors(['appointment_time' => 'الطبيب لا يعمل في هذا اليوم، يرجى اختيار يوم عمل.'])->withInput();
        }

        // التحقق من توفر الوقت قبل الحجز
        if (!$this->isSlotAvailable($request->doctor_id, $appointmentTime)) {
            return back()->withErrors(['appointment_time' => 'هذا الوقت غير متاح، يرجى اختيار وقت آخر.'])->withInput();
        }

        Appointment::create([
            'patient_id' => $request->patient_id,
            'doctor_id' => $request->doctor_id,
            'service_id' => $request->service_id,
            'appointment_time' => $appointmentDateTime,
            'notes' => $request->notes,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.appointments.index')->with('success', 'تم حجز الموعد بنجاح');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient.user', 'doctor.user', 'service']);
        return view('admin.appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $patients = Patient::with('user')->get();
        $doctors = Doctor::with('user')->get();
        $services = Service::all();
        return view('admin.appointments.edit', compact('appointment', 'patients', 'doctors', 'services'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'service_id' => 'nullable|exists:services,id',
            'appointment_date' => 'required|date|after:yesterday',
            'appointment_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        // دمج التاريخ والوقت
        $appointmentDateTime = $request->appointment_date . ' ' . $request->appointment_time . ':00';
        $appointmentTime = Carbon::parse($appointmentDateTime);

        // التحقق من أن الطبيب يعمل في هذا اليوم
        if (!$this->isDoctorWorkingOnDate($request->doctor_id, $request->appointment_date)) {
            return back()->withErrors(['appointment_time' => 'الطبيب لا يعمل في هذا اليوم، يرجى اختيار يوم عمل.'])->withInput();
        }

        // التحقق من توفر الوقت قبل التحديث
        if (!$this->isSlotAvailable($request->doctor_id, $appointmentTime, $appointment->id)) {
            return back()->withErrors(['appointment_time' => 'هذا الوقت غير متاح، يرجى اختيار وقت آخر.'])->withInput();
        }

        $appointment->update([
            'patient_id' => $request->patient_id,
            'doctor_id' => $request->doctor_id,
            'service_id' => $request->service_id,
            'appointment_time' => $appointmentDateTime,
            'notes' => $request->notes,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.appointments.index')->with('success', 'تم تحديث الموعد بنجاح');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('admin.appointments.index')->with('success', 'تم حذف الموعد بنجاح');
    }

    // ← الطريقة المحدثة لإدارة الحالة
    public function manage(Appointment $appointment)
    {
        return view('admin.appointments.manage', compact('appointment'));
    }

    // ← الطريقة لتحديث الحالة وإنشاء الفاتورة تلقائيًا
    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        // تحديث الحالة
        $appointment->update([
            'status' => $request->status,
        ]);

        // إذا كان الموعد قد حضر (completed) - إنشاء الفاتورة والمدفوعات تلقائيًا
        if ($request->status === 'completed') {
            // التحقق من عدم وجود فاتورة مسبقة
            if (!$appointment->invoice) {
                // إنشاء فاتورة تلقائيًا
                $invoice = Invoice::create([
                    'appointment_id' => $appointment->id,
                    'total_amount' => $appointment->service->price ?? 0,
                    'discount' => 0,
                    'tax' => 0,
                    'status' => 'paid', // الفاتورة مدفوعة تلقائيًا
                ]);

                // إنشاء دفعة تلقائيًا
                Payment::create([
                    'invoice_id' => $invoice->id,
                    'amount' => $appointment->service->price ?? 0,
                    'payment_method' => 'cash',
                    'status' => 'completed',
                ]);
            }
        }

        return redirect()->route('admin.appointments.index')->with('success', 'تم تحديث حالة الموعد بنجاح');
    }

    // ← دالة للتحقق من أن الطبيب يعمل في تاريخ معين
    private function isDoctorWorkingOnDate($doctorId, $date)
    {
        $doctor = Doctor::find($doctorId);
        if (!$doctor) {
            return false;
        }

        // إذا لم تكن أيام العمل محددة، نسمح بالحجز
        if (!$doctor->work_days) {
            return true;
        }

        // تحويل work_days من JSON إلى مصفوفة
        $workDays = json_decode($doctor->work_days, true);
        if (empty($workDays) || !is_array($workDays)) {
            return true;
        }

        // تحويل التاريخ إلى اسم اليوم بالإنجليزية
        $dayName = strtolower(date('l', strtotime($date))); // sunday, monday, etc.
        
        return isset($workDays[$dayName]) && $workDays[$dayName];
    }

    // ← دالة للتحقق من توفر الوقت (السلاوت)
    private function isSlotAvailable($doctorId, $requestedTime, $excludeAppointmentId = null)
    {
        $doctor = Doctor::find($doctorId);
        
        if (!$doctor || !$doctor->start_work_time || !$doctor->end_work_time) {
            return false;
        }

        // التحقق من أن الطبيب يعمل في هذا اليوم
        $requestedDate = $requestedTime->copy()->setTime(0, 0, 0);
        if (!$this->isDoctorWorkingOnDate($doctorId, $requestedDate->format('Y-m-d'))) {
            return false;
        }

        // إعدادات الطبيب
        $slotDuration = $doctor->slot_duration ?? 20;
        $bufferTime = $doctor->buffer_time ?? 5;
        
        $startTime = Carbon::parse($doctor->start_work_time);
        $endTime = Carbon::parse($doctor->end_work_time);
        $breakStart = $doctor->break_start ? Carbon::parse($doctor->break_start) : null;
        $breakEnd = $doctor->break_end ? Carbon::parse($doctor->break_end) : null;

        // تحديد التاريخ المطلوب
        $workStart = $startTime->copy()->setDate($requestedDate->year, $requestedDate->month, $requestedDate->day);
        $workEnd = $endTime->copy()->setDate($requestedDate->year, $requestedDate->month, $requestedDate->day);
        $breakStartToday = $breakStart ? $breakStart->copy()->setDate($requestedDate->year, $requestedDate->month, $requestedDate->day) : null;
        $breakEndToday = $breakEnd ? $breakEnd->copy()->setDate($requestedDate->year, $requestedDate->month, $requestedDate->day) : null;

        // التحقق من أن الوقت ضمن ساعات العمل
        if ($requestedTime < $workStart || $requestedTime >= $workEnd) {
            return false;
        }

        // التحقق من أن الوقت ضمن فترة الاستراحة
        if ($breakStartToday && $breakEndToday) {
            if ($requestedTime >= $breakStartToday && $requestedTime < $breakEndToday) {
                return false;
            }
        }

        // التحقق من عدم وجود موعد آخر في نفس الوقت
        $slotEnd = $requestedTime->copy()->addMinutes($slotDuration);

        $query = Appointment::where('doctor_id', $doctorId)
            ->whereDate('appointment_time', $requestedDate)
            ->where(function($q) use ($requestedTime, $slotEnd) {
                $q->whereBetween('appointment_time', [$requestedTime, $slotEnd])
                  ->orWhere(function($q2) use ($requestedTime, $slotEnd) {
                      $q2->where('appointment_time', '<=', $requestedTime)
                         ->where('appointment_time', '>', $requestedTime->copy()->subMinutes(30));
                  });
            })
            ->where('status', '!=', 'cancelled');

        // استبعاد الموعد الحالي عند التحديث
        if ($excludeAppointmentId) {
            $query->where('id', '!=', $excludeAppointmentId);
        }

        $conflictingAppointment = $query->first();

        return !$conflictingAppointment;
    }

    // ← دالة للحصول على الأوقات المتاحة لطبيب معين في تاريخ معين
    public function getAvailableSlots(Request $request)
    {
        try {
            $request->validate([
                'doctor_id' => 'required|exists:doctors,id',
                'date' => 'required|date',
            ]);

            $doctor = Doctor::find($request->doctor_id);
            $date = Carbon::parse($request->date);

            // التحقق من أن الطبيب يعمل في هذا اليوم
            if (!$this->isDoctorWorkingOnDate($request->doctor_id, $date->format('Y-m-d'))) {
                return response()->json(['slots' => [], 'message' => 'الطبيب لا يعمل في هذا اليوم']);
            }

            if (!$doctor || !$doctor->start_work_time || !$doctor->end_work_time) {
                return response()->json(['slots' => []]);
            }

            // إعدادات الطبيب
            $slotDuration = $doctor->slot_duration ?? 20;
            $bufferTime = $doctor->buffer_time ?? 5;
            $totalSlotTime = $slotDuration + $bufferTime;

            // تعيين أوقات العمل لهذا التاريخ
            $startTime = Carbon::parse($doctor->start_work_time)->setDate($date->year, $date->month, $date->day);
            $endTime = Carbon::parse($doctor->end_work_time)->setDate($date->year, $date->month, $date->day);
            $breakStart = $doctor->break_start ? Carbon::parse($doctor->break_start)->setDate($date->year, $date->month, $date->day) : null;
            $breakEnd = $doctor->break_end ? Carbon::parse($doctor->break_end)->setDate($date->year, $date->month, $date->day) : null;

            $availableSlots = [];
            $currentTime = $startTime->copy();

            // تحسين الشرط للسماح بحساب آخر سلاوت متاح
            while ($currentTime->copy()->addMinutes($slotDuration)->lte($endTime)) {
                $slotEnd = $currentTime->copy()->addMinutes($slotDuration);

                // التحقق من عدم تداخل مع فترة الاستراحة
                $inBreak = false;
                if ($breakStart && $breakEnd) {
                    if (($currentTime >= $breakStart && $currentTime < $breakEnd) ||
                        ($slotEnd > $breakStart && $slotEnd <= $breakEnd) ||
                        ($currentTime <= $breakStart && $slotEnd >= $breakEnd)) {
                        $inBreak = true;
                    }
                }

                if (!$inBreak) {
                    // التحقق من عدم وجود مواعيد متعارضة بشكل محسّن
                    $conflictingAppointment = Appointment::where('doctor_id', $doctor->id)
                        ->whereDate('appointment_time', $date)
                        ->where(function ($q) use ($currentTime, $slotEnd) {
                            $q->whereBetween('appointment_time', [$currentTime, $slotEnd->copy()->subSecond()])
                              ->orWhere(function ($q2) use ($currentTime) {
                                  $q2->where('appointment_time', '<', $currentTime->copy()->addMinutes(1))
                                     ->where('appointment_time', '>=', $currentTime->copy()->subMinutes(30));
                              });
                        })
                        ->where('status', '!=', 'cancelled')
                        ->exists();

                    if (!$conflictingAppointment) {
                        $availableSlots[] = [
                            'time' => $currentTime->format('H:i'),
                            'datetime' => $currentTime->format('Y-m-d H:i:s'),
                            'display' => $currentTime->format('g:i A') . ' - ' . $slotEnd->format('g:i A')
                        ];
                    }
                }

                $currentTime->addMinutes($totalSlotTime);
            }

            return response()->json(['slots' => $availableSlots]);

        } catch (\Exception $e) {
            \Log::error('Error in getAvailableSlots: ' . $e->getMessage());
            return response()->json(['slots' => [], 'error' => 'حدث خطأ أثناء جلب الأوقات المتاحة']);
        }
    }
}