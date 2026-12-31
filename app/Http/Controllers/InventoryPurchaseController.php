<?php

namespace App\Http\Controllers;

use App\Models\BusinessUnit;
use App\Models\InventoryItem;
use App\Models\InventoryPurchase;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryPurchaseController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryPurchase::with([
            'businessUnit',
            'supplier',
            'items',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('purchase_code', 'like', "%{$search}%")
                    ->orWhere('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('supplier', function ($supplierQuery) use ($search) {
                        $supplierQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('business_unit_id')) {
            $query->where('business_unit_id', $request->business_unit_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $purchases = $query
            ->orderByDesc('purchase_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $businessUnits = BusinessUnit::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('inventory.purchases.index', compact(
            'purchases',
            'businessUnits'
        ));
    }

    public function create()
    {
        $businessUnits = BusinessUnit::where('is_active', true)
            ->orderBy('name')
            ->get();

        $suppliers = Supplier::where('is_active', true)
            ->orderBy('name')
            ->get();

        $items = InventoryItem::where('is_active', true)
            ->with('businessUnit')
            ->orderBy('name')
            ->get();

        return view('inventory.purchases.create', compact(
            'businessUnits',
            'suppliers',
            'items'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_unit_id' => [
                'required',
                'exists:business_units,id',
            ],
            'supplier_id' => [
                'required',
                'exists:suppliers,id',
            ],
            'purchase_date' => [
                'required',
                'date',
            ],
            'invoice_number' => [
                'nullable',
                'string',
                'max:255',
            ],
            'notes' => [
                'nullable',
                'string',
            ],
            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*.inventory_item_id' => [
                'required',
                'distinct',
                'exists:inventory_items,id',
            ],
            'items.*.quantity' => [
                'required',
                'numeric',
                'gt:0',
            ],
            'items.*.unit_price' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);

        $purchase = DB::transaction(function () use ($validated) {
            $supplier = Supplier::whereKey($validated['supplier_id'])
                ->where('business_unit_id', $validated['business_unit_id'])
                ->where('is_active', true)
                ->first();

            if (!$supplier) {
                throw ValidationException::withMessages([
                    'supplier_id' => 'Supplier tidak aktif atau bukan milik unit bisnis yang dipilih.',
                ]);
            }

            $itemIds = collect($validated['items'])
                ->pluck('inventory_item_id');

            $validItems = InventoryItem::whereIn('id', $itemIds)
                ->where('business_unit_id', $validated['business_unit_id'])
                ->where('is_active', true)
                ->count();

            if ($validItems !== $itemIds->count()) {
                throw ValidationException::withMessages([
                    'items' => 'Pastikan semua barang aktif dan berasal dari unit bisnis yang dipilih.',
                ]);
            }

            $purchase = InventoryPurchase::create([
                'business_unit_id' => $validated['business_unit_id'],
                'supplier_id' => $validated['supplier_id'],
                'purchase_code' => 'PB-' . now()->format('YmdHis') . '-' . strtoupper(\Illuminate\Support\Str::random(4)),
                'invoice_number' => $validated['invoice_number'] ?? null,
                'purchase_date' => $validated['purchase_date'],
                'total_amount' => 0,
                'status' => 'draft',
                'notes' => $validated['notes'] ?? null,
            ]);

            $total = 0;

            foreach ($validated['items'] as $row) {
                $subtotal = (float) $row['quantity'] * (float) $row['unit_price'];
                $total += $subtotal;

                $purchase->items()->create([
                    'inventory_item_id' => $row['inventory_item_id'],
                    'quantity' => $row['quantity'],
                    'unit_price' => $row['unit_price'],
                    'subtotal' => $subtotal,
                ]);
            }

            $purchase->update([
                'total_amount' => $total,
            ]);

            return $purchase;
        });

        return redirect()
            ->route('inventory.purchases.index')
            ->with('success', 'Transaksi pembelian ' . $purchase->purchase_code . ' berhasil disimpan sebagai draft.');
    }

    public function show(InventoryPurchase $purchase)
    {
        $purchase->load([
            'businessUnit',
            'supplier',
            'items.item',
        ]);

        return view('inventory.purchases.show', compact('purchase'));
    }

    public function destroy(InventoryPurchase $purchase)
    {
        if ($purchase->status !== 'draft') {
            return back()->with(
                'error',
                'Hanya transaksi draft yang dapat dihapus.'
            );
        }

        $purchase->delete();

        return redirect()
            ->route('inventory.purchases.index')
            ->with('success', 'Draft pembelian berhasil dihapus.');
    }
}
