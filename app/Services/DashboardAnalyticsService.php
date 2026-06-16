<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\Period;
use App\Models\Branch;

class DashboardAnalyticsService
{
    private function baseQuery($periodId = null, $branchId = null, $departmentId = null)
    {
        $q = DB::table('final_assessments')
            ->join('users', 'final_assessments.assessee_id', '=', 'users.id')
            ->where('final_assessments.status', 'completed');

        if ($periodId) {
            $q->where('final_assessments.period_id', $periodId);
        }

        if ($branchId) {
            $q->where('final_assessments.branch_id', $branchId);
        }

        if ($departmentId) {
            $q->where('users.department_id', $departmentId);
        }

        return $q;
    }

    public function getAnalyticsData($periodId, $branchId = null, $departmentId = null)
    {
        return [
            'summary' => $this->getKpiSummary($periodId, $branchId, $departmentId),
            'distribution' => $this->getScoreDistribution($periodId, $branchId, $departmentId),
            'trend' => $this->getTrendData($branchId, $departmentId),
            'topEmployees' => $this->getTopEmployees($periodId, $branchId, $departmentId),
            'branchComparison' => $this->getBranchComparison($periodId, $departmentId), // Branch chart ignores branch filter to compare branches
            'categoryComposition' => $this->getCategoryComposition($periodId, $branchId, $departmentId),
        ];
    }

    private function getKpiSummary($periodId, $branchId, $departmentId)
    {
        // Total Karyawan Dinilai, Rata-rata Nilai, Nilai Tertinggi, Nilai Terendah
        $result = $this->baseQuery($periodId, $branchId, $departmentId)
            ->selectRaw('COUNT(*) as total_assessed, AVG(final_score) as avg_score, MAX(final_score) as max_score, MIN(final_score) as min_score')
            ->first();

        // Best Branch
        $bestBranchQuery = $this->baseQuery($periodId, null, $departmentId)
            ->selectRaw('final_assessments.branch_id, AVG(final_score) as avg_score')
            ->groupBy('final_assessments.branch_id')
            ->orderByDesc('avg_score')
            ->first();

        $bestBranchName = '-';
        if ($bestBranchQuery && $bestBranchQuery->branch_id) {
            $branch = Branch::find($bestBranchQuery->branch_id);
            if ($branch) {
                $bestBranchName = $branch->name;
            }
        }

        return [
            'totalAssessed' => $result->total_assessed ?? 0,
            'avgScore' => $result->avg_score ? round(($result->avg_score / 5) * 100, 2) : 0,
            'maxScore' => $result->max_score ? round(($result->max_score / 5) * 100, 2) : 0,
            'minScore' => $result->min_score ? round(($result->min_score / 5) * 100, 2) : 0,
            'bestBranch' => $bestBranchName,
        ];
    }

    private function getScoreDistribution($periodId, $branchId, $departmentId)
    {
        // Score: 90-100, 80-89, 70-79, 60-69, <60
        // Convert score: score_100 = (final_score / 5) * 100

        $records = $this->baseQuery($periodId, $branchId, $departmentId)
            ->selectRaw('((final_score / 5) * 100) as score_100')
            ->pluck('score_100');

        $distribution = [
            '90 - 100' => 0,
            '80 - 89' => 0,
            '70 - 79' => 0,
            '60 - 69' => 0,
            '< 60' => 0,
        ];

        foreach ($records as $score) {
            if ($score >= 90) $distribution['90 - 100']++;
            elseif ($score >= 80) $distribution['80 - 89']++;
            elseif ($score >= 70) $distribution['70 - 79']++;
            elseif ($score >= 60) $distribution['60 - 69']++;
            else $distribution['< 60']++;
        }

        return [
            'labels' => array_keys($distribution),
            'data' => array_values($distribution),
        ];
    }

    private function getTopEmployees($periodId, $branchId, $departmentId, $limit = 10)
    {
        $top = $this->baseQuery($periodId, $branchId, $departmentId)
            ->select('users.name', DB::raw('((final_score / 5) * 100) as score_100'))
            ->orderByDesc('final_score')
            ->limit($limit)
            ->get();

        return [
            'labels' => $top->pluck('name')->toArray(),
            'data' => $top->pluck('score_100')->map(function($val) { return round($val, 2); })->toArray(),
        ];
    }

    private function getBranchComparison($periodId, $departmentId)
    {
        // Rata-rata per cabang
        $branches = $this->baseQuery($periodId, null, $departmentId)
            ->join('branches', 'final_assessments.branch_id', '=', 'branches.id')
            ->select('branches.name', DB::raw('AVG(final_score) as avg_score'))
            ->groupBy('final_assessments.branch_id', 'branches.name')
            ->orderByDesc('avg_score')
            ->get();

        return [
            'labels' => $branches->pluck('name')->toArray(),
            'data' => $branches->pluck('avg_score')->map(function($val) { return round(($val / 5) * 100, 2); })->toArray(),
        ];
    }

    private function getCategoryComposition($periodId, $branchId, $departmentId)
    {
        // Sangat Baik (90-100), Baik (80-89), Cukup (70-79), Kurang (<70)
        $records = $this->baseQuery($periodId, $branchId, $departmentId)
            ->selectRaw('((final_score / 5) * 100) as score_100')
            ->pluck('score_100');

        $composition = [
            'Sangat Baik' => 0,
            'Baik' => 0,
            'Cukup' => 0,
            'Kurang' => 0,
        ];

        foreach ($records as $score) {
            if ($score >= 90) $composition['Sangat Baik']++;
            elseif ($score >= 80) $composition['Baik']++;
            elseif ($score >= 70) $composition['Cukup']++;
            else $composition['Kurang']++;
        }

        return [
            'labels' => array_keys($composition),
            'data' => array_values($composition),
        ];
    }

    private function getTrendData($branchId, $departmentId)
    {
        // All periods in chronological order
        $periods = Period::orderBy('start_date')->get();

        $labels = [];
        $data = [];

        foreach ($periods as $period) {
            $avg = $this->baseQuery($period->id, $branchId, $departmentId)
                ->avg('final_score') ?? 0;
            
            $labels[] = $period->name;
            $data[] = round(($avg / 5) * 100, 2);
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }
}
