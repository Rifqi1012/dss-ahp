<?php

namespace App\Policies;

use App\Models\User;

class AssessmentPolicy
{
    /**
     * Perform pre-authorization checks.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->role === 'super_admin') {
            return true;
        }
        return null;
    }

    /**
     * Determine whether the user can create an assessment for the given assessee.
     */
    public function create(User $assessor, User $assessee): bool
    {
        // 1. Assessor tidak bisa menilai dirinya sendiri
        if ($assessor->id === $assessee->id) {
            return false;
        }

        // 2. HRD hanya bisa menilai Kepala Cabang (di mana saja) dan Kepala Divisi Pusat
        if ($assessor->role === 'hrd') {
            if ($assessee->role === 'kepala_cabang') {
                return true;
            }
            if ($assessee->role === 'kepala_divisi' && $assessee->branch->is_pusat) {
                return true;
            }
            return false;
        }

        // 3. Kepala Cabang hanya bisa menilai Kepala Divisi di cabangnya sendiri
        if ($assessor->role === 'kepala_cabang') {
            return $assessee->role === 'kepala_divisi' && $assessor->branch_id === $assessee->branch_id;
        }

        // 4. Kepala Divisi hanya bisa menilai Karyawan di divisinya (departemen & cabang yang sama)
        if ($assessor->role === 'kepala_divisi') {
            return $assessee->role === 'karyawan' && 
                   $assessor->branch_id === $assessee->branch_id && 
                   $assessor->department_id === $assessee->department_id;
        }

        // Role lain (direktur, karyawan biasa) tidak bisa menilai siapapun
        return false;
    }
}
