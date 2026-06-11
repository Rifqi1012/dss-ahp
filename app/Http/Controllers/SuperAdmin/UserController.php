<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Jabatan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['branch', 'department', 'jabatan']);

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('nik', 'like', '%' . $request->search . '%');
        }

        $users = $query->paginate(15)->withQueryString();
        $branches = Branch::all();

        return view('super_admin.users.index', compact('users', 'branches'));
    }

    public function create()
    {
        $branches = Branch::all();
        $departments = Department::all();
        $jabatans = Jabatan::all();
        
        return view('super_admin.users.create', compact('branches', 'departments', 'jabatans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', Rule::in(['direktur', 'hrd', 'kepala_cabang', 'kepala_divisi', 'karyawan'])],
            'branch_id' => 'required|exists:branches,id',
            'department_id' => 'nullable|exists:departments,id',
            'jabatan_id' => 'nullable|exists:jabatan,id',
            'nik' => 'nullable|string|max:20|unique:users',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'branch_id' => $request->branch_id,
            'department_id' => $request->department_id,
            'jabatan_id' => $request->jabatan_id,
            'nik' => $request->nik,
            'is_active' => true,
        ]);

        return redirect()->route('super_admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $branches = Branch::all();
        $departments = Department::all();
        $jabatans = Jabatan::all();
        
        return view('super_admin.users.edit', compact('user', 'branches', 'departments', 'jabatans'));
    }

    public function update(Request $request, User $user)
    {
        if ($user->role === 'super_admin' && $request->role !== 'super_admin') {
            return back()->with('error', 'Tidak dapat mengubah role super_admin.');
        }

        $roles = ['direktur', 'hrd', 'kepala_cabang', 'kepala_divisi', 'karyawan'];
        if ($user->role === 'super_admin') {
            $roles[] = 'super_admin'; // Allow keeping it if they are already super_admin, though they shouldn't edit themselves via this form usually.
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', Rule::in($roles)],
            'branch_id' => 'required|exists:branches,id',
            'department_id' => 'nullable|exists:departments,id',
            'jabatan_id' => 'nullable|exists:jabatan,id',
            'nik' => ['nullable', 'string', 'max:20', Rule::unique('users')->ignore($user->id)],
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $user->role === 'super_admin' ? 'super_admin' : $request->role, // Force protect super_admin role
            'branch_id' => $request->branch_id,
            'department_id' => $request->department_id,
            'jabatan_id' => $request->jabatan_id,
            'nik' => $request->nik,
        ]);

        return redirect()->route('super_admin.users.index')->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->role === 'super_admin') {
            return back()->with('error', 'Akun Super Admin tidak dapat dihapus.');
        }

        $user->delete();
        return redirect()->route('super_admin.users.index')->with('success', 'User berhasil dihapus.');
    }

    public function resetPassword(Request $request, User $user)
    {
        $user->update([
            'password' => Hash::make('password')
        ]);

        return back()->with('success', 'Password pengguna ' . $user->name . ' berhasil direset menjadi: password');
    }

    public function toggleActive(User $user)
    {
        if ($user->role === 'super_admin') {
            return back()->with('error', 'Akun Super Admin tidak dapat dinonaktifkan.');
        }

        $user->update([
            'is_active' => !$user->is_active
        ]);

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun {$user->name} berhasil {$status}.");
    }
}
