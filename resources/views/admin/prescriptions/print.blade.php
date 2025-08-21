<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>طباعة الروشة #{{ $prescription->id }}</title>
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            direction: rtl;
            margin: 20px;
            padding: 20px;
            background-color: #f9f9f9;
            font-size: 14px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,.1);
        }

        h2 {
            text-align: center;
            color: #007bff;
            margin-bottom: 30px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .col-md-6 {
            flex: 1;
            min-width: 300px;
            margin: 10px;
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,.1);
            margin-bottom: 20px;
        }

        p {
            margin: 8px 0;
            font-size: 14px;
            line-height: 1.5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: right;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            color: #666;
            font-size: 12px;
        }

        /* تنسيق معلومات المريض في الأسفل */
        .patient-info {
            margin-top: 30px;
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            text-align: right;
        }

        .patient-info h5 {
            margin-bottom: 10px;
            color: #007bff;
        }

        .print-footer {
            margin-top: 40px;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>الروشة #{{ $prescription->id }}</h2>

        <!-- معلومات الطبيب -->
        <div class="row">
            <div class="col-md-6">
                <h5>👨‍⚕️ معلومات الطبيب</h5>
                <p><strong>الاسم:</strong> {{ $prescription->appointment->doctor->user->name }}</p>
                <p><strong>التخصص:</strong> {{ $prescription->appointment->doctor->specialization }}</p>
                <p><strong>العنوان:</strong> {{ $prescription->appointment->doctor->address ?? '-' }}</p>
                <p><strong>رقم الهاتف:</strong> {{ $prescription->appointment->doctor->phone }}</p>
            </div>
            <div class="col-md-6">
                <h5>📅 موعد المراجعة القادم</h5>
                <p><strong>تاريخ ووقت المراجعة:</strong> {{ \Carbon\Carbon::parse($prescription->followup_date)->format('Y-m-d H:i') }}</p>
                <p><strong>السبب:</strong> {{ $prescription->followup_reason }}</p>
            </div>
        </div>

        <!-- الأدوية الموصوفة -->
        <div class="card mt-4">
            <div class="card-header">
                <h5>💊 الأدوية الموصوفة</h5>
            </div>
            <div class="card-body">
                @if($prescription->medications && $prescription->medications->count() > 0)
                    <table>
                        <thead>
                            <tr>
                                <th>اسم الدواء</th>
                                <th>الجرعة</th>
                                <th>عدد المرات</th>
                                <th>المدة (أيام)</th>
                                <th>التعليمات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($prescription->medications as $medication)
                                <tr>
                                    <td>{{ $medication->medication_name }}</td>
                                    <td>{{ $medication->pivot->dosage }}</td>
                                    <td>{{ $medication->pivot->frequency }}</td>
                                    <td>{{ $medication->pivot->duration_days }}</td>
                                    <td>{{ $medication->pivot->instructions ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted">لا توجد أدوية موصوفة</p>
                @endif
            </div>
        </div>

        @if($prescription->notes)
            <div class="card mt-4">
                <div class="card-header">
                    <h5>📝 ملاحظات الطبيب</h5>
                </div>
                <div class="card-body">
                    <p class="lead">{{ $prescription->notes }}</p>
                </div>
            </div>
        @endif

        <!-- معلومات المريض في الأسفل -->
        <div class="patient-info">
            <h5>👤 معلومات المريض</h5>
            <p><strong>الاسم:</strong> {{ $prescription->appointment->patient->user->name }}</p>
            <p><strong>العمر:</strong> {{ $prescription->appointment->patient->age }} سنة</p>
            <p><strong>رقم الهاتف:</strong> {{ $prescription->appointment->patient->phone }}</p>
            <p><strong>الجنس:</strong> {{ $prescription->appointment->patient->gender == 'male' ? 'ذكر' : 'أنثى' }}</p>
        </div>

        <div class="print-footer">
            <p>نظام إدارة العيادات الذكي - سمارت كلينك</p>
            <p>تاريخ الطباعة: {{ now()->format('Y-m-d H:i') }}</p>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
            setTimeout(function() {
                window.close();
            }, 500);
        };
    </script>
</body>
</html>