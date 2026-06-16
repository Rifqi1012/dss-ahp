<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\DashboardAnalyticsService;

class DashboardAnalyticsController extends Controller
{
    protected $analyticsService;

    public function __construct(DashboardAnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    public function getData(Request $request)
    {
        $user = $request->user();

        // Security check
        if (!$user->hasAnyRole(['super_admin', 'admin', 'direktur', 'hrd'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $periodId = $request->query('period_id');
        $branchId = $request->query('branch_id');
        $departmentId = $request->query('department_id');

        // Direktur should not filter by department according to rules, but we can just ignore it in service if null
        if ($user->hasRole('direktur')) {
            $departmentId = null; 
        }

        $data = $this->analyticsService->getAnalyticsData($periodId, $branchId, $departmentId);

        return response()->json($data);
    }
}
