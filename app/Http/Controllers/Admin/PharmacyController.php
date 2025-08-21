<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pharmacy;
use App\Models\PharmacyMedication;
use App\Models\PharmacySale;
use App\Models\PharmacySaleItem;
use App\Models\Patient;
use App\Models\Doctor;
use Carbon\Carbon;

class PharmacyController extends Controller
{
    // ================== الصيدليات ==================
    public function pharmacies()
    {
        $pharmacies = Pharmacy::all();
        return view('admin.pharmacy.pharmacies.index', compact('pharmacies'));
    }

    public function createPharmacy()
    {
        return view('admin.pharmacy.pharmacies.create');
    }

    public function storePharmacy(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'address'        => 'required|string',
            'phone'          => 'required|string|max:20',
            'license_number' => 'required|string|max:100',
            'manager_name'   => 'required|string|max:255',
            'status'         => 'required|in:active,inactive',
        ]);

        Pharmacy::create($request->only([
            'name', 'address', 'phone', 'license_number', 'manager_name', 'status'
        ]));

        return redirect()
            ->route('admin.pharmacy.pharmacies')
            ->with('success', 'تم إنشاء الصيدلية بنجاح');
    }

    public function editPharmacy(Pharmacy $pharmacy)
    {
        return view('admin.pharmacy.pharmacies.edit', compact('pharmacy'));
    }

    public function updatePharmacy(Request $request, Pharmacy $pharmacy)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'address'        => 'required|string',
            'phone'          => 'required|string|max:20',
            'license_number' => 'required|string|max:100',
            'manager_name'   => 'required|string|max:255',
            'status'         => 'required|in:active,inactive',
        ]);

        $pharmacy->update($request->only([
            'name', 'address', 'phone', 'license_number', 'manager_name', 'status'
        ]));

        return redirect()
            ->route('admin.pharmacy.pharmacies')
            ->with('success', 'تم تحديث الصيدلية بنجاح');
    }

    public function destroyPharmacy(Pharmacy $pharmacy)
    {
        $pharmacy->delete();
        return redirect()
            ->route('admin.pharmacy.pharmacies')
            ->with('success', 'تم حذف الصيدلية بنجاح');
    }

    public function showPharmacy(Pharmacy $pharmacy)
    {
        $pharmacy->load(['medications', 'sales.items.medication', 'user']);
        return view('admin.pharmacy.pharmacies.show', compact('pharmacy'));
    }

    // ================== الأدوية ==================
    public function medications(Request $request, Pharmacy $pharmacy)
    {
        $query = $pharmacy->medications();

        if ($request->filled('search')) {
            $query->where('medication_name', 'like', "%{$request->search}%");
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('stock_status')) {
            switch ($request->stock_status) {
                case 'low':
                    $query->where('stock_quantity', '<=', 10)->where('stock_quantity', '>', 0);
                    break;
                case 'expired':
                    $query->where('expiry_date', '<', now());
                    break;
                case 'available':
                    $query->where('stock_quantity', '>', 0)->where('expiry_date', '>', now());
                    break;
            }
        }

        $medications = $query->orderBy('created_at', 'desc')->get();

        return view('admin.pharmacy.medications.index', compact('pharmacy', 'medications'));
    }

    public function showMedication(Pharmacy $pharmacy, PharmacyMedication $medication)
    {
        return view('admin.pharmacy.medications.show', compact('pharmacy', 'medication'));
    }

    public function createMedication(Pharmacy $pharmacy)
    {
        return view('admin.pharmacy.medications.create', compact('pharmacy'));
    }

    public function storeMedication(Request $request, Pharmacy $pharmacy)
    {
        $request->validate([
            'medication_name' => 'required|string|max:255',
            'description'     => 'nullable|string',
            'price'           => 'required|numeric|min:0',
            'stock_quantity'  => 'required|integer|min:0',
            'expiry_date'     => 'required|date|after:today',
            'batch_number'    => 'required|string|max:100',
        ]);

        $pharmacy->medications()->create($request->only([
            'medication_name', 'description', 'price', 'stock_quantity', 'expiry_date', 'batch_number'
        ]));

        return redirect()
            ->route('admin.pharmacy.medications', $pharmacy)
            ->with('success', 'تم إضافة الدواء بنجاح');
    }

    public function editMedication(Pharmacy $pharmacy, PharmacyMedication $medication)
    {
        return view('admin.pharmacy.medications.edit', compact('pharmacy', 'medication'));
    }

    public function updateMedication(Request $request, Pharmacy $pharmacy, PharmacyMedication $medication)
    {
        $request->validate([
            'medication_name' => 'required|string|max:255',
            'description'     => 'nullable|string',
            'price'           => 'required|numeric|min:0',
            'stock_quantity'  => 'required|integer|min:0',
            'expiry_date'     => 'required|date|after:today',
            'batch_number'    => 'required|string|max:100',
        ]);

        $medication->update($request->only([
            'medication_name', 'description', 'price', 'stock_quantity', 'expiry_date', 'batch_number'
        ]));

        return redirect()
            ->route('admin.pharmacy.medications', $pharmacy)
            ->with('success', 'تم تحديث الدواء بنجاح');
    }

    public function destroyMedication(Pharmacy $pharmacy, PharmacyMedication $medication)
    {
        $medication->delete();
        return redirect()
            ->route('admin.pharmacy.medications', $pharmacy)
            ->with('success', 'تم حذف الدواء بنجاح');
    }
