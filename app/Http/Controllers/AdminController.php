<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Branch;
use App\Models\Period;
use App\Models\Assessment;
use App\Models\Department;

class AdminController extends Controller
{
    public function dashboard()
    {
        // 1. Statistik Total
        $totalKaryawan = User::whereHas('roles', function($q){
            $q->where('name', '!=', 'admin');
        })->count();
        $totalCabang = Branch::count();
        $totalPeriode = Period::count();
        $penilaianSelesai = Assessment::where('status', 'submitted')->count();

        // 2. Data seperti Direktur (Rata-rata skor per cabang dari periode terbaru)
        $latestPeriod = Period::where('status', 'closed')->orderBy('id', 'desc')->first();
        $branchScores = [];
        if ($latestPeriod) {
            $branches = Branch::all();
            foreach ($branches as $branch) {
                // Find users in this branch
                $userIds = User::where('branch_id', $branch->id)->pluck('id');
                // Average score of these users in the latest period
                $avg = Assessment::where('period_id', $latestPeriod->id)
                    ->whereIn('assessee_id', $userIds)
                    ->where('status', 'submitted')
                    ->avg('total_score');
                
                $branchScores[] = [
                    'name' => $branch->name,
                    'avg_score' => $avg ? round($avg, 2) : 0
                ];
            }
        }

        // 3. Progress seperti HRD (Periode berjalan)
        $activePeriod = Period::where('status', 'active')->first();
        $progress = [
            'kepala_cabang' => ['done' => 0, 'total' => 0],
            'kepala_divisi_pusat' => ['done' => 0, 'total' => 0],
            'kepala_divisi_cabang' => ['done' => 0, 'total' => 0],
            'karyawan' => ['done' => 0, 'total' => 0],
        ];

        if ($activePeriod) {
            $assessments = Assessment::where('period_id', $activePeriod->id)->get();
            
            // KC
            $kcIds = User::role('kepala_cabang')->pluck('id')->toArray();
            $progress['kepala_cabang']['total'] = count($kcIds);
            $progress['kepala_cabang']['done'] = $assessments->whereIn('assessee_id', $kcIds)->where('status', 'submitted')->count();

            // KD Pusat
            $kdpIds = User::role('kepala_divisi')->whereHas('branch', function($q) { $q->where('is_pusat', true); })->pluck('id')->toArray();
            $progress['kepala_divisi_pusat']['total'] = count($kdpIds);
            $progress['kepala_divisi_pusat']['done'] = $assessments->whereIn('assessee_id', $kdpIds)->where('status', 'submitted')->count();

            // KD Cabang
            $kdcIds = User::role('kepala_divisi')->whereHas('branch', function($q) { $q->where('is_pusat', false); })->pluck('id')->toArray();
            $progress['kepala_divisi_cabang']['total'] = count($kdcIds);
            $progress['kepala_divisi_cabang']['done'] = $assessments->whereIn('assessee_id', $kdcIds)->where('status', 'submitted')->count();

            // Karyawan
            $kryIds = User::role('karyawan')->pluck('id')->toArray();
            $progress['karyawan']['total'] = count($kryIds);
            $progress['karyawan']['done'] = $assessments->whereIn('assessee_id', $kryIds)->where('status', 'submitted')->count();
        }

        return view('admin.dashboard', compact(
            'totalKaryawan', 'totalCabang', 'totalPeriode', 'penilaianSelesai',
            'latestPeriod', 'branchScores', 'activePeriod', 'progress'
        ));
    }
}
