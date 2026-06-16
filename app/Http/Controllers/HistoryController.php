<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Period;
use App\Models\Branch;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $periodId = $request->query('period_id');
        $branchId = $request->query('branch_id');
        $role = $request->query('role');
        $search = $request->query('search');

        $query = \App\Models\FinalAssessment::with(['assessee.branch', 'period'])
            ->where('status', 'completed');

        if ($periodId) {
            $query->where('period_id', $periodId);
        }
        
        if ($branchId) {
            $query->whereHas('assessee', function($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            });
        }
        
        if ($role) {
            $query->whereHas('assessee', function($q) use ($role) {
                $q->where('role', $role);
            });
        }
        
        if ($search) {
            $query->whereHas('assessee', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $histories = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        
        $periods = Period::orderByDesc('start_date')->get();
        $branches = Branch::orderBy('name')->get();

        return view('history.index', compact('histories', 'periods', 'branches', 'periodId', 'branchId', 'role', 'search'));
    }
}
