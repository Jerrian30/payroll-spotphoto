<?php

namespace App\Http\Controllers;

use App\Models\BusinessUnit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BusinessUnitController extends Controller
{
    public function index(Request $request)
    {
        $query = BusinessUnit::withCount('employees');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where(
                'is_active',
                $request->status === 'active'
            );
        }

        $businessUnits = $query
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('business-units.index', compact('businessUnits'));
    }

    public function create()
    {
        return view('business-units.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:business_units,name'],
            'code' => ['required', 'string', 'max:20', 'unique:business_units,code'],
        ]);

        $validated['is_active'] = true;

        BusinessUnit::create($validated);

        return redirect()
            ->route('business-units.index')
            ->with('success', 'Unit bisnis berhasil ditambahkan.');
    }


public function show(BusinessUnit $businessUnit)
{
    $businessUnit->loadCount('employees');

    $employees = $businessUnit->employees()
        ->with('position')
        ->orderBy('name')
        ->paginate(10);

    return view('business-units.show', compact(
        'businessUnit',
        'employees'
    ));
}


    public function edit(BusinessUnit $businessUnit)
    {
        return view('business-units.edit', compact('businessUnit'));
    }

    public function update(Request $request, BusinessUnit $businessUnit)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('business_units', 'name')->ignore($businessUnit->id),
            ],

            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('business_units', 'code')->ignore($businessUnit->id),
            ],
        ]);

        $businessUnit->update($validated);

        return redirect()
            ->route('business-units.index')
            ->with('success', 'Unit bisnis berhasil diperbarui.');
    }

    public function destroy(BusinessUnit $businessUnit)
    {
        if ($businessUnit->employees()->exists()) {
            return redirect()
                ->route('business-units.index')
                ->with('error', 'Unit bisnis tidak dapat dihapus karena masih memiliki karyawan.');
        }

        $businessUnit->delete();

        return redirect()
            ->route('business-units.index')
            ->with('success', 'Unit bisnis berhasil dihapus.');
    }


public function toggleStatus(BusinessUnit $businessUnit)
{
    $businessUnit->update([
        'is_active' => !$businessUnit->is_active,
    ]);

    $status = $businessUnit->is_active ? 'diaktifkan' : 'dinonaktifkan';

    return redirect()
        ->route('business-units.index')
        ->with('success', "Unit bisnis berhasil {$status}.");
}

}
