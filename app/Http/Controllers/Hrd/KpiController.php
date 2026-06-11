<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Period;
use App\Models\KpiTemplate;
use App\Models\KpiCriteria;
use App\Models\KpiSubcriteria;
use App\Models\AhpComparison;
use App\Services\AhpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KpiController extends Controller
{
    protected AhpService $ahpService;

    public function __construct(AhpService $ahpService)
    {
        $this->ahpService = $ahpService;
    }

    public function index($period_id, $type)
    {
        if (!in_array($type, ['atas', 'bawah'])) {
            abort(404);
        }

        $period = Period::findOrFail($period_id);
        
        // Find or create template
        $template = KpiTemplate::firstOrCreate([
            'period_id' => $period->id,
            'type' => $type,
        ], [
            'created_by' => auth()->id()
        ]);

        $hasPreviousClosed = Period::where('status', 'closed')->exists();

        return view('hrd.kpi.builder', compact('period', 'type', 'template', 'hasPreviousClosed'));
    }

    public function getTemplate($period_id, $type)
    {
        $template = KpiTemplate::where('period_id', $period_id)
            ->where('type', $type)
            ->with(['kpiCriteria' => function($query) {
                $query->orderBy('order_number');
            }, 'kpiCriteria.kpiSubcriteria' => function($query) {
                $query->orderBy('order_number');
            }])
            ->first();

        if (!$template) {
            return response()->json(['criteria' => []]);
        }

        // We also want to fetch comparisons to populate matrices
        $comparisons = AhpComparison::where('kpi_template_id', $template->id)->get();

        return response()->json([
            'template' => $template,
            'criteria' => $template->kpiCriteria,
            'comparisons' => $comparisons
        ]);
    }

    public function storeCriteria(Request $request, $period_id, $type)
    {
        $request->validate(['name' => 'required|string|max:255']);
        
        $template = KpiTemplate::where('period_id', $period_id)->where('type', $type)->firstOrFail();
        
        $maxOrder = KpiCriteria::where('kpi_template_id', $template->id)->max('order_number') ?? 0;

        $criteria = KpiCriteria::create([
            'kpi_template_id' => $template->id,
            'name' => $request->name,
            'ahp_weight' => 0,
            'order_number' => $maxOrder + 1,
            'created_at' => now(),
        ]);

        return response()->json(['success' => true, 'criteria' => $criteria]);
    }

    public function updateCriteria(Request $request, $period_id, $type, $criteria_id)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $criteria = KpiCriteria::findOrFail($criteria_id);
        $criteria->update(['name' => $request->name]);
        
        return response()->json(['success' => true, 'criteria' => $criteria]);
    }

    public function destroyCriteria($period_id, $type, $criteria_id)
    {
        $criteria = KpiCriteria::findOrFail($criteria_id);
        
        DB::transaction(function () use ($criteria) {
            // Delete associated AhpComparisons
            AhpComparison::where('level', 'criteria')
                ->where(function($q) use ($criteria) {
                    $q->where('item_i_id', $criteria->id)->orWhere('item_j_id', $criteria->id);
                })->delete();

            // Delete subcriteria comparisons
            $subIds = $criteria->kpiSubcriteria()->pluck('id');
            if ($subIds->isNotEmpty()) {
                AhpComparison::where('level', 'subcriteria')
                    ->whereIn('item_i_id', $subIds)
                    ->orWhereIn('item_j_id', $subIds)
                    ->delete();
            }

            $criteria->delete();
        });
        
        return response()->json(['success' => true]);
    }

    public function storeSubcriteria(Request $request, $period_id, $type)
    {
        $request->validate([
            'kpi_criteria_id' => 'required|exists:kpi_criteria,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $maxOrder = KpiSubcriteria::where('kpi_criteria_id', $request->kpi_criteria_id)->max('order_number') ?? 0;

        $sub = KpiSubcriteria::create([
            'kpi_criteria_id' => $request->kpi_criteria_id,
            'name' => $request->name,
            'description' => $request->description,
            'ahp_weight' => 0,
            'order_number' => $maxOrder + 1,
            'created_at' => now(),
        ]);

        return response()->json(['success' => true, 'subcriteria' => $sub]);
    }

    public function updateSubcriteria(Request $request, $period_id, $type, $sub_id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $sub = KpiSubcriteria::findOrFail($sub_id);
        $sub->update([
            'name' => $request->name,
            'description' => $request->description
        ]);
        
        return response()->json(['success' => true, 'subcriteria' => $sub]);
    }

    public function destroySubcriteria($period_id, $type, $sub_id)
    {
        $sub = KpiSubcriteria::findOrFail($sub_id);

        DB::transaction(function () use ($sub) {
            AhpComparison::where('level', 'subcriteria')
                ->where(function($q) use ($sub) {
                    $q->where('item_i_id', $sub->id)->orWhere('item_j_id', $sub->id);
                })->delete();

            $sub->delete();
        });

        return response()->json(['success' => true]);
    }

    public function saveAhpComparisons(Request $request, $period_id, $type)
    {
        $request->validate([
            'level' => 'required|in:criteria,subcriteria',
            'parent_id' => 'nullable|integer', // only for subcriteria
            'matrix' => 'required|array',
            'items' => 'required|array' // array of IDs mapping to matrix index
        ]);

        $template = KpiTemplate::where('period_id', $period_id)->where('type', $type)->firstOrFail();
        $matrix = $request->matrix;
        $items = $request->items;

        $ahpResult = $this->ahpService->calculate($matrix);

        if (!$ahpResult['consistent']) {
            return response()->json([
                'success' => false,
                'message' => 'Matriks tidak konsisten (CR > 0.1).',
                'result' => $ahpResult
            ], 422);
        }

        DB::transaction(function () use ($request, $template, $matrix, $items, $ahpResult) {
            // Delete old comparisons
            $query = AhpComparison::where('kpi_template_id', $template->id)
                                  ->where('level', $request->level);
            
            if ($request->level === 'subcriteria') {
                $query->where('parent_id', $request->parent_id);
            }
            $query->delete();

            // Save new comparisons
            $n = count($items);
            for ($i = 0; $i < $n; $i++) {
                for ($j = 0; $j < $n; $j++) {
                    AhpComparison::create([
                        'kpi_template_id' => $template->id,
                        'level' => $request->level,
                        'parent_id' => $request->parent_id,
                        'item_i_id' => $items[$i],
                        'item_j_id' => $items[$j],
                        'saaty_value' => $matrix[$i][$j],
                        'created_at' => now(),
                    ]);
                }

                // Save weights back to criteria/subcriteria
                if ($request->level === 'criteria') {
                    KpiCriteria::where('id', $items[$i])->update(['ahp_weight' => $ahpResult['weights'][$i]]);
                } else {
                    KpiSubcriteria::where('id', $items[$i])->update(['ahp_weight' => $ahpResult['weights'][$i]]);
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Bobot berhasil disimpan.',
            'result' => $ahpResult
        ]);
    }

    public function copyFromPrevious(Request $request, $period_id, $type)
    {
        $currentPeriod = Period::findOrFail($period_id);
        
        $lastClosedPeriod = Period::where('status', 'closed')
            ->orderByDesc('end_date')
            ->first();

        if (!$lastClosedPeriod) {
            return response()->json(['success' => false, 'message' => 'Tidak ada periode selesai untuk disalin.'], 404);
        }

        $sourceTemplate = KpiTemplate::where('period_id', $lastClosedPeriod->id)
            ->where('type', $type)
            ->first();

        if (!$sourceTemplate) {
            return response()->json(['success' => false, 'message' => 'Periode sebelumnya tidak memiliki KPI tipe ini.'], 404);
        }

        $currentTemplate = KpiTemplate::firstOrCreate([
            'period_id' => $currentPeriod->id,
            'type' => $type,
        ], [
            'created_by' => auth()->id()
        ]);

        DB::transaction(function () use ($sourceTemplate, $currentTemplate) {
            // Delete existing current template data
            $currentTemplate->kpiCriteria()->delete();
            $currentTemplate->ahpComparisons()->delete();

            // Map old IDs to new IDs
            $criteriaMap = [];
            
            // Copy criteria and subcriteria
            foreach ($sourceTemplate->kpiCriteria as $oldCriteria) {
                $newCriteria = KpiCriteria::create([
                    'kpi_template_id' => $currentTemplate->id,
                    'name' => $oldCriteria->name,
                    'ahp_weight' => $oldCriteria->ahp_weight,
                    'order_number' => $oldCriteria->order_number,
                    'created_at' => now(),
                ]);
                
                $criteriaMap[$oldCriteria->id] = $newCriteria->id;

                foreach ($oldCriteria->kpiSubcriteria as $oldSub) {
                    $newSub = KpiSubcriteria::create([
                        'kpi_criteria_id' => $newCriteria->id,
                        'name' => $oldSub->name,
                        'description' => $oldSub->description,
                        'ahp_weight' => $oldSub->ahp_weight,
                        'order_number' => $oldSub->order_number,
                        'created_at' => now(),
                    ]);
                    // Map sub IDs if needed for comparisons
                    $criteriaMap['sub_'.$oldSub->id] = $newSub->id;
                }
            }

            // Copy AhpComparisons
            foreach ($sourceTemplate->ahpComparisons as $oldComp) {
                // If it's a subcriteria comparison, we need to map parent, item_i, item_j
                $newItemI = $oldComp->level === 'criteria' ? $criteriaMap[$oldComp->item_i_id] ?? null : $criteriaMap['sub_'.$oldComp->item_i_id] ?? null;
                $newItemJ = $oldComp->level === 'criteria' ? $criteriaMap[$oldComp->item_j_id] ?? null : $criteriaMap['sub_'.$oldComp->item_j_id] ?? null;
                $newParent = $oldComp->parent_id ? ($criteriaMap[$oldComp->parent_id] ?? null) : null;

                if ($newItemI && $newItemJ) {
                    AhpComparison::create([
                        'kpi_template_id' => $currentTemplate->id,
                        'level' => $oldComp->level,
                        'parent_id' => $newParent,
                        'item_i_id' => $newItemI,
                        'item_j_id' => $newItemJ,
                        'saaty_value' => $oldComp->saaty_value,
                        'created_at' => now(),
                    ]);
                }
            }

            $currentTemplate->update(['copied_from' => $sourceTemplate->id]);
        });

        return response()->json(['success' => true, 'message' => 'Data KPI berhasil disalin dari periode sebelumnya.']);
    }
}
