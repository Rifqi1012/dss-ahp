<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Jabatan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // BRANCHES
        $pusat = Branch::create(['id' => 1, 'name' => 'Kantor Pusat', 'is_pusat' => true]);
        $cabang = Branch::create(['id' => 2, 'name' => 'Cabang Cilegon', 'is_pusat' => false]);

        // DEPARTMENTS (Pusat branch_id=1)
        $deptsPusat = [
            'Operational', 'Board of Directors', 'Information & Technology',
            'Finance & Accounting', 'Maintenance', 'Corporate Secretary', 'HC & GA'
        ];
        foreach ($deptsPusat as $dept) {
            Department::create(['branch_id' => 1, 'name' => $dept]);
        }

        // DEPARTMENTS (Cilegon branch_id=2)
        $deptsCabang = [
            'Operational', 'Finance & Accounting', 'HC & GA',
            'Maintenance', 'Isotank', 'Warehouse', 'HSE'
        ];
        foreach ($deptsCabang as $dept) {
            Department::create(['branch_id' => 2, 'name' => $dept]);
        }

        // JABATAN
        Jabatan::create(['id' => 1, 'name' => 'Direktur', 'level' => 'atas', 'scope' => 'pusat', 'role_system' => 'direktur']);
        Jabatan::create(['id' => 2, 'name' => 'HRD', 'level' => 'atas', 'scope' => 'pusat', 'role_system' => 'hrd']);
        Jabatan::create(['id' => 3, 'name' => 'Kepala Divisi', 'level' => 'atas', 'scope' => 'pusat', 'role_system' => 'kepala_divisi']);
        Jabatan::create(['id' => 4, 'name' => 'Karyawan/Divisi', 'level' => 'bawah', 'scope' => 'pusat', 'role_system' => 'karyawan']);
        Jabatan::create(['id' => 5, 'name' => 'Kepala Cabang', 'level' => 'atas', 'scope' => 'cabang', 'role_system' => 'kepala_cabang']);
        Jabatan::create(['id' => 6, 'name' => 'Kepala Divisi', 'level' => 'atas', 'scope' => 'cabang', 'role_system' => 'kepala_divisi']);
        Jabatan::create(['id' => 7, 'name' => 'Karyawan/Divisi', 'level' => 'bawah', 'scope' => 'cabang', 'role_system' => 'karyawan']);

        // USERS (akun default)
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@sidomulyo.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'branch_id' => 1,
        ]);

        User::create([
            'name' => 'Direktur Utama',
            'email' => 'direktur@sidomulyo.com',
            'password' => Hash::make('password'),
            'role' => 'direktur',
            'branch_id' => 1,
            'department_id' => 2, // Board of Directors
            'jabatan_id' => 1,
        ]);

        User::create([
            'name' => 'Admin HRD',
            'email' => 'hrd@sidomulyo.com',
            'password' => Hash::make('password'),
            'role' => 'hrd',
            'branch_id' => 1,
            'department_id' => 7, // HC & GA Pusat
            'jabatan_id' => 2,
        ]);

        // EVALUATOR WEIGHTS
        \App\Models\EvaluatorWeight::insert([
            ['target_role' => 'kepala_cabang', 'evaluator_role' => 'hrd', 'weight' => 100],
            ['target_role' => 'kepala_divisi_cabang', 'evaluator_role' => 'hrd', 'weight' => 60],
            ['target_role' => 'kepala_divisi_cabang', 'evaluator_role' => 'kepala_cabang', 'weight' => 40],
            ['target_role' => 'kepala_divisi_pusat', 'evaluator_role' => 'hrd', 'weight' => 100],
            ['target_role' => 'karyawan_cabang', 'evaluator_role' => 'kepala_cabang', 'weight' => 60],
            ['target_role' => 'karyawan_cabang', 'evaluator_role' => 'kepala_divisi', 'weight' => 40],
            ['target_role' => 'karyawan_pusat', 'evaluator_role' => 'hrd', 'weight' => 60],
            ['target_role' => 'karyawan_pusat', 'evaluator_role' => 'kepala_divisi', 'weight' => 40],
        ]);

        $this->call([
            RolePermissionSeeder::class,
        ]);
    }
}
