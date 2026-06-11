<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Period;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PeriodController extends Controller
{
    public function index()
    {
        $periods = Period::with('kpiTemplates')->orderByDesc('start_date')->get();
        
        $total = $periods->count();
        $active = $periods->where('status', 'active')->count();
        $closed = $periods->where('status', 'closed')->count();

        return view('hrd.periode.index', compact('periods', 'total', 'active', 'closed'));
    }

    public function create()
    {
        return view('hrd.periode.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
        ], [
            'start_date.after_or_equal' => 'Tanggal mulai tidak boleh kurang dari hari ini.',
            'end_date.after' => 'Tanggal selesai harus setelah tanggal mulai.',
        ]);

        $deadline = Carbon::parse($validated['start_date'])->addDays(7);

        Period::create([
            'name' => $validated['name'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'deadline_penilaian' => $deadline,
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('periode.index')->with('success', 'Periode berhasil ditambahkan sebagai Draft.');
    }

    public function show(Period $periode)
    {
        // $periode automatically resolved because of typehint
        // load relationships if needed
        $periode->load('kpiTemplates');
        
        // Cek setup KPI
        $hasKpiAtas = $periode->kpiTemplates->where('type', 'atas')->count() > 0;
        $hasKpiBawah = $periode->kpiTemplates->where('type', 'bawah')->count() > 0;

        return view('hrd.periode.show', compact('periode', 'hasKpiAtas', 'hasKpiBawah'));
    }

    public function edit(Period $periode)
    {
        if (!$periode->isDraft()) {
            abort(403, 'Hanya periode berstatus Draft yang dapat diedit.');
        }

        return view('hrd.periode.edit', compact('periode'));
    }

    public function update(Request $request, Period $periode)
    {
        if (!$periode->isDraft()) {
            abort(403, 'Hanya periode berstatus Draft yang dapat diedit.');
        }

        // Kalau edit, tanggal mulai boleh hari ini atau besok. Aturan after_or_equal:today bisa bikin error jika periode diedit hari yang sama / terlewat.
        // Cukup pastikan end_date > start_date.
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ], [
            'end_date.after' => 'Tanggal selesai harus setelah tanggal mulai.',
        ]);

        $deadline = Carbon::parse($validated['start_date'])->addDays(7);

        $periode->update([
            'name' => $validated['name'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'deadline_penilaian' => $deadline,
        ]);

        return redirect()->route('periode.index')->with('success', 'Periode berhasil diperbarui.');
    }

    public function activate(Period $periode)
    {
        if (!$periode->isDraft()) {
            return redirect()->back()->with('error', 'Hanya periode berstatus Draft yang bisa diaktifkan.');
        }

        // Cek jika sudah ada periode aktif
        if (Period::where('status', 'active')->exists()) {
            return redirect()->back()->with('error', 'Tidak dapat mengaktifkan periode ini. Sudah ada periode lain yang sedang aktif!');
        }

        // Verifikasi KPI Setup dan Bobot AHP
        $kpiTemplates = $periode->kpiTemplates()->with('kpiCriteria.kpiSubcriteria')->get();
        $hasKpiAtas = $kpiTemplates->where('type', 'atas')->count() > 0;
        $hasKpiBawah = $kpiTemplates->where('type', 'bawah')->count() > 0;

        if (!$hasKpiAtas || !$hasKpiBawah) {
            return redirect()->back()->with('error', 'Gagal mengaktifkan periode. Anda harus mengatur minimal 1 KPI Atas dan 1 KPI Bawah terlebih dahulu!');
        }

        foreach ($kpiTemplates as $template) {
            foreach ($template->kpiCriteria as $crit) {
                if ($crit->ahp_weight == 0 || is_null($crit->ahp_weight)) {
                    return redirect()->back()->with('error', "Gagal mengaktifkan periode. Kriteria '{$crit->name}' pada KPI " . ucfirst($template->type) . " belum dihitung bobot AHP-nya (masih 0%). Silakan lengkapi di menu Setup KPI!");
                }
                foreach ($crit->kpiSubcriteria as $sub) {
                    if ($sub->ahp_weight == 0 || is_null($sub->ahp_weight)) {
                        return redirect()->back()->with('error', "Gagal mengaktifkan periode. Sub-kriteria di bawah Kriteria '{$crit->name}' pada KPI " . ucfirst($template->type) . " belum dihitung bobot AHP-nya (masih 0%). Silakan lengkapi di menu Setup KPI!");
                    }
                }
            }
        }

        $periode->update(['status' => 'active']);

        return redirect()->back()->with('success', 'Periode berhasil diaktifkan. Karyawan sekarang dapat mengisi penilaian.');
    }

    public function close(Period $periode)
    {
        if (!$periode->isActive()) {
            return redirect()->back()->with('error', 'Hanya periode aktif yang bisa ditutup.');
        }

        $periode->update(['status' => 'closed']);

        return redirect()->back()->with('success', 'Periode telah ditutup. Data penilaian otomatis terkunci.');
    }

    public function destroy(Period $periode)
    {
        if (!$periode->isDraft()) {
            return redirect()->route('periode.index')->with('error', 'Hanya periode Draft yang dapat dihapus.');
        }

        if ($periode->kpiTemplates()->count() > 0) {
            return redirect()->route('periode.index')->with('error', 'Tidak dapat menghapus periode ini karena sudah memiliki data setup KPI.');
        }

        $periode->delete();

        return redirect()->route('periode.index')->with('success', 'Periode berhasil dihapus.');
    }
}
