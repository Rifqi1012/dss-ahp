<?php

namespace App\Services;

use App\Models\User;
use App\Models\Branch;
use App\Models\Assessment;
use App\Models\AssessmentDetail;
use App\Models\Period;
use Illuminate\Database\Eloquent\Collection;

class AssessmentService
{
    /**
     * Get list of users that can be assessed by the given assessor.
     */
    public function getAssessableUsers(User $assessor): Collection
    {
        $query = User::where('is_active', true)
                     ->where('id', '!=', $assessor->id);

        switch ($assessor->role) {
            case 'hrd':
                // HRD in PUSAT assesses:
                // 1. All 'kepala_cabang' everywhere
                // 2. All 'kepala_divisi' where branch is pusat
                $pusatBranch = Branch::where('is_pusat', true)->first();
                $pusatId = $pusatBranch ? $pusatBranch->id : null;
                
                $query->where(function ($q) use ($pusatId) {
                    $q->where('role', 'kepala_cabang')
                      ->orWhere(function ($q2) use ($pusatId) {
                          $q2->where('role', 'kepala_divisi')
                             ->where('branch_id', $pusatId);
                      });
                });
                break;

            case 'kepala_cabang':
                // Kepala Cabang assesses:
                // All 'kepala_divisi' in the same branch
                $query->where('role', 'kepala_divisi')
                      ->where('branch_id', $assessor->branch_id);
                break;

            case 'kepala_divisi':
                // Kepala Divisi assesses:
                // All 'karyawan' in the same branch AND department
                $query->where('role', 'karyawan')
                      ->where('branch_id', $assessor->branch_id)
                      ->where('department_id', $assessor->department_id);
                break;

            default:
                // Karyawan or Direktur cannot assess anyone (or direktur is just read-only)
                return new Collection();
        }

        return $query->with(['branch', 'department', 'jabatan'])->get();
    }

    /**
     * Calculate total score for an assessment based on AHP weights.
     * Scale 1-5 final.
     */
    public function calculateScore(Assessment $assessment): float
    {
        $assessment->load(['details.kpiSubcriteria.kpiCriteria', 'kpiTemplate.kpiCriteria.kpiSubcriteria']);
        
        $totalScore = 0.0;

        // Hitung total bobot semua subkriteria (global normalization)
        $totalBobot = 0.0;
        if ($assessment->kpiTemplate) {
            foreach ($assessment->kpiTemplate->kpiCriteria as $crit) {
                foreach ($crit->kpiSubcriteria as $sub) {
                    $totalBobot += $sub->ahp_weight;
                }
            }
        }

        if ($totalBobot == 0) {
            $totalBobot = 1; // Mencegah pembagian dengan nol
        }

        foreach ($assessment->details as $detail) {
            $subcriteria = $detail->kpiSubcriteria;
            $subWeight = $subcriteria->ahp_weight ?? 0;

            // Normalisasi bobot terhadap total bobot semua subkriteria
            $normalizedWeight = $subWeight / $totalBobot;

            // Weighted score for this single indicator
            $weightedScore = $detail->score * $normalizedWeight;
            
            // Save local weighted score to detail
            $detail->update(['weighted_score' => $weightedScore]);

            $totalScore += $weightedScore;
        }

        // We do NOT multiply by 5, because the scores are already 1-5, and sum of weights = 1.0.
        // Therefore, the max possible totalScore is 5.0.

        $assessment->update([
            'total_score' => $totalScore,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        return $totalScore;
    }

    /**
     * Determine which KPI template type applies to the assessee.
     */
    public function getKpiTypeForUser(User $assessee): string
    {
        if (in_array($assessee->role, ['kepala_cabang', 'kepala_divisi'])) {
            return 'atas';
        }

        return 'bawah';
    }

    /**
     * Get the category text for a given score.
     */
    public static function getCategory($score): string
    {
        if ($score >= 4.5) return 'Sangat Baik';
        if ($score >= 3.5) return 'Baik';
        if ($score >= 2.5) return 'Cukup';
        if ($score >= 1.5) return 'Kurang';
        return 'Sangat Kurang';
    }
}
