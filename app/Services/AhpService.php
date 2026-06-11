<?php

namespace App\Services;

class AhpService
{
    /**
     * Random Index (RI) table mapping 'n' to RI value based on Saaty's standard.
     */
    protected array $riTable = [
        1 => 0.00,
        2 => 0.00,
        3 => 0.58,
        4 => 0.90,
        5 => 1.12,
        6 => 1.24,
        7 => 1.32,
        8 => 1.41,
        9 => 1.45,
        10 => 1.49,
    ];

    /**
     * Calculate AHP Weights, Lambda Max, CI, CR.
     * 
     * @param array $matrix 2D array of the comparison matrix (n x n)
     * @return array Contains weights, lambda_max, CI, CR, consistent, and ri_used
     */
    public function calculate(array $matrix): array
    {
        $n = count($matrix);

        // Edge case for very small matrices
        if ($n === 0) {
            return $this->emptyResult();
        }
        
        if ($n === 1 || $n === 2) {
            return $this->smallMatrixResult($matrix, $n);
        }

        // 1. Calculate column sums
        $colSums = array_fill(0, $n, 0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $colSums[$j] += $matrix[$i][$j];
            }
        }

        // 2. Normalize matrix & 3. Calculate weights (Priority Vector)
        $weights = array_fill(0, $n, 0);
        $normalizedMatrix = [];
        
        for ($i = 0; $i < $n; $i++) {
            $normalizedMatrix[$i] = [];
            $rowSum = 0;
            for ($j = 0; $j < $n; $j++) {
                // Avoid division by zero
                $val = $colSums[$j] > 0 ? $matrix[$i][$j] / $colSums[$j] : 0;
                $normalizedMatrix[$i][$j] = $val;
                $rowSum += $val;
            }
            $weights[$i] = $rowSum / $n;
        }

        // 4 & 5. Calculate Weighted Sum Vector and Eigenvalues (lambda)
        $lambdaMax = 0;
        for ($i = 0; $i < $n; $i++) {
            $weightedSum = 0;
            for ($j = 0; $j < $n; $j++) {
                $weightedSum += $matrix[$i][$j] * $weights[$j];
            }
            
            // Calculate lambda for this row
            $lambda = $weights[$i] > 0 ? $weightedSum / $weights[$i] : 0;
            $lambdaMax += $lambda;
        }

        // 6. Average Lambda
        $lambdaMax = $lambdaMax / $n;

        // 7. Consistency Index (CI)
        $ci = ($lambdaMax - $n) / ($n - 1);

        // 8. Consistency Ratio (CR)
        $ri = $this->riTable[$n] ?? 1.49; // Fallback to max known RI if > 10
        
        // Prevent Division by Zero if RI is 0 (for n=1, n=2)
        if ($ri == 0) {
            $cr = 0;
        } else {
            $cr = $ci / $ri;
        }

        // 9. Check Consistency
        $isConsistent = $cr <= 0.1;

        return [
            'weights' => array_map(fn($w) => round($w, 6), $weights),
            'lambda_max' => round($lambdaMax, 4),
            'CI' => round($ci, 4),
            'CR' => round($cr, 4),
            'consistent' => $isConsistent,
            'ri_used' => $ri
        ];
    }

    private function emptyResult(): array
    {
        return [
            'weights' => [],
            'lambda_max' => 0,
            'CI' => 0,
            'CR' => 0,
            'consistent' => true,
            'ri_used' => 0
        ];
    }

    private function smallMatrixResult(array $matrix, int $n): array
    {
        // For n=1 or n=2, CR is always 0 and always consistent
        $weights = array_fill(0, $n, 0);
        $colSums = array_fill(0, $n, 0);
        
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $colSums[$j] += $matrix[$i][$j];
            }
        }

        for ($i = 0; $i < $n; $i++) {
            $rowSum = 0;
            for ($j = 0; $j < $n; $j++) {
                $rowSum += $colSums[$j] > 0 ? $matrix[$i][$j] / $colSums[$j] : 0;
            }
            $weights[$i] = $rowSum / $n;
        }

        return [
            'weights' => array_map(fn($w) => round($w, 6), $weights),
            'lambda_max' => $n,
            'CI' => 0,
            'CR' => 0,
            'consistent' => true,
            'ri_used' => 0
        ];
    }
}
