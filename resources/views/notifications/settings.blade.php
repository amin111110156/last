@extends('layouts.' . (auth()->user()->role == 'patient' ? 'patient' : 'admin'))

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-bell"></i> إعدادات الإشعارات</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('notifications.settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5><i class="fab fa-whatsapp"></i> إشعارات الواتساب</h5>
                                </div>
                                <div class="card-body">
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" name="whatsapp_enabled" 
                                               id="whatsapp_enabled" {{ $setting->whatsapp_enabled ? 'checked' : '' }}>
                                        <label class="form-check-label" for="whatsapp_enabled">
                                            تفعيل إشعارات الواتساب
                                        </label>
                                    </div>
                                    <div class="mb-3">
                                        <label for="whatsapp_phone" class="form-label">رقم الهاتف (مع رمز البلد)</label>
                                        <input type="text" class="form-control" name="whatsapp_phone" 
                                               id="whatsapp_phone" value="{{ old('whatsapp_phone', $setting->whatsapp_phone) }}"
                                               placeholder="مثال: 201234567890">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5><i class="fab fa-telegram"></i> إشعارات التليجرام</h5>
                                </div>
                                <div class="card-body">
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" name="telegram_enabled" 
                                               id="telegram_enabled" {{ $setting->telegram_enabled ? 'checked' : '' }}>
                                        <label class="form-check-label" for="telegram_enabled">
                                            تفعيل إشعارات التليجرام
                                        </label>
                                    </div>
                                    <div class="mb-3">
                                        <label for="telegram_chat_id" class="form-label">معرف المحادثة (Chat ID)</label>
                                        <input type="text" class="form-control" name="telegram_chat_id" 
                                               id="telegram_chat_id" value="{{ old('telegram_chat_id', $setting->telegram_chat_id) }}"
                                               placeholder="مثال: 123456789">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if(auth()->user()->role !== 'patient')
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-chart-bar"></i> التقارير التلقائية</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" name="financial_report_enabled" 
                                               id="financial_report_enabled" {{ $setting->financial_report_enabled ? 'checked' : '' }}>
                                        <label class="form-check-label" for="financial_report_enabled">
                                            تقرير مالي يومي
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" name="doctor_report_enabled" 
                                               id="doctor_report_enabled" {{ $setting->doctor_report_enabled ? 'checked' : '' }}>
                                        <label class="form-check-label" for="doctor_report_enabled">
                                            تقرير طبيبي يومي
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" name="patient_reminder_enabled" 
                                               id="patient_reminder_enabled" {{ $setting->patient_reminder_enabled ? 'checked' : '' }}>
                                        <label class="form-check-label" for="patient_reminder_enabled">
                                            تذكيرات المرضى
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="daily_report_time" class="form-label">وقت إرسال التقرير اليومي</label>
                                        <input type="time" class="form-control" name="daily_report_time" 
                                               value="{{ old('daily_report_time', $setting->daily_report_time) }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="analysis_reminder_time" class="form-label">وقت تذكير التحاليل</label>
                                        <input type="time" class="form-control" name="analysis_reminder_time" 
                                               value="{{ old('analysis_reminder_time', $setting->analysis_reminder_time) }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="followup_reminder_time" class="form-label">وقت تذكير الإعادة</label>
                                        <input type="time" class="form-control" name="followup_reminder_time" 
                                               value="{{ old('followup_reminder_time', $setting->followup_reminder_time) }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> حفظ الإعدادات
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection