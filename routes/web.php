<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AssessmentController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    // Admin Domain
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard')->middleware('permission:view_admin_dashboard');
        
        Route::resource('users', App\Http\Controllers\Admin\UserController::class)->middleware('permission:manage_users');
        Route::post('users/{user}/reset-password', [App\Http\Controllers\Admin\UserController::class, 'resetPassword'])->name('users.reset-password')->middleware('permission:manage_users');
        Route::post('users/{user}/toggle-active', [App\Http\Controllers\Admin\UserController::class, 'toggleActive'])->name('users.toggle-active')->middleware('permission:manage_users');
        
        Route::resource('cabang', App\Http\Controllers\Admin\BranchController::class)->middleware('permission:manage_branches');
        Route::resource('departemen', App\Http\Controllers\Admin\DepartmentController::class)->middleware('permission:manage_departments');
        Route::resource('jabatan', App\Http\Controllers\Admin\JabatanController::class)->middleware('permission:manage_positions');
        
        Route::resource('karyawan', App\Http\Controllers\Admin\EmployeeController::class)->middleware('permission:manage_employees');
        Route::post('karyawan/{user}/reset-password', [App\Http\Controllers\Admin\EmployeeController::class, 'resetPassword'])->name('karyawan.reset-password')->middleware('permission:manage_employees');
        Route::post('karyawan/{user}/toggle-active', [App\Http\Controllers\Admin\EmployeeController::class, 'toggleActive'])->name('karyawan.toggle-active')->middleware('permission:manage_employees');
    });

    // HRD Domain
    Route::prefix('hrd')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'hrd'])->name('hrd.dashboard')->middleware('permission:view_hrd_dashboard');
        
        // Periode
        Route::resource('periode', App\Http\Controllers\Hrd\PeriodController::class)->parameters(['periode' => 'periode'])->middleware('permission:manage_periods');
        Route::post('periode/{periode}/activate', [App\Http\Controllers\Hrd\PeriodController::class, 'activate'])->name('periode.activate')->middleware('permission:manage_periods');
        Route::post('periode/{periode}/close', [App\Http\Controllers\Hrd\PeriodController::class, 'close'])->name('periode.close')->middleware('permission:manage_periods');

        // Setup KPI (AHP Builder)
        Route::prefix('kpi/{period}/{type}')->name('kpi.')->middleware('permission:manage_kpis')->group(function () {
            Route::get('/', [App\Http\Controllers\Hrd\KpiController::class, 'index'])->name('index');
            Route::get('/data', [App\Http\Controllers\Hrd\KpiController::class, 'getTemplate'])->name('data');
            Route::post('/criteria', [App\Http\Controllers\Hrd\KpiController::class, 'storeCriteria'])->name('criteria.store');
            Route::put('/criteria/{criteria}', [App\Http\Controllers\Hrd\KpiController::class, 'updateCriteria'])->name('criteria.update');
            Route::delete('/criteria/{criteria}', [App\Http\Controllers\Hrd\KpiController::class, 'destroyCriteria'])->name('criteria.destroy');
            Route::post('/subcriteria', [App\Http\Controllers\Hrd\KpiController::class, 'storeSubcriteria'])->name('subcriteria.store');
            Route::put('/subcriteria/{sub}', [App\Http\Controllers\Hrd\KpiController::class, 'updateSubcriteria'])->name('subcriteria.update');
            Route::delete('/subcriteria/{sub}', [App\Http\Controllers\Hrd\KpiController::class, 'destroySubcriteria'])->name('subcriteria.destroy');
            Route::post('/ahp', [App\Http\Controllers\Hrd\KpiController::class, 'saveAhpComparisons'])->name('ahp.save');
            Route::post('/copy', [App\Http\Controllers\Hrd\KpiController::class, 'copyFromPrevious'])->name('copy');
        });
    });

    // Internal APIs for dynamic forms
    Route::prefix('api/internal')->middleware('auth')->group(function () {
        Route::get('/departments', function (Illuminate\Http\Request $request) {
            $branchId = $request->query('branch_id');
            if (!$branchId) return response()->json([]);
            return response()->json(App\Models\Department::where('branch_id', $branchId)->where('is_active', true)->orderBy('name')->get());
        })->name('api.departments');

        Route::get('/jabatan', function (Illuminate\Http\Request $request) {
            $scope = $request->query('scope'); // 'pusat' or 'cabang'
            if (!$scope) return response()->json([]);
            
            $jabatans = App\Models\Jabatan::where('is_active', true)
                ->whereIn('scope', [$scope, 'all'])
                ->orderBy('name')
                ->get();
            return response()->json($jabatans);
        })->name('api.jabatan');

        Route::get('/email-preview', function (Illuminate\Http\Request $request) {
            $name = $request->query('name', '');
            if (empty(trim($name))) return response()->json(['email' => '']);
            
            $accountService = app(App\Services\AccountService::class);
            return response()->json(['email' => $accountService->generateEmail($name)]);
        })->name('api.email-preview');

        Route::get('/analytics/dashboard', [App\Http\Controllers\Api\DashboardAnalyticsController::class, 'getData'])->name('api.analytics.dashboard');
    });

    // Dashboards
    Route::get('/direktur/dashboard', [DashboardController::class, 'direktur'])->name('direktur.dashboard')->middleware('permission:view_director_dashboard');
    
    Route::get('/kepala-cabang/dashboard', function () {
        return view('kepala_cabang.dashboard');
    })->middleware('permission:view_branch_dashboard');

    Route::get('/kepala-divisi/dashboard', function () {
        return view('kepala_divisi.dashboard');
    })->middleware('permission:view_division_dashboard');

    Route::get('/karyawan/dashboard', function () {
        return view('karyawan.dashboard');
    })->name('karyawan.dashboard')->middleware('permission:view_employee_dashboard');

    // Assessment / Penilaian (All roles, controlled by Policy)
    Route::get('/penilaian', [AssessmentController::class, 'index'])->name('assessment.index');
    Route::get('/penilaian/{assessee}', [AssessmentController::class, 'create'])->name('assessment.create');
    Route::post('/penilaian', [AssessmentController::class, 'store'])->name('assessment.store');
    Route::post('/penilaian/{assessment}/submit', [AssessmentController::class, 'submit'])->name('assessment.submit');
    Route::get('/hasil-penilaian-saya', [AssessmentController::class, 'myResults'])->name('assessment.my-results');
    Route::get('/hasil-penilaian/{assessment}', [AssessmentController::class, 'showResult'])->name('assessment.result');
    Route::get('/penilaian/final-result/{finalAssessment}', [AssessmentController::class, 'showFinalResult'])->name('assessment.final_result');
    
    // Redirect history-saya to assessment.my-results
    Route::get('/history-saya', function () {
        return redirect()->route('assessment.my-results');
    })->name('history.mine');

    // Report & History
    Route::middleware('permission:view_reports')->group(function () {
        Route::get('/laporan', [App\Http\Controllers\ReportController::class, 'index'])->name('report.index');
        Route::get('/laporan/{period}', [App\Http\Controllers\ReportController::class, 'show'])->name('report.show');
        Route::get('/history', [App\Http\Controllers\HistoryController::class, 'index'])->name('history.index');
    });
});
