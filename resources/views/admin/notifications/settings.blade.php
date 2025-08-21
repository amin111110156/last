@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-cog"></i> إعدادات الإشعارات</h2>
                <a href="{{ route('admin.notifications.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-bell"></i> تكوين إعدادات الإشعارات</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.notifications.settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="whatsapp_enabled" 
                                       id="whatsapp_enabled" {{ auth()->user()->notificationSetting->whatsapp_enabled ? 'checked' : '' }}>
                                <label class="form-check-label" for="whatsapp_enabled">
                                    تفعيل إشعارات WhatsApp
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="telegram_enabled" 
                                       id="telegram_enabled" {{ auth()->user()->notificationSetting->telegram_enabled ? 'checked' : '' }}>
                                <label class="form-check-label" for="telegram_enabled">
                                    تفعيل إشعارات Telegram
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="financial_report_enabled" 
                                       id="financial_report_enabled" {{ auth()->user()->notificationSetting->financial_report_enabled ? 'checked' : '' }}>
                                <label class="form-check-label" for="financial_report_enabled">
                                    تفعيل التقرير المالي اليومي
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="doctor_report_enabled" 
                                       id="doctor_report_enabled" {{ auth()->user()->notificationSetting->doctor_report_enabled ? 'checked' : '' }}>
                                <label class="form-check-label" for="doctor_report_enabled">
                                    تفعيل تقرير أداء الأطباء
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="patient_reminder_enabled" 
                                       id="patient_reminder_enabled" {{ auth()->user()->notificationSetting->patient_reminder_enabled ? 'checked' : '' }}>
                                <label class="form-check-label" for="patient_reminder_enabled">
                                    تفعيل تذكيرات المرضى
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.notifications.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-right"></i> رجوع
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> حفظ الإعدادات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection