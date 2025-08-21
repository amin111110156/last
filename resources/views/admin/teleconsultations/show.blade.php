@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="fas fa-video"></i> تفاصيل الاستشارة عن بُعد #{{ $teleconsultation->id }}</h4>
                <div>
                    @if($teleconsultation->status == 'scheduled')
                        <form action="{{ route('admin.teleconsultations.start', $teleconsultation) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-play"></i> بدء الاستشارة
                            </button>
                        </form>
                    @elseif($teleconsultation->status == 'in_progress')
                        <form action="{{ route('admin.teleconsultations.end', $teleconsultation) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-stop"></i> إنهاء الاستشارة
                            </button>
                        </form>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5><i class="fas fa-user"></i> معلومات المريض</h5>
                        <p><strong>الاسم:</strong> {{ $teleconsultation->patient->user->name }}</p>
                        <p><strong>رقم الهاتف:</strong> {{ $teleconsultation->patient->phone }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fas fa-user-md"></i> معلومات الطبيب</h5>
                        <p><strong>الاسم:</strong> {{ $teleconsultation->doctor->user->name }}</p>
                        <p><strong>التخصص:</strong> {{ $teleconsultation->doctor->specialization }}</p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-12">
                        <h5><i class="fas fa-info-circle"></i> معلومات الاستشارة</h5>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <tbody>
                                    <tr>
                                        <td><strong>رقم الاستشارة:</strong></td>
                                        <td>{{ $teleconsultation->id }}</td>
                                        <td><strong>تاريخ الجدولة:</strong></td>
                                        <td>{{ $teleconsultation->scheduled_at->format('Y-m-d H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>تاريخ البدء:</strong></td>
                                        <td>{{ $teleconsultation->started_at ? $teleconsultation->started_at->format('Y-m-d H:i') : '-' }}</td>
                                        <td><strong>تاريخ الانتهاء:</strong></td>
                                        <td>{{ $teleconsultation->ended_at ? $teleconsultation->ended_at->format('Y-m-d H:i') : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>المدة:</strong></td>
                                        <td>{{ $teleconsultation->duration ? $teleconsultation->duration . ' دقيقة' : '-' }}</td>
                                        <td><strong>الحالة:</strong></td>
                                        <td>
                                            @switch($teleconsultation->status)
                                                @case('scheduled')
                                                    <span class="badge bg-warning">مجدولة</span>
                                                    @break
                                                @case('in_progress')
                                                    <span class="badge bg-info">قيد التنفيذ</span>
                                                    @break
                                                @case('completed')
                                                    <span class="badge bg-success">مكتملة</span>
                                                    @break
                                                @case('cancelled')
                                                    <span class="badge bg-danger">ملغاة</span>
                                                    @break
                                            @endswitch
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>رابط الاجتماع:</strong></td>
                                        <td colspan="3">
                                            @if($teleconsultation->meeting_link)
                                                <a href="{{ $teleconsultation->meeting_link }}" target="_blank">
                                                    {{ $teleconsultation->meeting_link }}
                                                </a>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @if($teleconsultation->notes)
                                    <tr>
                                        <td><strong>الملاحظات:</strong></td>
                                        <td colspan="3">{{ $teleconsultation->notes }}</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('admin.teleconsultations.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection