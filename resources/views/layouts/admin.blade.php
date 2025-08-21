<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'نظام إدارة العيادات الذكي - سمارت كلينك')</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            height: 100vh;
            position: fixed;
            overflow-y: auto;
            background-color: #ffffff;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .main-content {
            margin-right: 250px;
            padding: 20px;
        }
        .nav-link.active {
            background-color: #0d6efd;
            color: white !important;
        }

        .navbar-custom-gradient {
            background: linear-gradient(to left, #00c6ff, #563d7c) !important;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                height: auto;
            }
            .main-content {
                margin-right: 0;
            }
        }
    </style>
    
    @yield('styles')
</head>
<body>
    <div class="min-h-screen bg-gray-100">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark navbar-custom-gradient">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <i class="fas fa-stethoscope"></i> نظام إدارة العيادات الذكي - سمارت كلينك
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" 
                               href="{{ route('home') }}">
                                <i class="fas fa-home"></i> الرئيسية
                            </a>
                        </li>
                    </ul>
                    <ul class="navbar-nav">
                        @auth
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user"></i> {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('logout', ['locale' => app()->getLocale()]) }}" 
                                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                                        </a>
                                        <form id="logout-form" action="{{ route('logout', ['locale' => app()->getLocale()]) }}" method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login', ['locale' => app()->getLocale()]) }}">
                                    <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register', ['locale' => app()->getLocale()]) }}">
                                    <i class="fas fa-user-plus"></i> التسجيل
                                </a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
                    <div class="position-sticky pt-3">
                        <ul class="nav flex-column">
                            @if(Route::has('admin.dashboard'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
                                   href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-tachometer-alt"></i> لوحة التحكم
                                </a>
                            </li>
                            @endif

                            @if(Route::has('admin.users.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" 
                                   href="{{ route('admin.users.index') }}">
                                    <i class="fas fa-users"></i> إدارة المستخدمين
                                </a>
                            </li>
                            @endif

                            @if(Route::has('admin.patients.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.patients.*') ? 'active' : '' }}" 
                                   href="{{ route('admin.patients.index') }}">
                                    <i class="fas fa-user-injured"></i> إدارة المرضى
                                </a>
                            </li>
                            @endif

                            @if(Route::has('admin.doctors.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}" 
                                   href="{{ route('admin.doctors.index') }}">
                                    <i class="fas fa-user-md"></i> إدارة الأطباء
                                </a>
                            </li>
                            @endif

                            @if(Route::has('admin.services.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}" 
                                   href="{{ route('admin.services.index') }}">
                                    <i class="fas fa-procedures"></i> إدارة الخدمات
                                </a>
                            </li>
                            @endif

                            @if(Route::has('admin.appointments.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}" 
                                   href="{{ route('admin.appointments.index') }}">
                                    <i class="fas fa-calendar-check"></i> إدارة المواعيد
                                </a>
                            </li>
                            @endif

                            @if(Route::has('admin.prescriptions.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.prescriptions.*') ? 'active' : '' }}" 
                                   href="{{ route('admin.prescriptions.index') }}">
                                    <i class="fas fa-prescription"></i> إدارة الروشتات
                                </a>
                            </li>
                            @endif

                            @if(Route::has('admin.invoices.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}" 
                                   href="{{ route('admin.invoices.index') }}">
                                    <i class="fas fa-file-invoice-dollar"></i> إدارة الفواتير
                                </a>
                            </li>
                            @endif

                            @if(Route::has('admin.payments.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}" 
                                   href="{{ route('admin.payments.index') }}">
                                    <i class="fas fa-money-bill-wave"></i> إدارة المدفوعات
                                </a>
                            </li>
                            @endif

                            @if(Route::has('admin.lab-tests.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.lab-tests.*') ? 'active' : '' }}" 
                                   href="{{ route('admin.lab-tests.index') }}">
                                    <i class="fas fa-flask"></i> التحاليل والأشعة
                                </a>
                            </li>
                            @endif

                            @if(Route::has('admin.teleconsultations.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.teleconsultations.*') ? 'active' : '' }}" 
                                   href="{{ route('admin.teleconsultations.index') }}">
                                    <i class="fas fa-video"></i> الاستشارات عن بُعد
                                </a>
                            </li>
                            @endif

                            @if(Route::has('admin.pharmacy.pharmacies'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.pharmacy.*') ? 'active' : '' }}" 
                                   href="{{ route('admin.pharmacy.pharmacies') }}">
                                    <i class="fas fa-pills"></i> إدارة الصيدليات
                                </a>
                            </li>
                            @endif

                            @if(Route::has('admin.employees.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}" 
                                   href="{{ route('admin.employees.index') }}">
                                    <i class="fas fa-users-cog"></i> إدارة الموظفين
                                </a>
                            </li>
                            @endif

                            @if(Route::has('admin.patient-crm.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.patient-crm.*') ? 'active' : '' }}" 
                                   href="{{ route('admin.patient-crm.index') }}">
                                    <i class="fas fa-user-friends"></i> CRM المرضى
                                </a>
                            </li>
                            @endif

                            @if(Route::has('admin.reports.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" 
                                   href="{{ route('admin.reports.index') }}">
                                    <i class="fas fa-chart-bar"></i> التقارير
                                </a>
                            </li>
                            @endif

                            @if(Route::has('admin.notifications.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}" 
                                   href="{{ route('admin.notifications.index') }}">
                                    <i class="fas fa-bell"></i> الإشعارات
                                </a>
                            </li>
                            @endif

                            @if(Route::has('admin.notifications.settings'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.notifications.settings') ? 'active' : '' }}" 
                                   href="{{ route('admin.notifications.settings') }}">
                                    <i class="fas fa-cog"></i> إعدادات الإشعارات
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </nav>

                <!-- Main Content -->
                <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                    <!-- Flash Messages -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Content -->
                    @yield('content')
                </main>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    @stack('scripts')
    @yield('scripts')
</body>
</html>