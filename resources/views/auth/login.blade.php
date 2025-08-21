<!DOCTYPE html>
{{-- تم تعديل هذا السطر لفرض اللغة العربية دائمًا --}}
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {{-- تم تعديل هذا السطر لعرض العنوان مباشرة --}}
    <title>تسجيل الدخول - نظام إدارة العيادات الذكي</title>
    
    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap">
    
    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #7f00ff, #00d2d3 );
        }
        .login-card { border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.15); overflow: hidden; transition: transform 0.3s ease; }
        .login-card:hover { transform: translateY(-5px); }
        .login-header { background: linear-gradient(135deg, #6a11cb, #2575fc); color: #fff; text-align: center; padding: 30px 20px; }
        .login-header h3 { margin-bottom: 5px; }
        .login-body { padding: 30px 25px; background-color: #fff; }
        .form-control:focus { box-shadow: 0 0 10px rgba(123, 97, 255, 0.5); border-color: #7f00ff; }
        .btn-login { background: linear-gradient(135deg, #7f00ff, #00d2d3); border: none; color: #fff; font-weight: 600; transition: background 0.3s ease; }
        .btn-login:hover { background: linear-gradient(135deg, #00d2d3, #7f00ff); }
        .input-group-text { background: #7f00ff; border: none; color: #fff; }
        .remember-me { margin-bottom: 15px; }
        .footer-text { text-align: center; margin-top: 20px; font-size: 0.9rem; color: #6c757d; }
        .lang-switch { text-align: center; margin-bottom: 15px; }
        .lang-switch a { margin: 0 5px; font-weight: bold; text-decoration: none; }
        .text-primary { font-weight: 700; color: #7f00ff !important; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card login-card">
                    <div class="login-header">
                        {{-- ==================== تم تعديل اسم النظام هنا ==================== --}}
                        <h3><i class="fas fa-stethoscope"></i> نظام إدارة العيادات الذكي - سمارت كلينك</h3>
                        <p class="mb-0">أهلاً بك، يرجى تسجيل الدخول</p>
                    </div>
                    <div class="login-body">

                        {{-- ==================== تم حذف أزرار تغيير اللغة من هنا ==================== --}}

                        @if(session('error'))
                            <div class="alert alert-danger rounded-3">{{ session('error') }}</div>
                        @endif
                        
                        {{-- بما أن اللغة العربية ستكون ثابتة، تم تغيير النصوص مباشرة --}}
                        <form method="POST" action="{{ route('login', ['locale' => 'ar']) }}">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" required autofocus>
                                </div>
                                @error('email') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">كلمة المرور</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" required>
                                </div>
                                @error('password') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                            </div>
                            
                            <div class="form-check remember-me">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label" for="remember">تذكرني</label>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-login btn-lg">
                                    <i class="fas fa-user-md"></i> تسجيل الدخول
                                </button>
                            </div>
                        </form>
                        
                        <div class="footer-text">
                            {{-- ==================== تم تعديل اسم النظام في الأسفل أيضًا ==================== --}}
                            © 2025 نظام إدارة العيادات الذكي - سمارت كلينك
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
