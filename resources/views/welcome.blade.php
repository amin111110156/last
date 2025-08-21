@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="text-center mb-5">
                <h1 class="display-4 fw-bold mb-3">
                    <i class="fas fa-clinic-medical text-primary"></i> 
                    نظام إدارة العيادة الطبية
                </h1>
                <p class="lead text-muted">
                    حل شامل لإدارة العيادات الطبية بكفاءة واحترافية
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-primary">
                        <div class="card-body text-center">
                            <i class="fas fa-calendar-check fa-3x text-primary mb-3"></i>
                            <h5 class="card-title">حجز المواعيد</h5>
                            <p class="card-text">
                                نظام حجز مواعيد إلكتروني متطور مع إشعارات تلقائية
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-success">
                        <div class="card-body text-center">
                            <i class="fas fa-prescription fa-3x text-success mb-3"></i>
                            <h5 class="card-title">الروشتات الطبية</h5>
                            <p class="card-text">
                                إنشاء وطباعة الروشتات الطبية بتصميم احترافي
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-info">
                        <div class="card-body text-center">
                            <i class="fas fa-file-invoice-dollar fa-3x text-info mb-3"></i>
                            <h5 class="card-title">الفوترة والمدفوعات</h5>
                            <p class="card-text">
                                نظام فوترة تلقائي مع تتبع المدفوعات والديون
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-warning">
                        <div class="card-body text-center">
                            <i class="fas fa-flask fa-3x text-warning mb-3"></i>
                            <h5 class="card-title">التحاليل والأشعة</h5>
                            <p class="card-text">
                                إدارة طلبات التحاليل والأشعة مع تتبع النتائج
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-danger">
                        <div class="card-body text-center">
                            <i class="fas fa-video fa-3x text-danger mb-3"></i>
                            <h5 class="card-title">الاستشارات عن بُعد</h5>
                            <p class="card-text">
                                نظام استشارات طبية عن بُعد مع مكالمات فيديو
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-secondary">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-3x text-secondary mb-3"></i>
                            <h5 class="card-title">إدارة المرضى</h5>
                            <p class="card-text">
                                ملفات مرضى متكاملة مع تاريخ طبي وسجل زيارات
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                @auth
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-tachometer-alt"></i> الذهاب إلى لوحة التحكم
                    </a>
                @else
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-success btn-lg">
                            <i class="fas fa-user-plus"></i> التسجيل كمريض جديد
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection