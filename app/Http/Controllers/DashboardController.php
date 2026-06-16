<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('admin') || in_array($user->role, ['super_admin', 'admin'])) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('direktur') || $user->role === 'direktur') {
            return redirect('/direktur/dashboard');
        } elseif ($user->hasRole('hrd') || $user->role === 'hrd') {
            return redirect('/hrd/dashboard');
        } elseif ($user->hasRole('kepala_cabang') || $user->role === 'kepala_cabang') {
            return redirect('/kepala-cabang/dashboard');
        } elseif ($user->hasRole('kepala_divisi') || $user->role === 'kepala_divisi') {
            return redirect('/kepala-divisi/dashboard');
        } elseif ($user->hasRole('karyawan') || $user->role === 'karyawan') {
            return redirect()->route('karyawan.dashboard');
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
            $finalAssessments = \App\Models\FinalAssessment::where('period_id', $activePeriod->id)
                ->where('status', 'completed')
                ->with('assessee.branch')
                ->get();

            foreach ($finalAssessments as $ass) {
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

            // Antrean Penilaian HRD
            $assessedByHrdIds = \App\Models\Assessment::where('period_id', $activePeriod->id)
                ->where('assessor_id', $user->id)
                ->pluck('assessee_id')->toArray();
                
            $hrdAssessableUsers = app(\App\Services\AssessmentService::class)->getAssessableUsers($user);
            $unassessedByHRD = collect();
            foreach ($hrdAssessableUsers as $u) {
                if (!in_array($u->id, $assessedByHrdIds)) {
                    $unassessedByHRD->push($u);
                }
            }
        }
        $periods = \App\Models\Period::orderByDesc('start_date')->get();
        $branches = \App\Models\Branch::where('is_active', true)->orderBy('name')->get();

        return view('hrd.dashboard', compact('totalEmployees', 'activeBranches', 'activePeriod', 'progress', 'unassessedByHRD', 'periods', 'branches'));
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
            $assessments = \App\Models\FinalAssessment::where('period_id', $lastClosedPeriod->id)
                ->where('status', 'completed')
                ->with(['assessee.branch', 'assessee.department'])
                ->get();

            $branches = \App\Models\Branch::all();
            
            foreach ($branches as $branch) {
                $branchAssessments = $assessments->where('assessee.branch_id', $branch->id);
                $avg = $branchAssessments->avg('final_score') ?? 0;
                $branchAverages[] = [
                    'branch' => $branch,
                    'average' => $avg,
                    'count' => $branchAssessments->count()
                ];
            }

            $topEmployees = $assessments->sortByDesc('final_score')->take(5);

            $roles = ['kepala_cabang', 'kepala_divisi', 'karyawan'];
            foreach ($roles as $r) {
                $roleAvg = $assessments->where('assessee.role', $r)->avg('final_score') ?? 0;
                $roleAverages[$r] = $roleAvg;
            }
        }
        $periods = \App\Models\Period::orderByDesc('start_date')->get();
        $branches = \App\Models\Branch::where('is_active', true)->orderBy('name')->get();

        return view('direktur.dashboard', compact('activePeriod', 'lastClosedPeriod', 'branchAverages', 'topEmployees', 'roleAverages', 'periods', 'branches'));
    }
}
