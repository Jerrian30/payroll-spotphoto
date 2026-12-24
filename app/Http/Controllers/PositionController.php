<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PositionController extends Controller
{
    // Daftar jabatan
    public function index(Request $request)
    {
        $query = Position::withCount('employees');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $positions = $query
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('positions.index', compact('positions'));
    }

    // Form tambah jabatan
    public function create()
    {
        return view('positions.create');
    }

    // Simpan jabatan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:positions,name'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['is_active'] = true;

        Position::create($validated);

        return redirect()
            ->route('positions.index')
            ->with('success', 'Jabatan berhasil ditambahkan.');
    }

    // Detail jabatan
    public function show(Position $position)
    {
        $position->loadCount('employees');

        return view('positions.show', compact('position'));
    }

    // Form edit jabatan
    public function edit(Position $position)
    {
        return view('positions.edit', compact('position'));
    }

    // Update jabatan
    public function update(Request $request, Position $position)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('positions', 'name')->ignore($position->id),
            ],
            'description' => ['nullable', 'string'],
        ]);

        $position->update($validated);

        return redirect()
            ->route('positions.index')
            ->with('success', 'Jabatan berhasil diperbarui.');
    }

    // Nonaktifkan jabatan
    
    public function destroy(Position $position)
    {
        if ($position->employees()->exists()) {
            return redirect()
                ->route('positions.index')
                ->with('error', 'Jabatan tidak dapat dihapus karena masih digunakan oleh karyawan.');
        }

        $position->delete();

        return redirect()
            ->route('positions.index')
            ->with('success', 'Jabatan berhasil dihapus.');
    }

    
}
