<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Jabatan;
use App\Services\AccountService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    protected AccountService $accountService;

    public function __construct(AccountService $accountService)
    {
        $this->accountService = $accountService;
    }

    public function index(Request $request)
    {
        $query = User::with(['branch', 'department', 'jabatan'])
            ->where('id', '!=', auth()->id())
            ->whereNotIn('role', ['direktur', 'admin']); // Exclude Direktur and Super Admin from HRD view

        // Filters
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }
        
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('jabatan_id')) {
            $query->where('jabatan_id', $request->jabatan_id);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $employees = $query->orderBy('name')->paginate(15)->withQueryString();

        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        $jabatans = Jabatan::where('is_active', true)->orderBy('name')->get();

        return view('admin.karyawan.index', compact('employees', 'branches', 'jabatans'));
    }

    public function create()
    {
        $branches = Branch::where('is_active', true)->orderByDesc('is_pusat')->orderBy('name')->get();
        return view('admin.karyawan.create', compact('branches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nik' => ['nullable', 'string', 'unique:users,nik'],
            'branch_id' => ['required', 'exists:branches,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'jabatan_id' => ['required', 'exists:jabatan,id'],
            'hire_date' => ['nullable', 'date'],
        ]);

        $user = $this->accountService->createAccount($validated);

        // Flash data for modal success
        session()->flash('account_created', [
            'name' => $user->name,
            'email' => $user->email,
            'password' => 'password',
            'role' => str_replace('_', ' ', $user->role)
        ]);

        return redirect()->route('admin.karyawan.index');
    }

    public function show(User $karyawan)
    {
        $karyawan->load(['branch', 'department', 'jabatan']);
        return view('admin.karyawan.show', compact('karyawan'));
    }

    public function edit(User $karyawan)
    {
        $branches = Branch::where('is_active', true)->orderByDesc('is_pusat')->orderBy('name')->get();
        return view('admin.karyawan.edit', compact('karyawan', 'branches'));
    }

    public function update(Request $request, User $karyawan)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nik' => ['nullable', 'string', Rule::unique('users', 'nik')->ignore($karyawan->id)],
            'branch_id' => ['required', 'exists:branches,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'jabatan_id' => ['required', 'exists:jabatan,id'],
            'hire_date' => ['nullable', 'date'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        // If jabatan changes, update the role
        if ($karyawan->jabatan_id != $validated['jabatan_id']) {
            $newJabatan = Jabatan::find($validated['jabatan_id']);
            $karyawan->role = $newJabatan->role_system;
        }

        $karyawan->fill([
            'name' => $validated['name'],
            'nik' => $validated['nik'],
            'branch_id' => $validated['branch_id'],
            'department_id' => $validated['department_id'],
            'jabatan_id' => $validated['jabatan_id'],
            'hire_date' => $validated['hire_date'],
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        $karyawan->save();

        return redirect()->route('admin.karyawan.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function resetPassword(User $user)
    {
        $user->update(['password' => Hash::make('password')]);
        return redirect()->back()->with('success', 'Password berhasil direset menjadi: password');
    }

    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        
        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->back()->with('success', "Akun berhasil $status.");
    }
}
