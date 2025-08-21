<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;

class DoctorScheduleController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with('user')->get();
        return view('admin.doctors.schedule.index', compact('doctors'));
    }

    public function edit(Doctor $doctor)
    {
        return view('admin.doctors.schedule.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'start_work_time' => 'required|date_format:H:i',
            'end_work_time' => 'required|date_format:H:i|after:start_work_time',
            'break_start' => 'nullable|date_format:H:i',
            'break_end' => 'nullable|date_format:H:i|after:break_start',
            'slot_duration' => 'required|integer|min:5|max:120',
            'buffer_time' => 'required|integer|min:0|max:30',
            'work_days' => 'nullable|array',
            'work_days.*' => 'boolean',
        ], [
            'start_work_time.required' => 'وقت بدء العمل مطلوب',
            'end_work_time.required' => 'وقت إنهاء العمل مطلوب',
            'end_work_time.after' => 'وقت إنهاء العمل يجب أن يكون بعد وقت البدء',
            'slot_duration.required' => 'مدة الكشف مطلوبة',
            'slot_duration.min' => 'مدة الكشف يجب أن تكون على الأقل 5 دقائق',
            'slot_duration.max' => 'مدة الكشف يجب ألا تتجاوز 120 دقيقة',
        ]);

        // التحقق من أن فترة الاستراحة داخل ساعات العمل
        if ($request->break_start && $request->break_end) {
            $breakStart = strtotime($request->break_start);
            $breakEnd = strtotime($request->break_end);
            $workStart = strtotime($request->start_work_time);
            $workEnd = strtotime($request->end_work_time);

            if ($breakStart < $workStart || $breakEnd > $workEnd) {
                return back()->withErrors(['break_time' => 'فترة الاستراحة يجب أن تكون داخل ساعات العمل'])->withInput();
            }
        }

        // تحضير أيام العمل
        $workDays = [];
        $days = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        foreach ($days as $day) {
            $workDays[$day] = isset($request->work_days[$day]) && $request->work_days[$day] == 1;
        }

        $doctor->update($request->only([
            'start_work_time',
            'end_work_time',
            'break_start',
            'break_end',
            'slot_duration',
            'buffer_time',
        ]) + [
            'work_days' => json_encode($workDays),
        ]);

        return redirect()->route('admin.doctors.schedule.index')->with('success', 'تم تحديث جدول الطبيب بنجاح');
    }
}