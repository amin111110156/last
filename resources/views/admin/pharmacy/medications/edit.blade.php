@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-edit"></i> تعديل الدواء - {{ $medication->medication_name }}</h4>
                    <a href="{{ route('admin.pharmacy.medications', $pharmacy) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.pharmacy.medications.update', [$pharmacy, $medication]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="medication_name" class="form-label">اسم الدواء</label>
                            <input type="text" name="medication_name" id="medication_name" 
                                   class="form-control @error('medication_name') is-invalid @enderror" 
                                   value="{{ old('medication_name', $medication->medication_name) }}" required>
                            @error('medication_name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">الوصف</label>
                            <textarea name="description" id="description" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      rows="3">{{ old('description', $medication->description) }}</textarea>
                            @error('description')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="price" class="form-label">السعر</label>
                                    <input type="number" name="price" id="price" 
                                           class="form-control @error('price') is-invalid @enderror" 
                                           value="{{ old('price', $medication->price) }}" min="0" step="0.01" required>
                                    @error('price')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="stock_quantity" class="form-label">الكمية المتوفرة</label>
                                    <input type="number" name="stock_quantity" id="stock_quantity" 
                                           class="form-control @error('stock_quantity') is-invalid @enderror" 
                                           value="{{ old('stock_quantity', $medication->stock_quantity) }}" min="0" required>
                                    @error('stock_quantity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="expiry_date" class="form-label">تاريخ الانتهاء</label>
                                    <input type="date" name="expiry_date" id="expiry_date" 
                                           class="form-control @error('expiry_date') is-invalid @enderror" 
                                           value="{{ old('expiry_date', $medication->expiry_date ? \Carbon\Carbon::parse($medication->expiry_date)->format('Y-m-d') : '') }}" required>
                                    @error('expiry_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="batch_number" class="form-label">رقم الدفعة</label>
                                    <input type="text" name="batch_number" id="batch_number" 
                                           class="form-control @error('batch_number') is-invalid @enderror" 
                                           value="{{ old('batch_number', $medication->batch_number) }}" required>
                                    @error('batch_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.pharmacy.medications', $pharmacy) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-right"></i> رجوع
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> تحديث الدواء
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection