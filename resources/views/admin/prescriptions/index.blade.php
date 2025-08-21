@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-file-medical"></i> قائمة الروشتات</h4>
                    <a href="{{ route('admin.prescriptions.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> إضافة روشتة جديدة
                    </a>
                </div>
                <div class="card-body">
                    @if ($prescriptions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>اسم الطبيب</th>
                                        <th>اسم المريض</th>
                                        <th>تاريخ الروشتة</th>
                                        <th>ملاحظات الطبيب</th>
                                        <th>إجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($prescriptions as $prescription)
                                    <tr>
                                        <td>{{ $prescription->id }}</td>
                                        <td>{{ $prescription->appointment->doctor->user->name ?? '-' }}</td>
                                        <td>{{ $prescription->appointment->patient->user->name ?? '-' }}</td>
                                        <td>{{ $prescription->created_at->format('Y-m-d H:i') }}</td>
                                        <td>{{ Str::limit($prescription->notes, 50) }}</td>
                                        <td>
                                            <!-- زر عرض -->
                                            <a href="{{ route('admin.prescriptions.show', $prescription) }}" class="btn btn-sm btn-info" title="عرض">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            <!-- زر طباعة -->
                                            <a href="{{ route('admin.prescriptions.print', $prescription) }}" 
                                               class="btn btn-sm btn-secondary" 
                                               target="_blank" 
                                               title="طباعة">
                                                <i class="fas fa-print"></i>
                                            </a>
                                            
                                            <!-- زر تعديل -->
                                            <a href="{{ route('admin.prescriptions.edit', $prescription) }}" class="btn btn-sm btn-warning" title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            <!-- زر حذف -->
                                            <form action="{{ route('admin.prescriptions.destroy', $prescription) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="حذف" onclick="return confirm('هل أنت متأكد من حذف هذه الروشتة؟')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-file-medical-alt fa-3x text-muted mb-3"></i>
                            <p class="text-muted">لا توجد روشتات</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection