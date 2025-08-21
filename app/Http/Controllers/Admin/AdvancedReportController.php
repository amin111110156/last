<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Payment;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdvancedReportController extends Controller
{
    /**
     * تحليل تدفق المرضى شهريًا
     */
    public function patientFlow(Request $request)
    {
        $startDate = $this->parseDate($request->get('start_date'), Carbon::now()->subMonth());
        $endDate = $this->parseDate($request->get('end_date'), Carbon::now());

        if ($startDate->gt($endDate)) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $monthlyPatients = Patient::whereBetween('created_at', [$startDate, $endDate])
            ->select([
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw('COUNT(*) as count')
            ])
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $monthlyAppointments = Appointment::whereBetween('appointment_time', [$startDate, $endDate])
            ->select([
                DB::raw("DATE_FORMAT(appointment_time, '%Y-%m') as month"),
                DB::raw('COUNT(*) as count')
            ])
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.reports.patient_flow', compact(
            'monthlyPatients',
            'monthlyAppointments',
            'startDate',
            'endDate'
        ));
    }

    /**
     * تحليل الإيرادات الشهرية
     */
    public function revenueAnalysis(Request $request)
    {
        $startDefault = Carbon::now()->startOfYear();
        $endDefault = Carbon::now()->endOfYear();

        $startDate = $this->parseDate($request->get('start_date'), $startDefault);
        $endDate = $this->parseDate($request->get('end_date'), $endDefault);

        if ($startDate->gt($endDate)) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $monthlyRevenue = Payment::whereBetween('created_at', [$startDate, $endDate])
            ->select([
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(amount) as total')
            ])
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();

        return view('admin.reports.revenue_analysis', compact(
            'monthlyRevenue',
            'startDate',
            'endDate'
        ));
    }

    /**
     * تحليل حمل عمل الأطباء
     */
    public function doctorWorkload(Request $request)
    {
        $startDefault = Carbon::now()->startOfMonth();
        $endDefault = Carbon::now()->endOfMonth();

        $startDate = $this->parseDate($request->get('start_date'), $startDefault);
        $endDate = $this->parseDate($request->get('end_date'), $endDefault);

        if ($startDate->gt($endDate)) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $doctors = Doctor::with(['user'])
            ->withCount(['appointments' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('appointment_time', [$startDate, $endDate]);
            }])
            ->orderBy('appointments_count', 'desc')
            ->limit(10)
            ->get();

        return view('admin.reports.doctor_workload', compact(
            'doctors',
            'startDate',
            'endDate'
        ));
    }

    /**
     * دالة مساعدة لتحويل النص إلى كائن Carbon
     *
     * @param string|null $date
     * @param Carbon $default
     * @return Carbon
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