// ================== المبيعات ==================
public function sales(Pharmacy $pharmacy)
{
    $sales = $pharmacy->sales()->with(['items.medication', 'patient.user', 'doctor.user'])->get();
    return view('admin.pharmacy.sales.index', compact('pharmacy', 'sales'));
}

public function createSale(Pharmacy $pharmacy)
{
    $medications = $pharmacy->medications()->where('stock_quantity', '>', 0)->get();
    $patients    = Patient::with('user')->get();
    $doctors     = Doctor::with('user')->get();

    return view('admin.pharmacy.sales.create', compact('pharmacy', 'medications', 'patients', 'doctors'));
}

public function storeSale(Request $request, Pharmacy $pharmacy)
{
    $request->validate([
        'items' => 'required|array|min:1',
        'items.*.medication_id' => 'required|exists:pharmacy_medications,id',
        'items.*.quantity' => 'required|integer|min:1',
        'items.*.sale_price' => 'sometimes|nullable|numeric|min:0',
        'discount' => 'nullable|numeric|min:0',
        'tax' => 'nullable|numeric|min:0',
        'customer_name' => 'nullable|string|max:255',
        'customer_phone' => 'nullable|string|max:20',
        'patient_id' => 'nullable|exists:patients,id',
        'doctor_id' => 'nullable|exists:doctors,id',
    ]);

    $sale = $pharmacy->sales()->create([
        'customer_name' => $request->customer_name ?? null,
        'customer_phone' => $request->customer_phone ?? null,
        'patient_id' => $request->patient_id ?? null,
        'doctor_id' => $request->doctor_id ?? null,
        'discount' => $request->discount ?? 0,
        'tax' => $request->tax ?? 0,
        'status' => 'pending',
        'total_amount' => 0,
    ]);

    $totalAmount = 0;

    foreach ($request->items as $itemData) {
        $medication = PharmacyMedication::findOrFail($itemData['medication_id']);

        if ($medication->stock_quantity < $itemData['quantity']) {
            return back()->with('error', "الكمية المطلوبة من {$medication->medication_name} أكبر من المخزون المتوفر");
        }

        $unitPrice  = $itemData['sale_price'] ?? $medication->price;
        $quantity   = $itemData['quantity'];
        $totalPrice = $unitPrice * $quantity;
        $totalAmount += $totalPrice;

        $sale->items()->create([
            'medication_id' => $medication->id,
            'quantity'      => $quantity,
            'unit_price'    => $unitPrice,
            'total_price'   => $totalPrice,
        ]);

        $medication->decrement('stock_quantity', $quantity);
    }

    $finalTotal = $totalAmount - ($request->discount ?? 0) + ($request->tax ?? 0);
    $sale->update(['total_amount' => $finalTotal]);

    return redirect()->route('admin.pharmacy.sales', $pharmacy)
                     ->with('success', 'تم تسجيل عملية البيع بنجاح');
}

public function editSale(Pharmacy $pharmacy, PharmacySale $sale)
{
    $medications = $pharmacy->medications()->where('stock_quantity', '>', 0)->get();
    $patients    = Patient::with('user')->get();
    $doctors     = Doctor::with('user')->get();

    $sale->load('items');

    return view('admin.pharmacy.sales.edit', compact('pharmacy', 'sale', 'medications', 'patients', 'doctors'));
}

public function updateSale(Request $request, Pharmacy $pharmacy, PharmacySale $sale)
{
    $request->validate([
        'items' => 'required|array|min:1',
        'items.*.medication_id' => 'required|exists:pharmacy_medications,id',
        'items.*.quantity' => 'required|integer|min:1',
        'items.*.sale_price' => 'sometimes|nullable|numeric|min:0',
        'discount' => 'nullable|numeric|min:0',
        'tax' => 'nullable|numeric|min:0',
        'status' => 'required|in:pending,completed,cancelled,partial',
    ]);

    // إعادة المخزون قبل التحديث
    foreach ($sale->items as $item) {
        $item->medication->increment('stock_quantity', $item->quantity);
    }

    $sale->items()->delete();

    $sale->update([
        'discount' => $request->discount ?? 0,
        'tax' => $request->tax ?? 0,
        'status' => $request->status,
    ]);

    $totalAmount = 0;

    foreach ($request->items as $itemData) {
        $medication = PharmacyMedication::findOrFail($itemData['medication_id']);

        if ($medication->stock_quantity < $itemData['quantity']) {
            return back()->with('error', "الكمية المطلوبة من {$medication->medication_name} أكبر من المخزون المتوفر");
        }

        $unitPrice  = $itemData['sale_price'] ?? $medication->price;
        $quantity   = $itemData['quantity'];
        $totalPrice = $unitPrice * $quantity;
        $totalAmount += $totalPrice;

        $sale->items()->create([
            'medication_id' => $medication->id,
            'quantity'      => $quantity,
            'unit_price'    => $unitPrice,
            'total_price'   => $totalPrice,
        ]);

        $medication->decrement('stock_quantity', $quantity);
    }

    $finalTotal = $totalAmount - ($request->discount ?? 0) + ($request->tax ?? 0);
    $sale->update(['total_amount' => $finalTotal]);

    return redirect()->route('admin.pharmacy.sales', $pharmacy)
                     ->with('success', 'تم تحديث عملية البيع بنجاح');
}

public function destroySale(Pharmacy $pharmacy, PharmacySale $sale)
{
    foreach ($sale->items as $item) {
        $item->medication->increment('stock_quantity', $item->quantity);
    }

    $sale->delete();

    return redirect()->route('admin.pharmacy.sales', $pharmacy)
                     ->with('success', 'تم حذف عملية البيع بنجاح');
}

public function paySale(Pharmacy $pharmacy, PharmacySale $sale)
{
    $sale->update(['status' => 'completed']);

    return redirect()->route('admin.pharmacy.sales', $pharmacy)
                     ->with('success', 'تم دفع عملية البيع بنجاح');
}

// ================== عرض تفاصيل البيع ==================
public function showSale(Pharmacy $pharmacy, PharmacySale $sale)
{
    $sale->load(['items.medication', 'patient.user', 'doctor.user']);
    return view('admin.pharmacy.sales.show', compact('pharmacy', 'sale'));
}
}
