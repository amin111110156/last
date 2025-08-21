<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Appointment;
use App\Models\Payment;
use App\Models\Invoice;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * عرض صفحة التقارير
     */
    public function index()
    {
        return view('admin.reports.index');
    }

    /**
     * تقرير مالي شهري
     */
    public function financial(Request $request)
    {
        $startDate = $this->parseDate($request->get('start_date'), Carbon::now()->startOfMonth());
        $endDate = $this->parseDate($request->get('end_date'), Carbon::now()->endOfMonth());

        if ($startDate->gt($endDate)) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $payments = Payment::whereBetween('created_at', [$startDate, $endDate])->get();
        $invoices = Invoice::whereBetween('created_at', [$startDate, $endDate])->get();

        $totalRevenue = $payments->sum('amount');
        $totalInvoices = $invoices->sum('total_amount');
        $totalDiscounts = $invoices->sum('discount');
        $totalTaxes = $invoices->sum('tax');

        return view('admin.reports.financial', compact(
            'payments',
            'invoices',
            'totalRevenue',
            'totalInvoices',
            'totalDiscounts',
            'totalTaxes',
            'startDate',
            'endDate'
        ));
    }

    /**
     * أداء الأطباء
     */
    public function doctorPerformance(Request $request)
    {
        $startDate = $this->parseDate($request->get('start_date'), Carbon::now()->startOfMonth());
        $endDate = $this->parseDate($request->get('end_date'), Carbon::now()->endOfMonth());

        if ($startDate->gt($endDate)) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $doctors = \App\Models\Doctor::withCount(['appointments' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('appointment_time', [$startDate, $endDate]);
            }])
            ->with(['user'])
            ->orderBy('appointments_count', 'desc')
            ->get();

        return view('admin.reports.doctor_performance', compact('doctors', 'startDate', 'endDate'));
    }

    /**
     * تقرير الخدمات: عدد المواعيد والإيرادات
     */
    public function serviceReport(Request $request)
    {
        $startDate = $this->parseDate($request->get('start_date'), Carbon::now()->startOfMonth());
        $endDate = $this->parseDate($request->get('end_date'), Carbon::now()->endOfMonth());

        if ($startDate->gt($endDate)) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $services = Service::withCount(['appointments as appointment_count' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('appointment_time', [$startDate, $endDate]);
            }])
            ->get()
            ->map(function ($service) use ($startDate, $endDate) {
                // ✅ التصحيح: حساب الإيرادات بشكل صحيح
                $appointments = Appointment::where('service_id', $service->id)
                    ->whereBetween('appointment_time', [$startDate, $endDate])
                    ->pluck('id');

                $invoiceIds = Invoice::whereIn('appointment_id', $appointments)->pluck('id');

                $service->revenue = Payment::whereIn('invoice_id', $invoiceIds)->sum('amount');

                return $service;
            })
            ->sortByDesc('revenue')
            ->values();

        return view('admin.reports.service_report', compact('services', 'startDate', 'endDate'));
    }

    /**
     * تقرير تدفق المرضى
     */
    public function patientFlow(Request $request)
    {
        $startDate = $this->parseDate($request->get('start_date'), Carbon::now()->startOfMonth());
        $endDate = $this->parseDate($request->get('end_date'), Carbon::now()->endOfMonth());

        if ($startDate->gt($endDate)) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        // عدد المرضى الجدد شهرياً
        $newPatients = \App\Models\Patient::whereBetween('created_at', [$startDate, $endDate])
            ->get()
            ->groupBy(function($patient) {
                return Carbon::parse($patient->created_at)->format('Y-m');
            })
            ->map->count();

        // عدد المواعيد شهرياً
        $appointments = Appointment::whereBetween('appointment_time', [$startDate, $endDate])
            ->get()
            ->groupBy(function($appointment) {
                return Carbon::parse($appointment->appointment_time)->format('Y-m');
            })
            ->map->count();

        return view('admin.reports.patient_flow', compact('newPatients', 'appointments', 'startDate', 'endDate'));
    }

    /**
     * تحليل الإيرادات
     */
    public function revenueAnalysis(Request $request)
    {
        $year = $request->get('year', Carbon::now()->year);

        // الإيرادات الشهرية
        $monthlyRevenue = [];
        for ($month = 1; $month <= 12; $month++) {
            $startDate = Carbon::create($year, $month, 1)->startOfMonth();
            $endDate = Carbon::create($year, $month, 1)->endOfMonth();
            
            $revenue = Payment::whereBetween('created_at', [$startDate, $endDate])->sum('amount');
            $monthlyRevenue[$month] = $revenue;
        }

        // أفضل الخدمات من حيث الإيرادات
        $topServices = Service::withCount(['appointments as total_appointments'])
            ->withSum(['appointments as total_revenue' => function ($query) use ($year) {
                $query->join('invoices', 'appointments.id', '=', 'invoices.appointment_id')
                      ->join('payments', 'invoices.id', '=', 'payments.invoice_id')
                      ->whereYear('appointments.appointment_time', $year);
            }], 'payments.amount')
            ->orderBy('total_revenue_sum', 'desc')
            ->limit(10)
            ->get();

        return view('admin.reports.revenue_analysis', compact('monthlyRevenue', 'topServices', 'year'));
    }

    /**
     * تقرير الخدمات الشامل
     */
    public function serviceReportDetailed(Request $request)
    {
        $startDate = $this->parseDate($request->get('start_date'), Carbon::now()->startOfMonth());
        $endDate = $this->parseDate($request->get('end_date'), Carbon::now()->endOfMonth());

        if ($startDate->gt($endDate)) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $services = Service::with(['appointments' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('appointment_time', [$startDate, $endDate]);
            }])
            ->withCount(['appointments as total_appointments'])
            ->get();

        return view('admin.reports.service_report_detailed', compact('services', 'startDate', 'endDate'));
    }

    /**
     * أداء الأطباء المفصل
     */
    public function doctorWorkload(Request $request)
    {
        $startDate = $this->parseDate($request->get('start_date'), Carbon::now()->startOfMonth());
        $endDate = $this->parseDate($request->get('end_date'), Carbon::now()->endOfMonth());

        if ($startDate->gt($endDate)) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $doctors = \App\Models\Doctor::with(['appointments' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('appointment_time', [$startDate, $endDate]);
            }])
            ->withCount(['appointments as total_appointments'])
            ->withSum(['appointments as total_revenue' => function ($query) use ($startDate, $endDate) {
                $query->join('invoices', 'appointments.id', '=', 'invoices.appointment_id')
                      ->join('payments', 'invoices.id', '=', 'payments.invoice_id')
                      ->whereBetween('appointments.appointment_time', [$startDate, $endDate]);
            }], 'payments.amount')
            ->orderBy('total_appointments_count', 'desc')
            ->get();

        return view('admin.reports.doctor_workload', compact('doctors', 'startDate', 'endDate'));
    }

    /**
     * دالة مساعدة: تحويل نص التاريخ إلى كائن Carbon
     */
    private function parseDate($date, Carbon $default)
    {
        try {
            return $date ? Carbon::parse($date) : $default;
        } catch (\Exception $e) {
            return $default;
        }
    }
}