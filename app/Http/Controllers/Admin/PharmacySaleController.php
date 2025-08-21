<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pharmacy;
use App\Models\PharmacySale;
use App\Models\PharmacySaleItem;
use App\Models\PharmacyMedication;

class PharmacySaleController extends Controller
{
    public function index(Pharmacy $pharmacy)
    {
        $sales = $pharmacy->sales()->with(['items.medication'])->orderBy('created_at', 'desc')->get();
        return view('admin.pharmacy.sales.index', compact('pharmacy', 'sales'));
    }

    public function create(Pharmacy $pharmacy)
    {
        $medications = $pharmacy->medications;
        return view('admin.pharmacy.sales.create', compact('pharmacy', 'medications'));
    }

    public function store(Request $request, Pharmacy $pharmacy)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.medication_id' => 'required|exists:pharmacy_medications,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.sale_price' => 'sometimes|nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'status' => 'required|in:pending,completed,partial,cancelled',
            'notes' => 'nullable|string',
        ]);

        $sale = $pharmacy->sales()->create([
            'customer_name' => $request->customer_name ?? null,
            'total_amount'  => 0,
            'discount'      => $request->discount ?? 0,
            'tax'           => $request->tax ?? 0,
            'status'        => $request->status,
            'notes'         => $request->notes ?? null,
        ]);

        $totalAmount = 0;

        foreach ($request->items as $item) {
            $medication = PharmacyMedication::findOrFail($item['medication_id']);

            if ($medication->stock_quantity < $item['quantity']) {
                return back()->with('error', "الكمية المطلوبة من {$medication->medication_name} أكبر من المخزون المتوفر");
            }

            $unitPrice = $item['sale_price'] ?? $medication->price ?? 0;
            $quantity  = $item['quantity'];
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

        return redirect()->route('admin.pharmacy.sales', $pharmacy)->with('success', 'تم إنشاء عملية البيع بنجاح');
    }

    public function edit(Pharmacy $pharmacy, PharmacySale $sale)
    {
        $medications = $pharmacy->medications;
        $sale->load(['items.medication']);
        return view('admin.pharmacy.sales.edit', compact('pharmacy', 'sale', 'medications'));
    }

    public function update(Request $request, Pharmacy $pharmacy, PharmacySale $sale)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.medication_id' => 'required|exists:pharmacy_medications,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.sale_price' => 'sometimes|nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'status' => 'required|in:pending,completed,partial,cancelled',
            'notes' => 'nullable|string',
        ]);

        // إعادة المخزون القديم
        foreach ($sale->items as $item) {
            $item->medication->increment('stock_quantity', $item->quantity);
        }

        $sale->items()->delete();

        $sale->update([
            'customer_name' => $request->customer_name ?? null,
            'status'        => $request->status,
            'discount'      => $request->discount ?? 0,
            'tax'           => $request->tax ?? 0,
            'notes'         => $request->notes ?? null,
        ]);

        $totalAmount = 0;

        foreach ($request->items as $item) {
            $medication = PharmacyMedication::findOrFail($item['medication_id']);

            if ($medication->stock_quantity < $item['quantity']) {
                return back()->with('error', "الكمية المطلوبة من {$medication->medication_name} أكبر من المخزون المتوفر");
            }

            $unitPrice = $item['sale_price'] ?? $medication->price ?? 0;
            $quantity  = $item['quantity'];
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

        return redirect()->route('admin.pharmacy.sales', $pharmacy)->with('success', 'تم تحديث عملية البيع بنجاح');
    }

    public function destroy(Pharmacy $pharmacy, PharmacySale $sale)
    {
        foreach ($sale->items as $item) {
            $item->medication->increment('stock_quantity', $item->quantity);
        }
        $sale->delete();
        return redirect()->route('admin.pharmacy.sales', $pharmacy)->with('success', 'تم حذف عملية البيع بنجاح');
    }
}
