@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-chart-bar"></i> التقارير والإحصائيات</h2>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع للوحة التحكم
                </a>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-file-invoice-dollar fa-3x text-primary mb-3"></i>
                            <h5 class="card-title">التقرير المالي</h5>
                            <p class="card-text text-muted">تحليل الإيرادات والمصروفات</p>
                            <a href="{{ route('admin.reports.financial') }}" class="btn btn-primary">
                                <i class="fas fa-eye"></i> عرض التقرير
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-user-md fa-3x text-success mb-3"></i>
                            <h5 class="card-title">أداء الأطباء</h5>
                            <p class="card-text text-muted">تحليل عدد المواعيد لكل طبيب</p>
                            <a href="{{ route('admin.reports.doctor-performance') }}" class="btn btn-success">
                                <i class="fas fa-eye"></i> عرض التقرير
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-procedures fa-3x text-info mb-3"></i>
                            <h5 class="card-title">تقرير الخدمات</h5>
                            <p class="card-text text-muted">تحليل الخدمات المقدمة</p>
                            <!-- إصلاح السطر المسبب للخطأ -->
                            <a href="/admin/reports/service-report" class="btn btn-info">
                                <i class="fas fa-eye"></i> عرض التقرير
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-user-injured fa-3x text-warning mb-3"></i>
                            <h5 class="card-title">تدفق المرضى</h5>
                            <p class="card-text text-muted">تحليل عدد المرضى الجدد</p>
                            <a href="{{ route('admin.reports.patient-flow') }}" class="btn btn-warning">
                                <i class="fas fa-eye"></i> عرض التقرير
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-chart-line fa-3x text-danger mb-3"></i>
                            <h5 class="card-title">تحليل الإيرادات</h5>
                            <p class="card-text text-muted">تحليل الإيرادات حسب الفترات</p>
                            <a href="{{ route('admin.reports.revenue-analysis') }}" class="btn btn-danger">
                                <i class="fas fa-eye"></i> عرض التقرير
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-user-friends fa-3x text-secondary mb-3"></i>
                            <h5 class="card-title">CRM المرضى</h5>
                            <p class="card-text text-muted">تحليل سلوك المرضى</p>
                            <a href="{{ route('admin.patient-crm.index') }}" class="btn btn-secondary">
                                <i class="fas fa-eye"></i> عرض التقرير
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection