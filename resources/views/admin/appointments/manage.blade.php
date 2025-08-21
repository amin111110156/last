@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-calendar-check"></i> إدارة حالة الموعد #{{ $appointment->id }}</h4>
                    <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                </div>
                <div class="card-body">
                    <!-- معلومات الموعد -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="bg-light p-3 rounded">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong><i class="fas fa-user"></i> المريض:</strong> {{ $appointment->patient->user->name }}</p>
                                        <p><strong><i class="fas fa-user-md"></i> الطبيب:</strong> {{ $appointment->doctor->user->name }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong><i class="fas fa-calendar"></i> التاريخ:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('Y-m-d') }}</p>
                                        <p><strong><i class="fas fa-clock"></i> الوقت:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</p>
                                    </div>
                                </div>
                                @if($appointment->service)
                                    <p><strong><i class="fas fa-stethoscope"></i> الخدمة:</strong> {{ $appointment->service->name }} - {{ number_format($appointment->service->price, 2) }} ج.م</p>
                                @endif
                                <p><strong><i class="fas fa-info-circle"></i> الحالة الحالية:</strong> 
                                    @if($appointment->status === 'pending')
                                        <span class="badge bg-warning">معلق</span>
                                    @elseif($appointment->status === 'confirmed')
                                        <span class="badge bg-primary">مؤكد</span>
                                    @elseif($appointment->status === 'completed')
                                        <span class="badge bg-success">حضر</span>
                                    @elseif($appointment->status === 'cancelled')
                                        <span class="badge bg-danger">ملغى</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('admin.appointments.update-status', $appointment) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="status" class="form-label"><i class="fas fa-tasks"></i> اختر الحالة الجديدة</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="">اختر الحالة</option>
                                <option value="pending" {{ $appointment->status == 'pending' ? 'selected' : '' }}>معلق</option>
                                <option value="confirmed" {{ $appointment->status == 'confirmed' ? 'selected' : '' }}>مؤكد</option>
                                <option value="completed" {{ $appointment->status == 'completed' ? 'selected' : '' }}>حضر</option>
                                <option value="cancelled" {{ $appointment->status == 'cancelled' ? 'selected' : '' }}>ملغى</option>
                            </select>
                        </div>

                        <!-- تنبيهات خاصة بالحالة -->
                        <div class="alert alert-info mb-4" id="status_info" style="display: none;">
                            <h5><i class="fas fa-info-circle"></i> معلومات مهمة:</h5>
                            <ul class="mb-0" id="status_message"></ul>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-right"></i> رجوع
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> حفظ التغييرات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('status');
    const statusInfo = document.getElementById('status_info');
    const statusMessage = document.getElementById('status_message');

    statusSelect.addEventListener('change', function() {
        const selectedStatus = this.value;
        statusMessage.innerHTML = '';

        switch(selectedStatus) {
            case 'pending':
                statusMessage.innerHTML = `
                    <li>سيتم إبقاء الموعد في قائمة الانتظار</li>
                    <li>لا يتم إنشاء فاتورة أو دفع</li>
                `;
                statusInfo.style.display = 'block';
                break;
            case 'confirmed':
                statusMessage.innerHTML = `
                    <li>سيتم تأكيد الموعد للمريض</li>
                    <li>يمكن للمريض الاستعداد للموعد</li>
                `;
                statusInfo.style.display = 'block';
                break;
            case 'completed':
                statusMessage.innerHTML = `
                    <li><strong>سيتم إنشاء فاتورة تلقائيًا لهذا الموعد</strong></li>
                    <li><strong>سيتم تسجيل الدفع تلقائيًا</strong></li>
                    <li>لا يمكن تغيير الحالة لاحقًا</li>
                `;
                statusInfo.style.display = 'block';
                break;
            case 'cancelled':
                statusMessage.innerHTML = `
                    <li>سيتم إلغاء الموعد نهائياً</li>
                    <li>لن يتم إنشاء فاتورة أو دفع</li>
                    <li>لا يمكن استرجاع الموعد لاحقًا</li>
                `;
                statusInfo.style.display = 'block';
                break;
            default:
                statusInfo.style.display = 'none';
        }

        // تحذير خاص عند تغيير الحالة إلى مكتمل
        if (selectedStatus === 'completed') {
            const confirmChange = confirm('هل أنت متأكد من تغيير الحالة إلى "حضر"؟\nسيتم إنشاء فاتورة ودفع تلقائيًا ولا يمكن التراجع عن هذا الإجراء.');
            if (!confirmChange) {
                this.value = '{{ $appointment->status }}';
                statusInfo.style.display = 'none';
            }
        }
    });
});
</script>

<style>
.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
}

.bg-light {
    background-color: #f8f9fa !important;
}

.form-label {
    font-weight: bold;
    color: #495057;
}

.btn-success {
    background-color: #28a745;
    border-color: #28a745;
}
</style>
@endsection