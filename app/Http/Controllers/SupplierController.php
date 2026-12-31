<?php

namespace App\Http\Controllers;

use App\Models\BusinessUnit;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::with('businessUnit');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('business_unit_id')) {
            $query->where('business_unit_id', $request->business_unit_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $suppliers = $query
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $businessUnits = BusinessUnit::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('inventory.suppliers.index', compact(
            'suppliers',
            'businessUnits'
        ));
    }

    public function create()
    {
        $businessUnits = BusinessUnit::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('inventory.suppliers.create', compact(
            'businessUnits'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_unit_id' => [
                'required',
                'exists:business_units,id',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'contact_person' => [
                'nullable',
                'string',
                'max:255',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
            ],
            'address' => [
                'nullable',
                'string',
            ],
            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        $validated['is_active'] = true;

        Supplier::create($validated);

        return redirect()
            ->route('inventory.suppliers.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit(Supplier $supplier)
    {
        $businessUnits = BusinessUnit::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('inventory.suppliers.edit', compact(
            'supplier',
            'businessUnits'
        ));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'business_unit_id' => [
                'required',
                'exists:business_units,id',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'contact_person' => [
                'nullable',
                'string',
                'max:255',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
            ],
            'address' => [
                'nullable',
                'string',
            ],
            'notes' => [
                'nullable',
                'string',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        $supplier->update($validated);

        return redirect()
            ->route('inventory.suppliers.index')
            ->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->transactions()->exists()) {
            return back()->with(
                'error',
                'Supplier tidak dapat dihapus karena sudah digunakan dalam transaksi barang masuk.'
            );
        }

        $supplier->delete();

        return redirect()
            ->route('inventory.suppliers.index')
            ->with('success', 'Supplier berhasil dihapus.');
    }
}
