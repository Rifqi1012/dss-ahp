<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'direktur') {
            return redirect('/direktur/dashboard');
        } elseif ($user->role === 'hrd') {
            return redirect('/hrd/dashboard');
        } elseif ($user->role === 'kepala_cabang') {
            return redirect('/kepala-cabang/dashboard');
        } elseif ($user->role === 'kepala_divisi') {
            return redirect('/kepala-divisi/dashboard');
        } elseif ($user->role === 'karyawan') {
            return redirect()->route('assessment.my-results');
        }

        return abort(403, 'Akses tidak sah.');
    }

    public function hrd(Request $request)
    {
        $user = $request->user();
        if ($user->role !== 'hrd') return abort(403);

        $totalEmployees = \App\Models\User::where('is_active', true)->whereIn('role', ['karyawan', 'kepala_divisi', 'kepala_cabang'])->count();
        $activeBranches = \App\Models\Branch::where('is_active', true)->count();
        
        $activePeriod = \App\Models\Period::where('status', 'active')->first();
        
        $progress = [
            'kepala_cabang' => ['total' => 0, 'assessed' => 0],
            'kepala_divisi_pusat' => ['total' => 0, 'assessed' => 0],
            'kepala_divisi_cabang' => ['total' => 0, 'assessed' => 0],
            'karyawan' => ['total' => 0, 'assessed' => 0],
        ];
        
        $unassessedKepalaCabang = collect();

        if ($activePeriod) {
            // Totals
            $progress['kepala_cabang']['total'] = \App\Models\User::where('is_active', true)->where('role', 'kepala_cabang')->count();
            
            $progress['kepala_divisi_pusat']['total'] = \App\Models\User::where('is_active', true)
                ->where('role', 'kepala_divisi')
                ->whereHas('branch', function($q) { $q->where('is_pusat', true); })
                ->count();
                
            $progress['kepala_divisi_cabang']['total'] = \App\Models\User::where('is_active', true)
                ->where('role', 'kepala_divisi')
                ->whereHas('branch', function($q) { $q->where('is_pusat', false); })
                ->count();
                
            $progress['karyawan']['total'] = \App\Models\User::where('is_active', true)->where('role', 'karyawan')->count();

            // Assessed
            $assessments = \App\Models\Assessment::where('period_id', $activePeriod->id)
                ->where('status', 'submitted')
                ->with('assessee.branch')
                ->get();

            foreach ($assessments as $ass) {
                $role = $ass->assessee->role;
                $isPusat = $ass->assessee->branch->is_pusat;
                
                if ($role === 'kepala_cabang') {
                    $progress['kepala_cabang']['assessed']++;
                } elseif ($role === 'kepala_divisi') {
                    if ($isPusat) $progress['kepala_divisi_pusat']['assessed']++;
                    else $progress['kepala_divisi_cabang']['assessed']++;
                } elseif ($role === 'karyawan') {
                    $progress['karyawan']['assessed']++;
                }
            }

            // Unassessed Kepala Cabang (for HRD to assess)
            $assessedKcIds = $assessments->where('assessee.role', 'kepala_cabang')->pluck('assessee_id')->toArray();
            $unassessedKepalaCabang = \App\Models\User::where('is_active', true)
                ->where('role', 'kepala_cabang')
                ->whereNotIn('id', $assessedKcIds)
                ->with('branch')
                ->get();
        }

        return view('hrd.dashboard', compact('totalEmployees', 'activeBranches', 'activePeriod', 'progress', 'unassessedKepalaCabang'));
    }

    public function direktur(Request $request)
    {
        $user = $request->user();
        if ($user->role !== 'direktur') return abort(403);

        $activePeriod = \App\Models\Period::where('status', 'active')->first();
        $lastClosedPeriod = \App\Models\Period::where('status', 'closed')->orderByDesc('id')->first();

        $branchAverages = [];
        $topEmployees = collect();
        $roleAverages = [];

        if ($lastClosedPeriod) {
            $assessments = \App\Models\Assessment::where('period_id', $lastClosedPeriod->id)
                ->where('status', 'submitted')
                ->with(['assessee.branch', 'assessee.department'])
                ->get();

            $branches = \App\Models\Branch::all();
            
            foreach ($branches as $branch) {
                $branchAssessments = $assessments->where('assessee.branch_id', $branch->id);
                $avg = $branchAssessments->avg('total_score') ?? 0;
                $branchAverages[] = [
                    'branch' => $branch,
                    'average' => $avg,
                    'count' => $branchAssessments->count()
                ];
            }

            $topEmployees = $assessments->sortByDesc('total_score')->take(5);

            $roles = ['kepala_cabang', 'kepala_divisi', 'karyawan'];
            foreach ($roles as $r) {
                $roleAvg = $assessments->where('assessee.role', $r)->avg('total_score') ?? 0;
                $roleAverages[$r] = $roleAvg;
            }
        }

        return view('direktur.dashboard', compact('activePeriod', 'lastClosedPeriod', 'branchAverages', 'topEmployees', 'roleAverages'));
    }
}
