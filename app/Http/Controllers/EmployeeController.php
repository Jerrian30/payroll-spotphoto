<?php

namespace App\Http\Controllers;

use App\Models\BusinessUnit;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with(['businessUnit', 'position']);

        if ($request->filled('business_unit_id')) {
            $query->where('business_unit_id', $request->business_unit_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $employees = $query->latest()->paginate(10)->withQueryString();

        $businessUnits = BusinessUnit::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('employees.index', compact(
            'employees',
            'businessUnits'
        ));
    }

    public function create()
    {
        $businessUnits = BusinessUnit::where('is_active', true)
            ->orderBy('name')
            ->get();

        $positions = Position::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('employees.create', compact(
            'businessUnits',
            'positions'
        ));
    }


    public function store(Request $request)
    {
        // Menghilangkan titik pemisah ribuan sebelum validasi.
        $request->merge([
            'weekday_rate' => preg_replace('/\D/', '', $request->weekday_rate ?? ''),
            'weekend_rate' => preg_replace('/\D/', '', $request->weekend_rate ?? ''),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'business_unit_id' => ['required', 'exists:business_units,id'],
            'position_id' => ['required', 'exists:positions,id'],
            'weekday_rate' => ['required', 'integer', 'min:0'],
            'weekend_rate' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        do {
            $employeeCode = 'EMP-' . strtoupper(Str::random(8));
        } while (Employee::where('employee_code', $employeeCode)->exists());

        $validated['employee_code'] = $employeeCode;

        Employee::create($validated);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data karyawan berhasil ditambahkan.');
    }


    public function show(Employee $employee)
    {
        $employee->load(['businessUnit', 'position']);

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $businessUnits = BusinessUnit::where('is_active', true)
            ->orderBy('name')
            ->get();

        $positions = Position::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('employees.edit', compact(
            'employee',
            'businessUnits',
            'positions'
        ));
    }



    public function update(Request $request, Employee $employee)
    {
        // Menghilangkan titik pemisah ribuan sebelum validasi.
        $request->merge([
            'weekday_rate' => preg_replace('/\D/', '', $request->weekday_rate ?? ''),
            'weekend_rate' => preg_replace('/\D/', '', $request->weekend_rate ?? ''),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'business_unit_id' => [
                'required',
                'exists:business_units,id',
            ],

            'position_id' => [
                'required',
                'exists:positions,id',
            ],

            'weekday_rate' => [
                'required',
                'integer',
                'min:0',
            ],

            'weekend_rate' => [
                'required',
                'integer',
                'min:0',
            ],

            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ]);

        // Kode karyawan tidak diubah saat proses edit.
        $employee->update($validated);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }



    public function destroy(Employee $employee)
    {
        $employee->update([
            'status' => 'inactive',
        ]);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Karyawan berhasil dinonaktifkan.');
    }
}
