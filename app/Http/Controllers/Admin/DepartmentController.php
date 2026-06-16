<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $branchId = $request->query('branch_id');

        $query = Department::with('branch')->orderBy('name');

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $departments = $query->get();
        $branches = Branch::where('is_active', true)->orderByDesc('is_pusat')->orderBy('name')->get();

        return view('admin.departemen.index', compact('departments', 'branches', 'branchId'));
    }

    public function create()
    {
        $branches = Branch::where('is_active', true)->orderByDesc('is_pusat')->orderBy('name')->get();
        return view('admin.departemen.create', compact('branches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'name' => [
                'required', 
                'string', 
                'max:100',
                Rule::unique('departments')->where(function ($query) use ($request) {
                    return $query->where('branch_id', $request->branch_id);
                })
            ],
        ], [
            'name.unique' => 'Nama departemen sudah ada di cabang ini.',
        ]);

        Department::create([
            'branch_id' => $validated['branch_id'],
            'name' => $validated['name'],
            'is_active' => true,
        ]);

        return redirect()->route('admin.departemen.index')->with('success', 'Departemen baru berhasil ditambahkan.');
    }

    public function edit(Department $departemen)
    {
        $branches = Branch::where('is_active', true)->orderByDesc('is_pusat')->orderBy('name')->get();
        return view('admin.departemen.edit', compact('departemen', 'branches'));
    }

    public function update(Request $request, Department $departemen)
    {
        $validated = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'name' => [
                'required', 
                'string', 
                'max:100',
                Rule::unique('departments')->where(function ($query) use ($request) {
                    return $query->where('branch_id', $request->branch_id);
                })->ignore($departemen->id)
            ],
            'is_active' => ['sometimes', 'boolean'],
        ], [
            'name.unique' => 'Nama departemen sudah ada di cabang ini.',
        ]);

        $departemen->update([
            'branch_id' => $validated['branch_id'],
            'name' => $validated['name'],
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('admin.departemen.index')->with('success', 'Data departemen berhasil diperbarui.');
    }

    public function destroy(Department $departemen)
    {
        $departemen->update(['is_active' => false]);
        return redirect()->route('admin.departemen.index')->with('success', 'Departemen berhasil dinonaktifkan.');
    }
}
