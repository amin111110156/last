@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-star"></i> التقييمات لـ {{ $patient->user->name }}</h4>
                    <a href="{{ route('admin.patient-crm.show', $patient) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> العودة للملف
                    </a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- إضافة تقييم جديد -->
                    <div class="mb-4">
                        <form action="{{ route('admin.patient-crm.storeFeedback', $patient) }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="rating" class="form-label">التقييم <span class="text-danger">*</span></label>
                                    <div class="rating-stars">
                                        <div class="stars">
                                            @for($i = 1; $i <= 5; $i++)
                                                <span class="star" data-rating="{{ $i }}">★</span>
                                            @endfor
                                        </div>
                                        <input type="hidden" name="rating" id="rating" value="5" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="category" class="form-label">الفئة</label>
                                    <select name="category" id="category" class="form-select">
                                        <option value="">اختر الفئة</option>
                                        <option value="service">الخدمة</option>
                                        <option value="doctor">الطبيب</option>
                                        <option value="facility">المرافق</option>
                                        <option value="staff">الطاقم الطبي</option>
                                        <option value="billing">الفوترة</option>
                                        <option value="overall">التجربة العامة</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="status" class="form-label">الحالة</label>
                                    <select name="status" id="status" class="form-select">
                                        <option value="approved">معتمد</option>
                                        <option value="pending">قيد المراجعة</option>
                                        <option value="rejected">مرفوض</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mt-3">
                                <label for="comment" class="form-label">التعليق</label>
                                <textarea name="comment" id="comment" class="form-control" rows="3" placeholder="اكتب تعليقك هنا..."></textarea>
                            </div>
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> إضافة تقييم
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- إحصائيات التقييمات -->
                    @if($feedbacks->count() > 0)
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h5 class="card-title">إحصائيات التقييمات</h5>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="text-center">
                                                    <h3>{{ number_format($feedbacks->avg('rating'), 1) }}</h3>
                                                    <p class="text-muted">متوسط التقييم</p>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="text-center">
                                                    <h3>{{ $feedbacks->count() }}</h3>
                                                    <p class="text-muted">عدد التقييمات</p>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="text-center">
                                                    <h3>{{ $feedbacks->where('rating', 5)->count() }}</h3>
                                                    <p class="text-muted">تقييم 5 نجوم</p>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="text-center">
                                                    <h3>{{ $feedbacks->where('status', 'approved')->count() }}</h3>
                                                    <p class="text-muted">تقييمات معتمدة</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- قائمة التقييمات -->
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>التقييم</th>
                                    <th>الفئة</th>
                                    <th>التعليق</th>
                                    <th>تاريخ الإضافة</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($feedbacks as $feedback)
                                    <tr>
                                        <td>
                                            <div class="rating-display">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $feedback->rating)
                                                        <span class="star-filled">★</span>
                                                    @else
                                                        <span class="star-empty">★</span>
                                                    @endif
                                                @endfor
                                                <span class="rating-text">({{ $feedback->rating }}/5)</span>
                                            </div>
                                        </td>
                                        <td>
                                            @switch($feedback->category)
                                                @case('service')
                                                    <span class="badge bg-primary">الخدمة</span>
                                                    @break
                                                @case('doctor')
                                                    <span class="badge bg-success">الطبيب</span>
                                                    @break
                                                @case('facility')
                                                    <span class="badge bg-warning">المرافق</span>
                                                    @break
                                                @case('staff')
                                                    <span class="badge bg-info">الطاقم الطبي</span>
                                                    @break
                                                @case('billing')
                                                    <span class="badge bg-danger">الفوترة</span>
                                                    @break
                                                @case('overall')
                                                    <span class="badge bg-secondary">التجربة العامة</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-light">{{ $feedback->category ?? 'غير محدد' }}</span>
                                            @endswitch
                                        </td>
                                        <td>{{ Str::limit($feedback->comment, 50) }}</td>
                                        <td>{{ \Carbon\Carbon::parse($feedback->created_at)->format('Y-m-d H:i') }}</td>
                                        <td>
                                            @if($feedback->status == 'approved')
                                                <span class="badge bg-success">معتمد</span>
                                            @elseif($feedback->status == 'pending')
                                                <span class="badge bg-warning">قيد المراجعة</span>
                                            @elseif($feedback->status == 'rejected')
                                                <span class="badge bg-danger">مرفوض</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $feedback->status }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                @if($feedback->status != 'approved')
                                                    <a href="{{ route('admin.patient-crm.approveFeedback', $feedback) }}" class="btn btn-sm btn-success" title="اعتماد">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                @endif
                                                @if($feedback->status != 'rejected')
                                                    <a href="{{ route('admin.patient-crm.rejectFeedback', $feedback) }}" class="btn btn-sm btn-danger" title="رفض">
                                                        <i class="fas fa-times"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">لا توجد تقييمات</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- التصفح -->
                    @if($feedbacks instanceof \Illuminate\Pagination\LengthAwarePaginator)
                        <div class="d-flex justify-content-center mt-3">
                            {{ $feedbacks->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.rating-stars .stars {
    direction: rtl;
    unicode-bidi: bidi-override;
}

.rating-stars .star {
    font-size: 2rem;
    color: #ddd;
    cursor: pointer;
    transition: color 0.2s;
}

.rating-stars .star:hover,
.rating-stars .star:hover ~ .star {
    color: #ffc107;
}

.rating-stars .star.active {
    color: #ffc107;
}

.rating-display .star-filled {
    color: #ffc107;
}

.rating-display .star-empty {
    color: #ddd;
}

.rating-text {
    font-size: 0.9rem;
    color: #666;
    margin-right: 10px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const stars = document.querySelectorAll('.rating-stars .star');
    const ratingInput = document.getElementById('rating');
    
    stars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.getAttribute('data-rating');
            ratingInput.value = rating;
            
            // تحديث شكل النجوم
            stars.forEach((s, index) => {
                if (index < rating) {
                    s.classList.add('active');
                } else {
                    s.classList.remove('active');
                }
            });
        });
        
        // تأثير التمرير
        star.addEventListener('mouseenter', function() {
            const rating = this.getAttribute('data-rating');
            stars.forEach((s, index) => {
                if (index < rating) {
                    s.style.color = '#ffc107';
                }
            });
        });
        
        star.addEventListener('mouseleave', function() {
            stars.forEach(s => {
                if (!s.classList.contains('active')) {
                    s.style.color = '#ddd';
                }
            });
        });
    });
    
    // تعيين القيمة الافتراضية
    const defaultRating = ratingInput.value;
    stars.forEach((s, index) => {
        if (index < defaultRating) {
            s.classList.add('active');
        }
    });
});
</script>
@endsection