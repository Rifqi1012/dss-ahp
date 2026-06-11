<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;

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

    // Super Admin only
    Route::prefix('super-admin')->middleware('role:super_admin')->name('super_admin.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::resource('users', App\Http\Controllers\SuperAdmin\UserController::class);
        Route::post('users/{user}/reset-password', [App\Http\Controllers\SuperAdmin\UserController::class, 'resetPassword'])->name('users.reset-password');
        Route::post('users/{user}/toggle-active', [App\Http\Controllers\SuperAdmin\UserController::class, 'toggleActive'])->name('users.toggle-active');
    });

    // HRD only
    Route::prefix('hrd')->middleware('role:hrd')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'hrd'])->name('hrd.dashboard');
        Route::resource('cabang', App\Http\Controllers\Hrd\BranchController::class);
        Route::resource('departemen', App\Http\Controllers\Hrd\DepartmentController::class);
        Route::resource('jabatan', App\Http\Controllers\Hrd\JabatanController::class);
        
        // Karyawan
        Route::resource('karyawan', App\Http\Controllers\Hrd\EmployeeController::class);
        Route::post('karyawan/{user}/reset-password', [App\Http\Controllers\Hrd\EmployeeController::class, 'resetPassword'])->name('karyawan.reset-password');
        Route::post('karyawan/{user}/toggle-active', [App\Http\Controllers\Hrd\EmployeeController::class, 'toggleActive'])->name('karyawan.toggle-active');

        // Periode
        Route::resource('periode', App\Http\Controllers\Hrd\PeriodController::class)->parameters(['periode' => 'periode']);
        Route::post('periode/{periode}/activate', [App\Http\Controllers\Hrd\PeriodController::class, 'activate'])->name('periode.activate');
        Route::post('periode/{periode}/close', [App\Http\Controllers\Hrd\PeriodController::class, 'close'])->name('periode.close');

        // Setup KPI (AHP Builder)
        Route::prefix('kpi/{period}/{type}')->name('kpi.')->group(function () {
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
    });

    // Direktur only
    Route::prefix('direktur')->middleware('role:direktur')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'direktur'])->name('direktur.dashboard');
    });

    // Kepala Cabang only
    Route::prefix('kepala-cabang')->middleware('role:kepala_cabang')->group(function () {
        Route::get('/dashboard', function () {
            return view('kepala_cabang.dashboard');
        });
    });

    // Kepala Divisi only
    Route::prefix('kepala-divisi')->middleware('role:kepala_divisi')->group(function () {
        Route::get('/dashboard', function () {
            return view('kepala_divisi.dashboard');
        });
    });

    // Karyawan only
    Route::prefix('karyawan')->middleware('role:karyawan')->group(function () {
        Route::get('/dashboard', function () {
            return view('karyawan.dashboard');
        })->name('karyawan.dashboard');
    });

    // Assessment / Penilaian (All roles)
    Route::get('/penilaian', [App\Http\Controllers\AssessmentController::class, 'index'])->name('assessment.index');
    Route::get('/penilaian/{assessee}', [App\Http\Controllers\AssessmentController::class, 'create'])->name('assessment.create');
    Route::post('/penilaian', [App\Http\Controllers\AssessmentController::class, 'store'])->name('assessment.store');
    Route::post('/penilaian/{assessment}/submit', [App\Http\Controllers\AssessmentController::class, 'submit'])->name('assessment.submit');
    Route::get('/hasil-penilaian-saya', [App\Http\Controllers\AssessmentController::class, 'myResults'])->name('assessment.my-results');
    Route::get('/hasil-penilaian/{assessment}', [App\Http\Controllers\AssessmentController::class, 'showResult'])->name('assessment.result');
    
    // Redirect history-saya to assessment.my-results
    Route::get('/history-saya', function () {
        return redirect()->route('assessment.my-results');
    })->name('history.mine');

    // Report & History (HRD and Direktur only)
    Route::middleware('role:hrd,direktur')->group(function () {
        Route::get('/laporan', [App\Http\Controllers\ReportController::class, 'index'])->name('report.index');
        Route::get('/laporan/{period}', [App\Http\Controllers\ReportController::class, 'show'])->name('report.show');
        Route::get('/history', [App\Http\Controllers\HistoryController::class, 'index'])->name('history.index');
    });
});
