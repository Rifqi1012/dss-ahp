<?php

namespace App\Policies;

use App\Models\User;

class AssessmentPolicy
{
    /**
     * Determine whether the user can create an assessment for the given assessee.
     */
    public function create(User $assessor, User $assessee): bool
    {
        if ($assessor->id === $assessee->id) {
            return false;
        }

        if ($assessee->role === 'kepala_cabang' && $assessor->can('assess_kepala_cabang')) {
            return true;
        }

        if ($assessee->role === 'kepala_divisi' && $assessor->can('assess_kepala_divisi')) {
            if ($assessor->hasRole('hrd')) {
                return true;
            }
            if ($assessor->hasRole('kepala_cabang')) {
                return $assessor->branch_id === $assessee->branch_id;
            }
        }

        if ($assessee->role === 'karyawan' && $assessor->can('assess_karyawan')) {
            if ($assessor->hasRole('hrd')) {
                return $assessee->branch->is_pusat;
            }
            if ($assessor->hasRole('kepala_cabang')) {
                return $assessor->branch_id === $assessee->branch_id;
            }
            if ($assessor->hasRole('kepala_divisi')) {
                return $assessor->branch_id === $assessee->branch_id && 
                       $assessor->department_id === $assessee->department_id;
            }
        }

        return false;
    }
}
