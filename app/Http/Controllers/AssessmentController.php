<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Period;
use App\Models\Assessment;
use App\Models\AssessmentDetail;
use App\Models\KpiTemplate;
use App\Services\AssessmentService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller
{
    protected AssessmentService $assessmentService;

    public function __construct(AssessmentService $assessmentService)
    {
        $this->assessmentService = $assessmentService;
    }

    /**
     * Tampilkan daftar orang yang perlu dinilai (Assessor dashboard)
     */
    public function index(Request $request)
    {
        $assessor = $request->user();
        $type = $request->query('type');
        
        $activePeriod = Period::where('status', 'active')->first();
        
        $assessableUsers = $this->assessmentService->getAssessableUsers($assessor);
        
        if ($type && $assessor->role === 'hrd') {
            $assessableUsers = $assessableUsers->where('role', $type);
        }
        
        // Load existing assessments for the active period
        $assessments = [];
        if ($activePeriod) {
            $assessments = Assessment::where('period_id', $activePeriod->id)
                ->where('assessor_id', $assessor->id)
                ->get()
                ->keyBy('assessee_id');
        }

        return view('assessment.index', compact('activePeriod', 'assessableUsers', 'assessments', 'type'));
    }

    /**
     * Halaman form penilaian
     */
    public function create(Request $request, User $assessee)
    {
        $assessor = $request->user();
        $activePeriod = Period::where('status', 'active')->first();

        if (!$activePeriod) {
            return redirect()->route('assessment.index')->with('error', 'Tidak ada periode penilaian yang aktif.');
        }

        if ($activePeriod->isDeadlinePassed()) {
            return redirect()->route('assessment.index')->with('error', 'Periode penilaian telah berakhir.');
        }

        // Verify assessor has right to assess this user
        $assessableIds = $this->assessmentService->getAssessableUsers($assessor)->pluck('id')->toArray();
        if (!in_array($assessee->id, $assessableIds)) {
            abort(403, 'Anda tidak memiliki hak untuk menilai karyawan ini.');
        }

        $type = $this->assessmentService->getKpiTypeForUser($assessee);
        $kpiTemplate = KpiTemplate::where('period_id', $activePeriod->id)
                                  ->where('type', $type)
                                  ->with(['kpiCriteria.kpiSubcriteria'])
                                  ->first();

        if (!$kpiTemplate) {
            return redirect()->route('assessment.index')->with('error', 'KPI Template untuk jabatan ini belum disiapkan oleh HRD.');
        }

        $assessment = Assessment::firstOrCreate(
            [
                'period_id' => $activePeriod->id,
                'assessor_id' => $assessor->id,
                'assessee_id' => $assessee->id,
            ],
            [
                'kpi_template_id' => $kpiTemplate->id,
                'status' => 'draft'
            ]
        );

        if ($assessment->status === 'submitted') {
            return redirect()->route('assessment.result', $assessment->id)->with('info', 'Penilaian sudah disubmit dan tidak dapat diubah.');
        }

        $assessment->load('details');
        
        $existingScores = $assessment->details->pluck('score', 'kpi_subcriteria_id')->toArray();

        return view('assessment.form', compact('activePeriod', 'assessee', 'kpiTemplate', 'assessment', 'existingScores'));
    }

    /**
     * Simpan draft penilaian
     */
    public function store(Request $request)
    {
        $assessor = $request->user();
        $activePeriod = Period::where('status', 'active')->first();

        if (!$activePeriod || $activePeriod->isDeadlinePassed()) {
            return response()->json(['success' => false, 'message' => 'Periode penilaian tidak aktif atau telah berakhir.'], 403);
        }

        $validated = $request->validate([
            'assessment_id' => 'required|exists:assessments,id',
            'scores' => 'required|array',
            'scores.*' => 'integer|min:1|max:5',
        ]);

        $assessment = Assessment::findOrFail($validated['assessment_id']);

        if ($assessment->assessor_id !== $assessor->id || $assessment->period_id !== $activePeriod->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
        }

        if ($assessment->status === 'submitted') {
            return response()->json(['success' => false, 'message' => 'Penilaian sudah difinalisasi.'], 400);
        }

        DB::beginTransaction();
        try {
            foreach ($validated['scores'] as $subcriteriaId => $score) {
                AssessmentDetail::updateOrCreate(
                    [
                        'assessment_id' => $assessment->id,
                        'kpi_subcriteria_id' => $subcriteriaId
                    ],
                    [
                        'score' => $score
                    ]
                );
            }
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Draft penilaian berhasil disimpan.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal menyimpan draft.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Finalisasi penilaian (submit)
     */
    public function submit(Request $request, Assessment $assessment)
    {
        $assessor = $request->user();

        if ($assessment->assessor_id !== $assessor->id) {
            abort(403, 'Unauthorized action.');
        }

        if ($assessment->status === 'submitted') {
            return redirect()->route('assessment.result', $assessment->id)->with('error', 'Penilaian sudah pernah disubmit.');
        }

        $activePeriod = Period::find($assessment->period_id);
        if (!$activePeriod || $activePeriod->isDeadlinePassed()) {
            return redirect()->route('assessment.index')->with('error', 'Periode penilaian tidak aktif atau telah berakhir.');
        }

        // Check if all subcriteria are filled
        $template = KpiTemplate::with('kpiCriteria.kpiSubcriteria')->find($assessment->kpi_template_id);
        $totalRequired = 0;
        foreach ($template->kpiCriteria as $crit) {
            $totalRequired += $crit->kpiSubcriteria->count();
        }

        $filledCount = AssessmentDetail::where('assessment_id', $assessment->id)->count();

        if ($filledCount < $totalRequired) {
            return redirect()->back()->with('error', 'Semua indikator penilaian harus diisi sebelum melakukan Submit.');
        }

        DB::transaction(function () use ($assessment) {
            $this->assessmentService->calculateScore($assessment);
            $this->assessmentService->finalizeIfComplete($assessment);
        });

        return redirect()->route('assessment.index')->with('success', 'Penilaian berhasil difinalisasi.');
    }

    /**
     * Halaman hasil penilaian untuk diri sendiri (my results)
     */
    public function myResults(Request $request)
    {
        $user = $request->user();
        
        if (!$user->hasAnyRole(['kepala_cabang', 'kepala_divisi', 'karyawan'])) {
            abort(403, 'Anda tidak dinilai dalam sistem ini.');
        }

        $query = \App\Models\FinalAssessment::with(['period'])->where('assessee_id', $user->id);

        // Semua role bisa melihat periode aktif dan closed (asalkan status penilaian sudah completed)
        $query->whereHas('period', function($q) {
            $q->whereIn('status', ['active', 'closed']);
        });

        $finalAssessments = $query->where('status', 'completed')
                                  ->orderByDesc('created_at')
                                  ->get();

        return view('assessment.my_results', compact('finalAssessments'));
    }

    /**
     * Halaman detail hasil penilaian
     */
    public function showResult(Request $request, Assessment $assessment)
    {
        $user = $request->user();

        // Security check: Only assessee, assessor, HRD, Direktur, or Admin can view this
        if ($user->id !== $assessment->assessee_id && 
            $user->id !== $assessment->assessor_id && 
            !$user->can('view_assessment_results') && 
            !$user->hasRole('admin')) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat hasil penilaian ini.');
        }

        $assessment->load(['assessee', 'assessor', 'period', 'kpiTemplate.kpiCriteria.kpiSubcriteria', 'details']);
        
        // Group details for view
        $detailsDict = $assessment->details->keyBy('kpi_subcriteria_id');

        $totalBobot = 0.0;
        foreach ($assessment->kpiTemplate->kpiCriteria as $c) {
            foreach ($c->kpiSubcriteria as $s) {
                $totalBobot += $s->ahp_weight;
            }
        }
        if ($totalBobot == 0) $totalBobot = 1;

        // Calculate scores per criteria for chart
        $criteriaScores = [];
        foreach ($assessment->kpiTemplate->kpiCriteria as $crit) {
            $critScore = 0;
            $critMaxWeight = 0;
            foreach ($crit->kpiSubcriteria as $sub) {
                if (isset($detailsDict[$sub->id])) {
                    $critScore += $detailsDict[$sub->id]->weighted_score;
                }
                $critMaxWeight += ($sub->ahp_weight / $totalBobot);
            }
            $criteriaScores[] = [
                'name' => $crit->name,
                'score' => $critScore,
                'max_score' => $critMaxWeight * 5, // max possible score for this criteria
            ];
        }

        return view('assessment.result', compact('assessment', 'detailsDict', 'criteriaScores'));
    }

    /**
     * Halaman detail rekap nilai multi-evaluator (FinalAssessment)
     */
    public function showFinalResult(Request $request, \App\Models\FinalAssessment $finalAssessment)
    {
        $user = $request->user();

        if ($user->id !== $finalAssessment->assessee_id && 
            !$user->can('view_assessment_results') && 
            !$user->hasRole('admin')) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat hasil penilaian ini.');
        }

        $finalAssessment->load(['assessee', 'period']);
        
        // Load all related raw assessments to show details
        $rawAssessments = Assessment::where('period_id', $finalAssessment->period_id)
                                    ->where('assessee_id', $finalAssessment->assessee_id)
                                    ->where('status', 'submitted')
                                    ->with(['assessor'])
                                    ->get();

        return view('assessment.final_result', compact('finalAssessment', 'rawAssessments'));
    }
}
