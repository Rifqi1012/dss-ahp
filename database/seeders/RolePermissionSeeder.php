<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Define all granular permissions
        $permissions = [
            // Master Data & System
            'manage_branches',
            'manage_departments',
            'manage_positions',
            'manage_employees',
            'manage_users',
            'manage_roles',
            'manage_permissions',
            'manage_settings',
            'view_audit_logs',

            // Dashboards
            'view_admin_dashboard',
            'view_director_dashboard',
            'view_hrd_dashboard',
            'view_branch_dashboard',
            'view_division_dashboard',
            'view_employee_dashboard',

            // KPI & Period
            'manage_periods',
            'manage_kpis',
            'view_kpi_history',

            // Assessment
            'assess_kepala_cabang',
            'assess_kepala_divisi',
            'assess_karyawan',
            'view_assessment_monitoring',
            'view_assessment_results',

            // Reporting
            'view_reports',
            'export_excel',
            'export_pdf',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 2. Define Roles and assign permissions
        
        // Admin: Has all permissions via Gate::before in AuthServiceProvider, but we'll assign the role.
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        
        $hrdRole = Role::firstOrCreate(['name' => 'hrd']);
        $hrdRole->syncPermissions([
            'view_hrd_dashboard',
            'manage_periods',
            'manage_kpis',
            'view_kpi_history',
            'view_assessment_monitoring',
            'view_assessment_results',
            'assess_kepala_cabang',
            'assess_kepala_divisi',
            'assess_karyawan', // added for Karyawan Pusat
            'view_reports',
            'export_excel',
            'export_pdf',
        ]);

        $direkturRole = Role::firstOrCreate(['name' => 'direktur']);
        $direkturRole->syncPermissions([
            'view_director_dashboard',
            'view_reports',
            'export_excel',
            'export_pdf',
            'view_assessment_results',
            'view_kpi_history',
        ]);

        $kepalaCabangRole = Role::firstOrCreate(['name' => 'kepala_cabang']);
        $kepalaCabangRole->syncPermissions([
            'view_branch_dashboard',
            'assess_kepala_divisi',
            'assess_karyawan', // added for Karyawan Cabang
        ]);

        $kepalaDivisiRole = Role::firstOrCreate(['name' => 'kepala_divisi']);
        $kepalaDivisiRole->syncPermissions([
            'view_division_dashboard',
            'assess_karyawan',
        ]);

        $karyawanRole = Role::firstOrCreate(['name' => 'karyawan']);
        $karyawanRole->syncPermissions([
            'view_employee_dashboard',
        ]);

        // 3. Migrate existing users from `users.role` ENUM to Spatie Roles
        $users = User::all();
        foreach ($users as $user) {
            $legacyRole = $user->role;
            if ($legacyRole === 'super_admin') {
                if (!$user->hasRole('admin')) {
                    $user->assignRole('admin');
                }
            } elseif (in_array($legacyRole, ['hrd', 'direktur', 'kepala_cabang', 'kepala_divisi', 'karyawan'])) {
                if (!$user->hasRole($legacyRole)) {
                    $user->assignRole($legacyRole);
                }
            }
        }
    }
}
