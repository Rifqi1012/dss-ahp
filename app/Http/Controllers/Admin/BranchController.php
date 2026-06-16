<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::orderByDesc('is_pusat')->orderBy('name')->get();
        return view('admin.cabang.index', compact('branches'));
    }

    public function create()
    {
        return view('admin.cabang.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:branches,name'],
            'address' => ['nullable', 'string'],
        ]);

        Branch::create([
            'name' => $validated['name'],
            'address' => $validated['address'] ?? null,
            'is_pusat' => false,
            'is_active' => true,
        ]);

        return redirect()->route('admin.cabang.index')->with('success', 'Cabang baru berhasil ditambahkan.');
    }

    public function edit(Branch $cabang)
    {
        return view('admin.cabang.edit', compact('cabang'));
    }

    public function update(Request $request, Branch $cabang)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('branches', 'name')->ignore($cabang->id)],
            'address' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $cabang->update([
            'name' => $validated['name'],
            'address' => $validated['address'] ?? null,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('admin.cabang.index')->with('success', 'Data cabang berhasil diperbarui.');
    }

    public function destroy(Branch $cabang)
    {
        if ($cabang->is_pusat) {
            return redirect()->route('admin.cabang.index')->with('error', 'Kantor Pusat tidak dapat dinonaktifkan.');
        }

        $cabang->update(['is_active' => false]);

        return redirect()->route('admin.cabang.index')->with('success', 'Cabang berhasil dinonaktifkan.');
    }
}
