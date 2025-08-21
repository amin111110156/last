<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'لوحة تحكم الطبيب - نظام إدارة العيادة')</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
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
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('doctor.dashboard') }}">
                    <i class="fas fa-user-md"></i> نظام إدارة العيادة - الطبيب
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}" 
                               href="{{ route('doctor.dashboard') }}">
                                <i class="fas fa-home"></i> الرئيسية
                            </a>
                        </li>
                    </ul>
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}" 
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </li>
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
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}" 
                                   href="{{ route('doctor.dashboard') }}">
                                    <i class="fas fa-tachometer-alt"></i> لوحة التحكم
                                </a>
                            </li>
                            
                            <!-- إدارة المواعيد -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('doctor.appointments.*') ? 'active' : '' }}" 
                                   href="{{ route('doctor.appointments.index') }}">
                                    <i class="fas fa-calendar-check"></i> إدارة المواعيد
                                </a>
                            </li>
                            
                            <!-- إدارة المرضى -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('doctor.patients.*') ? 'active' : '' }}" 
                                   href="{{ route('doctor.patients.index') }}">
                                    <i class="fas fa-user-injured"></i> إدارة المرضى
                                </a>
                            </li>
                            
                            <!-- إدارة الروشتات -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('doctor.prescriptions.*') ? 'active' : '' }}" 
                                   href="{{ route('doctor.prescriptions.index') }}">
                                    <i class="fas fa-prescription"></i> إدارة الروشتات
                                </a>
                            </li>
                            
                            <!-- التحاليل والأشعة -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('doctor.lab-tests.*') ? 'active' : '' }}" 
                                   href="{{ route('doctor.lab-tests.index') }}">
                                    <i class="fas fa-flask"></i> التحاليل والأشعة
                                </a>
                            </li>
                            
                            <!-- الاستشارات عن بُعد -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('doctor.teleconsultations.*') ? 'active' : '' }}" 
                                   href="{{ route('doctor.teleconsultations.index') }}">
                                    <i class="fas fa-video"></i> الاستشارات عن بُعد
                                </a>
                            </li>
                            
                            <!-- إدارة الصيدليات -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('doctor.pharmacy.*') ? 'active' : '' }}" 
                                   href="{{ route('doctor.pharmacy.pharmacies') }}">
                                    <i class="fas fa-pills"></i> إدارة الصيدليات
                                </a>
                            </li>
                            
                            <!-- إدارة الموظفين -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('doctor.employees.*') ? 'active' : '' }}" 
                                   href="{{ route('doctor.employees.index') }}">
                                    <i class="fas fa-users-cog"></i> إدارة الموظفين
                                </a>
                            </li>
                            
                            <!-- إدارة CRM المرضى -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('doctor.patient-crm.*') ? 'active' : '' }}" 
                                   href="{{ route('doctor.patient-crm.index') }}">
                                    <i class="fas fa-user-friends"></i> CRM المرضى
                                </a>
                            </li>
                            
                            <!-- التقارير -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('doctor.reports.*') ? 'active' : '' }}" 
                                   href="{{ route('doctor.reports.index') }}">
                                    <i class="fas fa-chart-bar"></i> التقارير
                                </a>
                            </li>
                            
                            <!-- الإشعارات -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('doctor.notifications.*') ? 'active' : '' }}" 
                                   href="{{ route('doctor.notifications.index') }}">
                                    <i class="fas fa-bell"></i> الإشعارات
                                </a>
                            </li>
                            
                            <!-- إعدادات الإشعارات -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('doctor.notifications.settings') ? 'active' : '' }}" 
                                   href="{{ route('doctor.notifications.settings') }}">
                                    <i class="fas fa-cog"></i> إعدادات الإشعارات
                                </a>
                            </li>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @yield('scripts')
</body>
</html>