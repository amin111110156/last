@extends('layouts.app')

@section('content')
<div class="container">
    <h1>تعديل عملية البيع #{{ $sale->id }}</h1>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.pharmacy.sales.update', [$pharmacy->id, $sale->id]) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- الجدول --}}
        <table class="table table-bordered" id="items_table">
            <thead>
                <tr>
                    <th>الدواء</th>
                    <th>الكمية</th>
                    <th>سعر الوحدة</th>
                    <th>الإجمالي</th>
                    <th><button type="button" class="btn btn-success btn-sm" id="add_item">+</button></th>
                </tr>
            </thead>
            <tbody>
                @foreach(old('items', $sale->items) as $index => $item)
                    <tr>
                        <td>
                            <select name="items[{{ $index }}][medication_id]" class="form-select medication_select" required>
                                <option value="">اختر الدواء</option>
                                @foreach($medications as $med)
                                    <option value="{{ $med->id }}" data-price="{{ $med->price }}"
                                        {{ $med->id == ($item['medication_id'] ?? $item->medication_id) ? 'selected' : '' }}>
                                        {{ $med->medication_name }} — {{ number_format($med->price,2) }} ج.م
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="number" name="items[{{ $index }}][quantity]" class="form-control quantity" min="1"
                                   value="{{ $item['quantity'] ?? 1 }}" required>
                        </td>
                        <td>
                            <input type="number" name="items[{{ $index }}][sale_price]" class="form-control sale_price" step="0.01"
                                   value="{{ $item['sale_price'] ?? $item->unit_price ?? 0 }}" required>
                        </td>
                        <td>
                            <input type="text" class="form-control total_price" readonly
                                   value="{{ number_format(($item['quantity'] ?? 1) * ($item['sale_price'] ?? $item->unit_price ?? 0),2) }}">
                        </td>
                        <td><button type="button" class="btn btn-danger btn-sm remove_item">-</button></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mb-3">
            <label for="discount" class="form-label">الخصم</label>
            <input type="number" name="discount" id="discount" class="form-control" step="0.01"
                   value="{{ old('discount', $sale->discount) }}">
        </div>

        <div class="mb-3">
            <label for="tax" class="form-label">الضريبة</label>
            <input type="number" name="tax" id="tax" class="form-control" step="0.01"
                   value="{{ old('tax', $sale->tax) }}">
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">الحالة</label>
            <select name="status" id="status" class="form-select" required>
                <option value="pending" {{ $sale->status=='pending' ? 'selected' : '' }}>معلق</option>
                <option value="completed" {{ $sale->status=='completed' ? 'selected' : '' }}>مكتمل</option>
                <option value="partial" {{ $sale->status=='partial' ? 'selected' : '' }}>جزئي</option>
                <option value="cancelled" {{ $sale->status=='cancelled' ? 'selected' : '' }}>ملغى</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">ملاحظات</label>
            <textarea name="notes" id="notes" class="form-control">{{ old('notes', $sale->notes) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">تحديث البيع</button>
        <a href="{{ route('admin.pharmacy.sales', $pharmacy->id) }}" class="btn btn-secondary">عودة للقائمة</a>
    </form>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    function updateTotal(row) {
        let qty = parseFloat(row.querySelector('.quantity').value) || 0;
        let price = parseFloat(row.querySelector('.sale_price').value) || 0;
        row.querySelector('.total_price').value = (qty * price).toFixed(2);
    }

    function setPriceFromMedication(select) {
        let row = select.closest('tr');
        let priceInput = row.querySelector('.sale_price');
        let selectedOption = select.options[select.selectedIndex];
        let price = parseFloat(selectedOption.dataset.price) || 0;
        priceInput.value = price.toFixed(2);
        updateTotal(row);
    }

    document.querySelectorAll('#items_table tbody tr').forEach(row => {
        let medSelect = row.querySelector('.medication_select');
        let qtyInput = row.querySelector('.quantity');
        let priceInput = row.querySelector('.sale_price');

        medSelect.addEventListener('change', function() { setPriceFromMedication(this); });
        qtyInput.addEventListener('input', () => updateTotal(row));
        priceInput.addEventListener('input', () => updateTotal(row));

        if(medSelect.value) setPriceFromMedication(medSelect);
    });

    document.getElementById('add_item').addEventListener('click', function() {
        let index = document.querySelectorAll('#items_table tbody tr').length;
        let newRow = `<tr>
            <td>
                <select name="items[${index}][medication_id]" class="form-select medication_select" required>
                    <option value="">اختر الدواء</option>
                    @foreach($medications as $med)
                        <option value="{{ $med->id }}" data-price="{{ $med->price }}">{{ $med->medication_name }} — {{ number_format($med->price,2) }} ج.م</option>
                    @endforeach
                </select>
            </td>
            <td><input type="number" name="items[${index}][quantity]" class="form-control quantity" min="1" value="1" required></td>
            <td><input type="number" name="items[${index}][sale_price]" class="form-control sale_price" step="0.01" value="0" required></td>
            <td><input type="text" class="form-control total_price" readonly value="0.00"></td>
            <td><button type="button" class="btn btn-danger btn-sm remove_item">-</button></td>
        </tr>`;
        document.querySelector('#items_table tbody').insertAdjacentHTML('beforeend', newRow);

        let addedRow = document.querySelector('#items_table tbody tr:last-child');
        addedRow.querySelector('.medication_select').addEventListener('change', function() { setPriceFromMedication(this); });
        addedRow.querySelector('.quantity').addEventListener('input', () => updateTotal(addedRow));
        addedRow.querySelector('.sale_price').addEventListener('input', () => updateTotal(addedRow));
    });

    document.querySelector('#items_table tbody').addEventListener('click', function(e){
        if(e.target.classList.contains('remove_item')){
            e.target.closest('tr').remove();
        }
    });

});
</script>
@endsection

@endsection
