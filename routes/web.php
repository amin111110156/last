<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\PrescriptionController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\AdvancedReportController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\NotificationSettingController;
use App\Http\Controllers\Admin\LabTestController;
use App\Http\Controllers\Admin\TeleconsultationController;
use App\Http\Controllers\Admin\PharmacyController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\PatientCRMController;
use App\Http\Controllers\Admin\DoctorScheduleController;

// ======================= تغيير اللغة =======================
Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'ar'])) {
        session(['locale' => $locale]);
    }
    return redirect()->route('login', ['locale' => $locale]);
})->name('change.lang');

// ======================= روتات المصادقة =======================
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// ======================= الصفحة الرئيسية =======================
Route::get('/', function () {
    $locale = session('locale', config('app.fallback_locale', 'en'));
    if (auth()->check()) {
        switch (auth()->user()->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'doctor':
                return redirect()->route('doctor.dashboard');
            case 'receptionist':
                return redirect()->route('receptionist.dashboard');
            case 'patient':
                return redirect()->route('patient.dashboard');
            default:
                return redirect()->route('login', ['locale' => $locale]);
        }
    }
    return redirect()->route('login', ['locale' => $locale]);
})->name('home');

// ======================= Admin Routes =======================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {




    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ================= Users =================
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // ================= Patients =================
    Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
    Route::get('/patients/create', [PatientController::class, 'create'])->name('patients.create');
    Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');
    Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('patients.show');
    Route::get('/patients/{patient}/edit', [PatientController::class, 'edit'])->name('patients.edit');
    Route::put('/patients/{patient}', [PatientController::class, 'update'])->name('patients.update');
    Route::delete('/patients/{patient}', [PatientController::class, 'destroy'])->name('patients.destroy');

    // ================= Doctors =================
    Route::prefix('doctors')->name('doctors.')->group(function () {
        Route::get('/', [DoctorController::class, 'index'])->name('index');
        Route::get('/create', [DoctorController::class, 'create'])->name('create');
        Route::post('/', [DoctorController::class, 'store'])->name('store');
        Route::get('/{doctor}', [DoctorController::class, 'show'])->name('show');
        Route::get('/{doctor}/edit', [DoctorController::class, 'edit'])->name('edit');
        Route::put('/{doctor}', [DoctorController::class, 'update'])->name('update');
        Route::delete('/{doctor}', [DoctorController::class, 'destroy'])->name('destroy');
        
//  Route مؤقت للاختبار
             Route::get('/test-schedule', function () {
          return 'Routes are working!';
             })->name('admin.test-schedule');




        // ================= Doctor Schedule =================
        Route::get('doctors/schedule', [DoctorScheduleController::class, 'index'])->name('schedule.index');
        Route::get('/doctors/{doctor}/schedule/edit', [DoctorScheduleController::class, 'edit'])->name('schedule.edit');
        Route::put('/doctors/{doctor}/schedule', [DoctorScheduleController::class, 'update'])->name('schedule.update');
    });

    // ================= Services =================
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');
    Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');





