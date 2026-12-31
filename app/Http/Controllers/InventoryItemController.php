<?php

namespace App\Http\Controllers;

use App\Models\BusinessUnit;
use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InventoryItemController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryItem::with(['businessUnit', 'category']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('item_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('business_unit_id')) {
            $query->where('business_unit_id', $request->business_unit_id);
        }

        if ($request->filled('inventory_category_id')) {
            $query->where('inventory_category_id', $request->inventory_category_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $items = $query->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $businessUnits = BusinessUnit::where('is_active', true)
            ->orderBy('name')
            ->get();

        $categories = InventoryCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('inventory.items.index', compact(
            'items',
            'businessUnits',
            'categories'
        ));
    }

    public function create()
    {
        $businessUnits = BusinessUnit::where('is_active', true)
            ->orderBy('name')
            ->get();

        $categories = InventoryCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('inventory.items.create', compact(
            'businessUnits',
            'categories'
        ));
    }


public function store(Request $request)
{
    $validated = $request->validate([
        'business_unit_id' => [
            'required',
            'exists:business_units,id'
        ],

        'inventory_category_id' => [
            'required',
            Rule::exists('inventory_categories', 'id')
                ->where('business_unit_id', $request->business_unit_id)
                ->where('is_active', true),
        ],

        'name' => [
            'required',
            'string',
            'max:255'
        ],

        'unit' => [
            'required',
            'string',
            'max:30'
        ],
    ]);

    $item = DB::transaction(function () use ($validated) {

        $businessUnit = BusinessUnit::whereKey(
            $validated['business_unit_id']
        )->lockForUpdate()->firstOrFail();

        $prefix = strtoupper(trim($businessUnit->code));

        if (empty($prefix)) {
            throw new \RuntimeException(
                'Kode unit bisnis belum diisi.'
            );
        }

        $codePrefix = $prefix . '-BRG-';

        $existingCodes = InventoryItem::where(
            'business_unit_id',
            $businessUnit->id
        )
            ->where('item_code', 'like', $codePrefix . '%')
            ->pluck('item_code');

        $lastNumber = 0;

        foreach ($existingCodes as $existingCode) {
            $number = (int) substr(
                $existingCode,
                strlen($codePrefix)
            );

            $lastNumber = max($lastNumber, $number);
        }

        $itemCode = $codePrefix . str_pad(
            $lastNumber + 1,
            4,
            '0',
            STR_PAD_LEFT
        );

        return InventoryItem::create([
            'business_unit_id' => $businessUnit->id,
            'inventory_category_id' => $validated['inventory_category_id'],
            'item_code' => $itemCode,
            'name' => $validated['name'],
            'unit' => $validated['unit'],
            'current_stock' => 0,
            'minimum_stock' => 0,
            'safety_stock' => 0,
            'last_purchase_price' => 0,
            'is_active' => true,
        ]);
    });

    return redirect()
        ->route('inventory.items.index')
        ->with(
            'success',
            'Barang berhasil ditambahkan dengan kode ' . $item->item_code
        );
}


    public function edit(InventoryItem $item)
    {
        $businessUnits = BusinessUnit::where('is_active', true)
            ->orderBy('name')
            ->get();

        $categories = InventoryCategory::where(
            'business_unit_id',
            $item->business_unit_id
        )
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('inventory.items.edit', compact(
            'item',
            'businessUnits',
            'categories'
        ));
    }


public function update(Request $request, InventoryItem $item)
{
    $validated = $request->validate([
        'business_unit_id' => [
            'required',
            'exists:business_units,id'
        ],

        'inventory_category_id' => [
            'required',
            Rule::exists('inventory_categories', 'id')
                ->where('business_unit_id', $request->business_unit_id)
                ->where('is_active', true),
        ],

        'name' => [
            'required',
            'string',
            'max:255'
        ],

        'unit' => [
            'required',
            'string',
            'max:30'
        ],
    ]);

    $item->update($validated);

    return redirect()
        ->route('inventory.items.index')
        ->with('success', 'Data barang berhasil diperbarui.');
}


    public function destroy(InventoryItem $item)
    {
        if ($item->transactions()->exists()) {
            return back()->with(
                'error',
                'Barang tidak dapat dihapus karena memiliki riwayat transaksi.'
            );
        }

        if ($item->stockOpnameItems()->exists()) {
            return back()->with(
                'error',
                'Barang tidak dapat dihapus karena memiliki riwayat Stock Opname.'
            );
        }

        $item->delete();

        return redirect()
            ->route('inventory.items.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}
