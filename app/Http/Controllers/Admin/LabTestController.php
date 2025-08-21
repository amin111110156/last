<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LabTest;
use App\Models\LabTestFile;
use App\Models\Appointment;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class LabTestController extends Controller
{
    public function index()
    {
        $labTests = LabTest::with(['appointment.patient.user', 'appointment.doctor.user', 'appointment.service'])->get();
        return view('admin.lab-tests.index', compact('labTests'));
    }

    public function create()
    {
        $appointments = Appointment::with(['patient.user', 'doctor.user', 'service'])->get();
        return view('admin.lab-tests.create', compact('appointments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'test_type' => 'required|in:lab,xray,mri,ct_scan,ultrasound',
            'test_name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $labTest = LabTest::create([
            'appointment_id' => $request->appointment_id,
            'test_type' => $request->test_type,
            'test_name' => $request->test_name,
            'description' => $request->description,
            'status' => 'requested',
            'requested_by' => auth()->id(),
            'requested_at' => now(),
        ]);

        return redirect()->route('admin.lab-tests.show', $labTest)->with('success', 'تم إنشاء طلب التحليل بنجاح. يمكنك الآن رفع الملفات.');
    }
    
    public function show(LabTest $labTest)
    {
        $labTest->load(['appointment.patient.user', 'appointment.doctor.user', 'appointment.service', 'files', 'requestedBy', 'performedBy']);
        return view('admin.lab-tests.show', compact('labTest'));
    }

    public function edit(LabTest $labTest)
    {
        $appointments = Appointment::with(['patient.user', 'doctor.user', 'service'])->get();
        $labTest->load('files');
        return view('admin.lab-tests.edit', compact('labTest', 'appointments'));
    }

    public function update(Request $request, LabTest $labTest)
    {
        // الكود الآن سيعمل بشكل طبيعي بعد إزالة السطر التشخيصي
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'test_type' => 'required|in:lab,xray,mri,ct_scan,ultrasound',
            'test_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:requested,in_progress,completed,cancelled',
            'result' => 'nullable|string',
            'result_files'   => 'nullable|array',
            'result_files.*' => 'file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ]);

        // تحديث البيانات الأساسية للتحليل
        $labTest->update($request->except('result_files'));

        // رفع الملفات الجديدة إذا وجدت
        if ($request->hasFile('result_files')) {
            foreach ($request->file('result_files') as $file) {
                $filePath = $file->store('lab-results', 'public');
                $labTest->files()->create([
                    'file_path'     => $filePath,
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('admin.lab-tests.show', $labTest)->with('success', 'تم تحديث طلب التحليل بنجاح');
    }

    public function destroy(LabTest $labTest)
    {
        // الكود الآن سيعمل بشكل طبيعي بعد إزالة السطر التشخيصي
        foreach ($labTest->files as $file) {
            Storage::disk('public')->delete($file->file_path);
        }
        $labTest->delete();
        return redirect()->route('admin.lab-tests.index')->with('success', 'تم حذف طلب التحليل وكل ملفاته بنجاح');
    }

    public function uploadResult(Request $request, LabTest $labTest)
    {
        $request->validate([
            'result_files'   => 'nullable|array',
            'result_files.*' => 'file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
            'result'         => 'nullable|string',
        ]);

        if ($request->hasFile('result_files')) {
            foreach ($request->file('result_files') as $file) {
                $filePath = $file->store('lab-results', 'public');
                $labTest->files()->create([
                    'file_path'     => $filePath,
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }
        }

        if ($request->filled('result')) {
            $labTest->update(['result' => $request->result]);
        }

        if ($labTest->status !== 'completed') {
            $labTest->update([
                'status'       => 'completed',
                'completed_at' => now(),
                'performed_by' => auth()->id()
            ]);
        }
        
        $labTest->refresh();

        return back()->with('success', 'تم رفع النتائج بنجاح');
    }

    public function destroyFile(LabTestFile $file)
    {
        Storage::disk('public')->delete($file->file_path);
        $file->delete();
        return back()->with('success', 'تم حذف الملف بنجاح');
    }
}