// ================= Appointments =================
Route::prefix('appointments')->name('appointments.')->group(function () {
    // Routes خاصة بالسلاوتس والأكشنات الإضافية
    Route::get('/available-slots', [AppointmentController::class, 'getAvailableSlots'])->name('available-slots');
    
    // Routes جديدة للمواعيد القادمة ومواعيد المراجعة
    Route::get('/upcoming', [AppointmentController::class, 'upcoming'])->name('upcoming');
    Route::get('/followups', [AppointmentController::class, 'followups'])->name('followups');

    // CRUD الأساسي
    Route::get('/', [AppointmentController::class, 'index'])->name('index');
    Route::get('/create', [AppointmentController::class, 'create'])->name('create');
    Route::post('/', [AppointmentController::class, 'store'])->name('store');

    // Routes على مستوى Appointment محدد
    Route::get('/{appointment}/manage', [AppointmentController::class, 'manage'])->name('manage');
    Route::put('/{appointment}/update-status', [AppointmentController::class, 'updateStatus'])->name('update-status');
    Route::get('/{appointment}', [AppointmentController::class, 'show'])->name('show');
    Route::get('/{appointment}/edit', [AppointmentController::class, 'edit'])->name('edit');
    Route::put('/{appointment}', [AppointmentController::class, 'update'])->name('update');
    Route::delete('/{appointment}', [AppointmentController::class, 'destroy'])->name('destroy');
});




   // ================= Prescriptions =================
    Route::get('/prescriptions', [PrescriptionController::class, 'index'])->name('prescriptions.index');
    Route::get('/prescriptions/create', [PrescriptionController::class, 'create'])->name('prescriptions.create');
    Route::post('/prescriptions', [PrescriptionController::class, 'store'])->name('prescriptions.store');
    Route::get('/prescriptions/{prescription}', [PrescriptionController::class, 'show'])->name('prescriptions.show');
    Route::get('/prescriptions/{prescription}/edit', [PrescriptionController::class, 'edit'])->name('prescriptions.edit');
    Route::put('/prescriptions/{prescription}', [PrescriptionController::class, 'update'])->name('prescriptions.update');
    Route::delete('/prescriptions/{prescription}', [PrescriptionController::class, 'destroy'])->name('prescriptions.destroy');

    // ✅ إضافة روت الطباعة
    Route::get('/prescriptions/{prescription}/print', [PrescriptionController::class, 'print'])->name('prescriptions.print');

    Route::post('/prescriptions/{prescription}/medications', [PrescriptionController::class, 'storeMedication'])->name('prescriptions.medications.store');
    Route::delete('/prescriptions/{prescription}/medications/{medication}', [PrescriptionController::class, 'destroyMedication'])->name('prescriptions.medications.destroy');

    // ================= Invoices =================
    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
    Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
    Route::get('/invoices/{invoice}/edit', [InvoiceController::class, 'edit'])->name('invoices.edit');
    Route::put('/invoices/{invoice}', [InvoiceController::class, 'update'])->name('invoices.update');
    Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy'])->name('invoices.destroy');

    // ================= Payments =================
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::get('/payments/{payment}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
    Route::put('/payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
    Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');

    // ================= Lab Tests =================
    Route::prefix('lab-tests')->name('lab-tests.')->group(function () {
        Route::get('/', [LabTestController::class, 'index'])->name('index');
        Route::get('/create', [LabTestController::class, 'create'])->name('create');
        Route::post('/', [LabTestController::class, 'store'])->name('store');
        Route::get('/{labTest}', [LabTestController::class, 'show'])->name('show');
        Route::get('/{labTest}/edit', [LabTestController::class, 'edit'])->name('edit');
        Route::put('/{labTest}', [LabTestController::class, 'update'])->name('update');
        Route::delete('/{labTest}', [LabTestController::class, 'destroy'])->name('destroy');
        Route::post('/{labTest}/upload-result', [LabTestController::class, 'uploadResult'])->name('uploadResult');
        Route::delete('/files/{file}', [LabTestController::class, 'destroyFile'])->name('files.destroy');
    });

    // ================= Teleconsultations =================
    Route::get('/teleconsultations', [TeleconsultationController::class, 'index'])->name('teleconsultations.index');
    Route::get('/teleconsultations/create', [TeleconsultationController::class, 'create'])->name('teleconsultations.create');
    Route::post('/teleconsultations', [TeleconsultationController::class, 'store'])->name('teleconsultations.store');
    Route::get('/teleconsultations/{teleconsultation}', [TeleconsultationController::class, 'show'])->name('teleconsultations.show');
    Route::get('/teleconsultations/{teleconsultation}/edit', [TeleconsultationController::class, 'edit'])->name('teleconsultations.edit');
    Route::put('/teleconsultations/{teleconsultation}', [TeleconsultationController::class, 'update'])->name('teleconsultations.update');
    Route::delete('/teleconsultations/{teleconsultation}', [TeleconsultationController::class, 'destroy'])->name('teleconsultations.destroy');
    Route::post('/teleconsultations/{teleconsultation}/start', [TeleconsultationController::class, 'startConsultation'])->name('teleconsultations.start');
    Route::post('/teleconsultations/{teleconsultation}/end', [TeleconsultationController::class, 'endConsultation'])->name('teleconsultations.end');






    // ================= Pharmacy =================
// ================= Pharmacy =================
Route::prefix('pharmacy')->name('pharmacy.')->group(function () {

    // إدارة الصيدليات
    Route::get('/pharmacies', [PharmacyController::class, 'pharmacies'])->name('pharmacies');
    Route::get('/pharmacies/create', [PharmacyController::class, 'createPharmacy'])->name('pharmacies.create');
    Route::post('/pharmacies', [PharmacyController::class, 'storePharmacy'])->name('pharmacies.store');
    Route::get('/pharmacies/{pharmacy}', [PharmacyController::class, 'showPharmacy'])->name('pharmacies.show');
    Route::get('/pharmacies/{pharmacy}/edit', [PharmacyController::class, 'editPharmacy'])->name('pharmacies.edit');
    Route::put('/pharmacies/{pharmacy}', [PharmacyController::class, 'updatePharmacy'])->name('pharmacies.update');
    Route::delete('/pharmacies/{pharmacy}', [PharmacyController::class, 'destroyPharmacy'])->name('pharmacies.destroy');

    // الأدوية
    Route::get('/{pharmacy}/medications', [PharmacyController::class, 'medications'])->name('medications');
    Route::get('/{pharmacy}/medications/create', [PharmacyController::class, 'createMedication'])->name('medications.create');
    Route::post('/{pharmacy}/medications', [PharmacyController::class, 'storeMedication'])->name('medications.store');
    Route::get('/{pharmacy}/medications/{medication}', [PharmacyController::class, 'showMedication'])->name('medications.show');
    Route::get('/{pharmacy}/medications/{medication}/edit', [PharmacyController::class, 'editMedication'])->name('medications.edit');
    Route::put('/{pharmacy}/medications/{medication}', [PharmacyController::class, 'updateMedication'])->name('medications.update');
    Route::delete('/{pharmacy}/medications/{medication}', [PharmacyController::class, 'destroyMedication'])->name('medications.destroy');

    // المبيعات
    Route::get('/{pharmacy}/sales', [PharmacyController::class, 'sales'])->name('sales');
    Route::get('/{pharmacy}/sales/create', [PharmacyController::class, 'createSale'])->name('sales.create');
    Route::post('/{pharmacy}/sales', [PharmacyController::class, 'storeSale'])->name('sales.store');
    Route::get('/{pharmacy}/sales/{sale}', [PharmacyController::class, 'showSale'])->name('sales.show');
    Route::get('/{pharmacy}/sales/{sale}/edit', [PharmacyController::class, 'editSale'])->name('sales.edit'); // ✅ الاسم الآن صحيح
    Route::put('/{pharmacy}/sales/{sale}', [PharmacyController::class, 'updateSale'])->name('sales.update');
    Route::delete('/{pharmacy}/sales/{sale}', [PharmacyController::class, 'destroySale'])->name('sales.destroy');
    Route::post('/{pharmacy}/sales/{sale}/pay', [PharmacyController::class, 'paySale'])->name('sales.pay');
});

    // ================= Employees =================
    Route::prefix('employees')->name('employees.')->group(function () {
        Route::get('/', [EmployeeController::class, 'index'])->name('index');
        Route::get('/create', [EmployeeController::class, 'create'])->name('create');
        Route::post('/', [EmployeeController::class, 'store'])->name('store');
        Route::get('/{employee}', [EmployeeController::class, 'show'])->name('show');
        Route::get('/{employee}/edit', [EmployeeController::class, 'edit'])->name('edit');
        Route::put('/{employee}', [EmployeeController::class, 'update'])->name('update');
        Route::delete('/{employee}', [EmployeeController::class, 'destroy'])->name('destroy');

        Route::get('/{employee}/attendance', [EmployeeController::class, 'attendance'])->name('attendance');
        Route::get('/{employee}/attendance/{attendance}/edit', [EmployeeController::class, 'editAttendance'])->name('attendance.edit');
        Route::put('/{employee}/attendance/{attendance}', [EmployeeController::class, 'updateAttendance'])->name('attendance.update');
        Route::delete('/{employee}/attendance/{attendance}', [EmployeeController::class, 'destroyAttendance'])->name('attendance.destroy');
        Route::post('/{employee}/check-in', [EmployeeController::class, 'checkIn'])->name('checkIn');
        Route::post('/{employee}/check-out', [EmployeeController::class, 'checkOut'])->name('checkOut');
        Route::post('/{employee}/record-attendance', [EmployeeController::class, 'recordAttendance'])->name('recordAttendance');

        Route::get('/{employee}/leaves', [EmployeeController::class, 'leaves'])->name('leaves');
        Route::post('/{employee}/leaves', [EmployeeController::class, 'storeLeave'])->name('storeLeave');
        Route::post('/leaves/{leave}/approve', [EmployeeController::class, 'approveLeave'])->name('approveLeave');
        Route::post('/leaves/{leave}/reject', [EmployeeController::class, 'rejectLeave'])->name('rejectLeave');

        Route::get('/{employee}/salaries', [EmployeeController::class, 'salaries'])->name('salaries');
        Route::post('/{employee}/salaries', [EmployeeController::class, 'storeSalary'])->name('storeSalary');
        Route::post('/salaries/{salary}/pay', [EmployeeController::class, 'paySalary'])->name('paySalary');
    });

    // ================= Patient CRM =================
Route::prefix('patient-crm')->name('patient-crm.')->group(function () {
    Route::get('/', [PatientCRMController::class, 'index'])->name('index');
    Route::get('/{patient}', [PatientCRMController::class, 'show'])->name('show');
    
    // route لعرض نموذج التعديل (GET)
    Route::get('/{patient}/edit-profile', [PatientCRMController::class, 'editProfile'])->name('editProfile');
    
    // route لحفظ التعديلات (POST)
    Route::post('/{patient}/update-profile', [PatientCRMController::class, 'updateProfile'])->name('updateProfile');

    Route::get('/{patient}/reminders', [PatientCRMController::class, 'getReminders'])->name('reminders');
    Route::post('/{patient}/reminders', [PatientCRMController::class, 'storeReminder'])->name('storeReminder');
    Route::post('/reminders/{reminder}/sent', [PatientCRMController::class, 'markReminderAsSent'])->name('markReminderAsSent');

    Route::get('/{patient}/feedback', [PatientCRMController::class, 'getFeedback'])->name('feedback');
    Route::post('/{patient}/feedback', [PatientCRMController::class, 'storeFeedback'])->name('storeFeedback');
    Route::post('/feedback/{feedback}/approve', [PatientCRMController::class, 'approveFeedback'])->name('approveFeedback');
    Route::post('/feedback/{feedback}/reject', [PatientCRMController::class, 'rejectFeedback'])->name('rejectFeedback');

    Route::get('/statistics', [PatientCRMController::class, 'statistics'])->name('statistics');
    Route::get('/reports', [PatientCRMController::class, 'reports'])->name('reports');
});

    // ================= Reports =================
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/financial', [ReportController::class, 'financial'])->name('financial');
        Route::get('/doctor-performance', [ReportController::class, 'doctorPerformance'])->name('doctor-performance');
        Route::get('/service-report', [ReportController::class, 'serviceReport'])->name('service-report');
        
        // ================= Advanced Reports =================
        Route::get('/patient-flow', [AdvancedReportController::class, 'patientFlow'])->name('patient-flow');
        Route::get('/revenue-analysis', [AdvancedReportController::class, 'revenueAnalysis'])->name('revenue-analysis');
        Route::get('/doctor-workload', [AdvancedReportController::class, 'doctorWorkload'])->name('doctor-workload');
    });

    // ================= Exports =================
    Route::prefix('export')->name('export.')->group(function () {
        Route::post('/appointments', [ExportController::class, 'exportAppointments'])->name('appointments');
        Route::post('/financial', [ExportController::class, 'exportFinancial'])->name('financial');
    });

    // ================= Notifications =================
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    Route::get('/notifications/settings', [NotificationSettingController::class, 'index'])->name('notifications.settings');
    Route::put('/notifications/settings', [NotificationSettingController::class, 'update'])->name('notifications.settings.update');
});

// ======================= Doctor Routes =======================
Route::middleware(['auth', 'role:doctor'])->group(function () {
    Route::get('/doctor/dashboard', function () {
        return view('doctor.dashboard');
    })->name('doctor.dashboard');
});

// ======================= Receptionist Routes =======================
Route::middleware(['auth', 'role:receptionist'])->group(function () {
    Route::get('/receptionist/dashboard', function () {
        return view('receptionist.dashboard');
    })->name('receptionist.dashboard');
});

// ======================= Patient Routes =======================
Route::middleware(['auth', 'role:patient'])->group(function () {
    Route::get('/patient/dashboard', function () {
        return view('patient.dashboard');
    })->name('patient.dashboard');
});