<?php

namespace App\Http\Controllers;

use App\Models\Period;
use App\Models\Assessment;
use App\Models\Branch;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $periods = Period::orderByDesc('start_date')->get();
        
        $reportData = [];
        
        foreach ($periods as $period) {
            $assessments = Assessment::where('period_id', $period->id)->where('status', 'submitted');
            $totalAssessed = $assessments->count();
            $avgScore = $totalAssessed > 0 ? $assessments->avg('total_score') : 0;
            
            $reportData[] = [
                'period' => $period,
                'total_assessed' => $totalAssessed,
                'avg_score' => $avgScore
            ];
        }

        return view('report.index', compact('reportData'));
    }

    public function show(Period $period)
    {
        $assessments = Assessment::where('period_id', $period->id)
            ->where('status', 'submitted')
            ->with(['assessee.branch', 'assessee.department'])
            ->get();

        $branches = Branch::where('is_active', true)->get();
        
        $reportByBranch = [];
        $distribution = [
            'Sangat Baik' => 0,
            'Baik' => 0,
            'Cukup' => 0,
            'Kurang' => 0,
            'Sangat Kurang' => 0,
        ];
        
        $totalAssessments = $assessments->count();
        $totalKepalaCabang = 0;
        $totalKepalaDivisi = 0;
        $totalKaryawan = 0;

        foreach ($branches as $branch) {
            $branchAssessments = $assessments->where('assessee.branch_id', $branch->id);
            
            $kc = $branchAssessments->where('assessee.role', 'kepala_cabang')->values();
            $kd = $branchAssessments->where('assessee.role', 'kepala_divisi')->values();
            $kr = $branchAssessments->where('assessee.role', 'karyawan')->values();
            
            $totalKepalaCabang += $kc->count();
            $totalKepalaDivisi += $kd->count();
            $totalKaryawan += $kr->count();

            $reportByBranch[$branch->id] = [
                'branch' => $branch,
                'kepala_cabang' => $kc,
                'kepala_divisi' => $kd,
                'karyawan' => $kr,
                'average' => $branchAssessments->count() > 0 ? $branchAssessments->avg('total_score') : 0
            ];
            
            // Calculate distribution
            foreach ($branchAssessments as $ass) {
                $score = $ass->total_score;
                if ($score >= 4.5) $distribution['Sangat Baik']++;
                elseif ($score >= 3.5) $distribution['Baik']++;
                elseif ($score >= 2.5) $distribution['Cukup']++;
                elseif ($score >= 1.5) $distribution['Kurang']++;
                else $distribution['Sangat Kurang']++;
            }
        }
        
        // Calculate percentages
        $distributionPct = [];
        foreach ($distribution as $key => $val) {
            $distributionPct[$key] = $totalAssessments > 0 ? round(($val / $totalAssessments) * 100, 1) : 0;
        }

        return view('report.show', compact(
            'period', 
            'reportByBranch', 
            'distribution', 
            'distributionPct',
            'totalAssessments',
            'totalKepalaCabang',
            'totalKepalaDivisi',
            'totalKaryawan'
        ));
    }
}
