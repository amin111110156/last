@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-cash-register"></i> بيع جديد - {{ $pharmacy->name }}</h4>
                    <div class="btn-group">
                        <a href="{{ route('admin.pharmacy.sales', $pharmacy) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-list"></i> سجلات المبيعات
                        </a>
                        <a href="{{ route('admin.pharmacy.medications', $pharmacy) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-right"></i> رجوع للأدوية
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($medications->isEmpty())
                        <div class="alert alert-warning d-flex justify-content-between align-items-center">
                            <div>
                                لا توجد أدوية متاحة للبيع حالياً. أضف دواء أولاً لبدء عملية البيع.
                            </div>
                            <a href="{{ route('admin.pharmacy.medications.create', $pharmacy) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> إضافة دواء
                            </a>
                        </div>
                    @endif

                    <form action="{{ route('admin.pharmacy.sales.store', $pharmacy) }}" method="POST" id="saleForm">
                        @csrf

                        {{-- اختيار الدواء --}}
                        <div class="mb-3">
                            <label for="medication_id" class="form-label">الدواء</label>
                            <select name="items[0][medication_id]"
                                    id="medication_id"
                                    class="form-select @error('items.0.medication_id') is-invalid @enderror"
                                    {{ $medications->isEmpty() ? 'disabled' : '' }}
                                    required>
                                <option value="" disabled {{ old('items.0.medication_id') ? '' : 'selected' }}>اختر دواء...</option>
                                @foreach($medications as $med)
                                    <option value="{{ $med->id }}"
                                            data-price="{{ (float) $med->price }}"
                                            data-stock="{{ (int) $med->stock_quantity }}"
                                            data-expiry="{{ optional($med->expiry_date)->format('Y-m-d') }}"
                                            {{ old('items.0.medication_id') == $med->id ? 'selected' : '' }}>
                                        {{ $med->medication_name }} — {{ number_format($med->price, 2) }} ج.م
                                        (المتاح: {{ (int) $med->stock_quantity }} )
                                    </option>
                                @endforeach
                            </select>
                            @error('items.0.medication_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror

                            <div class="small mt-2 d-flex gap-2 align-items-center">
                                <span id="stock_hint" class="text-muted">المتاح بالمخزون: —</span>
                                <span id="expiry_badge" class="badge bg-secondary">الصلاحية: —</span>
                            </div>
                        </div>

                        <div class="row">
                            {{-- الكمية --}}
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="quantity" class="form-label">الكمية</label>
                                    <input type="number"
                                           name="items[0][quantity]"
                                           id="quantity"
                                           min="1"
                                           value="{{ old('items.0.quantity', 1) }}"
                                           class="form-control @error('items.0.quantity') is-invalid @enderror"
                                           required>
                                    @error('items.0.quantity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- سعر الوحدة --}}
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="unit_price" class="form-label">سعر الوحدة</label>
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           name="items[0][sale_price]"
                                           id="unit_price"
                                           value="{{ old('items.0.sale_price', '') }}"
                                           class="form-control @error('items.0.sale_price') is-invalid @enderror"
                                           required>
                                    @error('items.0.sale_price')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <div class="form-text">يتم تعبئة السعر تلقائيًا ويمكن تعديله للخصم.</div>
                                </div>
                            </div>

                            {{-- الإجمالي --}}
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="total_price" class="form-label">الإجمالي (غير مُرسل)</label>
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           id="total_price"
                                           class="form-control"
                                           value="0.00"
                                           disabled>
                                    <div class="form-text">يُحسب = السعر × الكمية (للعرض فقط).</div>
                                </div>
                            </div>
                        </div>

                        {{-- الحالة --}}
                        <div class="mb-3">
                            <label for="status" class="form-label">الحالة</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>معلق</option>
                                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>مكتمل</option>
                                <option value="partial" {{ old('status') == 'partial' ? 'selected' : '' }}>جزئي</option>
                                <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>ملغى</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.pharmacy.sales', $pharmacy) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-right"></i> رجوع
                            </a>
                            <button type="submit" id="submitBtn" class="btn btn-success" {{ $medications->isEmpty() ? 'disabled' : '' }}>
                                <i class="fas fa-save"></i> حفظ عملية البيع
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const medSelect   = document.getElementById('medication_id');
    const qtyInput    = document.getElementById('quantity');
    const priceInput  = document.getElementById('unit_price');
    const totalInput  = document.getElementById('total_price');
    const stockHint   = document.getElementById('stock_hint');
    const expiryBadge = document.getElementById('expiry_badge');
    const submitBtn   = document.getElementById('submitBtn');

    function humanStockLine(stock, warnOnly = false) {
        const base = `المتاح بالمخزون: <strong>${stock}</strong>`;
        return warnOnly ? `${base} — الكمية غير كافية` : base;
    }

    function setExpiryBadge(expiry) {
        expiryBadge.textContent = expiry ? `الصلاحية: ${expiry}` : 'الصلاحية: —';
        expiryBadge.className = 'badge bg-secondary';
        if (!expiry) return;
        const today = new Date().toISOString().slice(0,10);
        if (expiry < today) expiryBadge.className = 'badge bg-danger';
        else {
            const diffDays = Math.ceil((new Date(expiry) - new Date(today)) / (1000*60*60*24));
            if (diffDays <= 30) expiryBadge.className = 'badge bg-warning';
            else expiryBadge.className = 'badge bg-success';
        }
    }

    function recalc() {
        const qty   = parseInt(qtyInput.value || 0, 10);
        const price = parseFloat(priceInput.value || 0);
        const stock = parseInt(stockHint.dataset.stock || 0, 10);
        const total = qty * price;

        totalInput.value = Number.isFinite(total) ? total.toFixed(2) : '';

        if (qty > stock) {
            stockHint.classList.remove('text-muted','text-success');
            stockHint.classList.add('text-danger');
            stockHint.innerHTML = humanStockLine(stock, true);
            submitBtn.disabled  = true;
        } else {
            stockHint.classList.remove('text-danger');
            stockHint.classList.add('text-success');
            stockHint.innerHTML = humanStockLine(stock, false);
            submitBtn.disabled  = false;
        }
    }

    function updateFromMedication(forceSetPrice = false) {
        const opt = medSelect && medSelect.options[medSelect.selectedIndex];
        if (!opt) return;

        const price  = parseFloat(opt.dataset.price || 0);
        const stock  = parseInt(opt.dataset.stock || 0, 10);
        const expiry = opt.dataset.expiry || '';

        stockHint.dataset.stock = stock;
        stockHint.classList.add('text-muted');
        stockHint.innerHTML = humanStockLine(stock, false);

        setExpiryBadge(expiry);

        if (forceSetPrice || priceInput.value === '') {
            priceInput.value = price.toFixed(2);
        }
        recalc();
    }

    if (medSelect) {
        medSelect.addEventListener('change', function () {
            updateFromMedication(true);
        });
    }
    qtyInput.addEventListener('input', recalc);
    priceInput.addEventListener('input', recalc);

    updateFromMedication(false);
    recalc();
});
</script>
@endsection
