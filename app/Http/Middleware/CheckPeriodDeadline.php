<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Period;

class CheckPeriodDeadline
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $activePeriod = Period::where('status', 'active')->first();

        if (!$activePeriod) {
            return redirect()->back()->with('error', 'Tidak ada periode aktif.');
        }

        if (now()->startOfDay()->gt($activePeriod->deadline_penilaian)) {
            return redirect()->back()->with('error', 'Batas waktu penilaian telah berakhir.');
        }

        return $next($request);
    }
}
