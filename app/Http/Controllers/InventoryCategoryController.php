<?php

namespace App\Http\Controllers;

use App\Models\BusinessUnit;
use App\Models\InventoryCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InventoryCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryCategory::with('businessUnit');

        if ($request->filled('business_unit_id')) {
            $query->where('business_unit_id', $request->business_unit_id);
        }

        $categories = $query
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $businessUnits = BusinessUnit::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('inventory.categories.index', compact(
            'categories',
            'businessUnits'
        ));
    }

    public function create()
    {
        $businessUnits = BusinessUnit::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('inventory.categories.create', compact(
            'businessUnits'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_unit_id' => [
                'required',
                'exists:business_units,id'
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('inventory_categories', 'name')
                    ->where('business_unit_id', $request->business_unit_id),
            ],
            'description' => ['nullable', 'string'],
        ]);

        InventoryCategory::create($validated);

        return redirect()
            ->route('inventory.categories.index')
            ->with('success', 'Kategori barang berhasil ditambahkan.');
    }

    public function edit(InventoryCategory $category)
    {
        $businessUnits = BusinessUnit::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('inventory.categories.edit', compact(
            'category',
            'businessUnits'
        ));
    }

    public function update(Request $request, InventoryCategory $category)
    {
        $validated = $request->validate([
            'business_unit_id' => [
                'required',
                'exists:business_units,id'
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('inventory_categories', 'name')
                    ->where('business_unit_id', $request->business_unit_id)
                    ->ignore($category->id),
            ],
            'description' => ['nullable', 'string'],
        ]);

        $category->update($validated);

        return redirect()
            ->route('inventory.categories.index')
            ->with('success', 'Kategori barang berhasil diperbarui.');
    }

    public function destroy(InventoryCategory $category)
    {
        if ($category->items()->exists()) {
            return back()->with(
                'error',
                'Kategori tidak dapat dihapus karena masih digunakan oleh barang.'
            );
        }

        $category->delete();

        return redirect()
            ->route('inventory.categories.index')
            ->with('success', 'Kategori barang berhasil dihapus.');
    }
}
