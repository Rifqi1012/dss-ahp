<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JabatanController extends Controller
{
    public function index()
    {
        // Load jabatan beserta count user yang menggunakannya dan aktif
        $jabatans = Jabatan::withCount(['users' => function ($query) {
            $query->where('is_active', true);
        }])->orderBy('name')->get();

        $pusatJabatans = $jabatans->filter(function ($jabatan) {
            return in_array($jabatan->scope, ['pusat', 'all']);
        });

        $cabangJabatans = $jabatans->filter(function ($jabatan) {
            return in_array($jabatan->scope, ['cabang', 'all']);
        });

        return view('admin.jabatan.index', compact('pusatJabatans', 'cabangJabatans'));
    }

    public function create()
    {
        return view('admin.jabatan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'level' => ['required', Rule::in(['atas', 'bawah'])],
            'scope' => ['required', Rule::in(['pusat', 'cabang', 'all'])],
            'role_system' => ['required', Rule::in(['admin', 'direktur', 'hrd', 'kepala_cabang', 'kepala_divisi', 'karyawan'])],
            'description' => ['nullable', 'string'],
        ]);

        Jabatan::create([
            'name' => $validated['name'],
            'level' => $validated['level'],
            'scope' => $validated['scope'],
            'role_system' => $validated['role_system'],
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('admin.jabatan.index')->with('success', 'Jabatan baru berhasil ditambahkan.');
    }

    public function edit(Jabatan $jabatan)
    {
        return view('admin.jabatan.edit', compact('jabatan'));
    }

    public function update(Request $request, Jabatan $jabatan)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'level' => ['required', Rule::in(['atas', 'bawah'])],
            'scope' => ['required', Rule::in(['pusat', 'cabang', 'all'])],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $jabatan->update([
            'name' => $validated['name'],
            'level' => $validated['level'],
            'scope' => $validated['scope'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('admin.jabatan.index')->with('success', 'Data jabatan berhasil diperbarui.');
    }

    public function destroy(Jabatan $jabatan)
    {
        // Cek apakah masih ada user aktif yang menggunakan jabatan ini
        $activeUsersCount = User::where('jabatan_id', $jabatan->id)->where('is_active', true)->count();
        
        if ($activeUsersCount > 0) {
            return redirect()->route('admin.jabatan.index')->with('error', "Jabatan tidak dapat dinonaktifkan karena masih digunakan oleh {$activeUsersCount} karyawan aktif.");
        }

        $jabatan->update(['is_active' => false]);
        return redirect()->route('admin.jabatan.index')->with('success', 'Jabatan berhasil dinonaktifkan.');
    }
}
