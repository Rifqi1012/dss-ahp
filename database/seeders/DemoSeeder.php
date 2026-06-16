<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Jabatan;
use App\Models\Period;
use App\Models\KpiTemplate;
use App\Models\KpiCriteria;
use App\Models\KpiSubcriteria;
use App\Models\Assessment;
use App\Models\AssessmentDetail;
use App\Models\AhpComparison;
use Carbon\Carbon;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DatabaseSeeder::class,
        ]);

        $pusat = Branch::find(1);
        $cilegon = Branch::find(2);

        // Tambahan Cabang jika ingin KC nya beda-beda (Opsional, tapi untuk logisnya KC = 1 per cabang, mari kita buat 2 cabang baru)
        $serang = Branch::firstOrCreate(['id' => 3, 'name' => 'Cabang Serang', 'is_pusat' => false]);
        $merak = Branch::firstOrCreate(['id' => 4, 'name' => 'Cabang Merak', 'is_pusat' => false]);
        
        $deptsSerang = ['Operational', 'Finance & Accounting', 'HC & GA', 'HSE'];
        foreach ($deptsSerang as $dept) { Department::firstOrCreate(['branch_id' => 3, 'name' => $dept]); }
        $deptsMerak = ['Operational', 'Finance & Accounting', 'Warehouse'];
        foreach ($deptsMerak as $dept) { Department::firstOrCreate(['branch_id' => 4, 'name' => $dept]); }

        $jabatanKCPusat = null; // Pusat doesn't have KC
        $jabatanKCCabang = Jabatan::where('role_system', 'kepala_cabang')->first()->id;
        $jabatanKDPusat = Jabatan::where('role_system', 'kepala_divisi')->where('scope', 'pusat')->first()->id;
        $jabatanKDCabang = Jabatan::where('role_system', 'kepala_divisi')->where('scope', 'cabang')->first()->id;
        $jabatanKaryawanPusat = Jabatan::where('role_system', 'karyawan')->where('scope', 'pusat')->first()->id;
        $jabatanKaryawanCabang = Jabatan::where('role_system', 'karyawan')->where('scope', 'cabang')->first()->id;

        // --- 1. SEED USERS ---
        // 3 Kepala Cabang (1 di Cilegon, 1 di Serang, 1 di Merak)
        $kcs = [];
        $kcs[] = User::create(['name' => 'Budi Santoso', 'email' => 'budi@sidomulyo.com', 'password' => Hash::make('password'), 'role' => 'kepala_cabang', 'branch_id' => 2, 'jabatan_id' => $jabatanKCCabang, 'nik' => 'KC001']);
        $kcs[] = User::create(['name' => 'Andi Wijaya', 'email' => 'andi@sidomulyo.com', 'password' => Hash::make('password'), 'role' => 'kepala_cabang', 'branch_id' => 3, 'jabatan_id' => $jabatanKCCabang, 'nik' => 'KC002']);
        $kcs[] = User::create(['name' => 'Siti Nurhaliza', 'email' => 'siti@sidomulyo.com', 'password' => Hash::make('password'), 'role' => 'kepala_cabang', 'branch_id' => 4, 'jabatan_id' => $jabatanKCCabang, 'nik' => 'KC003']);

        // 5 Kepala Divisi (3 Cilegon, 2 Pusat)
        $kds = [];
        $kds[] = User::create(['name' => 'Agus Pratama', 'email' => 'agus@sidomulyo.com', 'password' => Hash::make('password'), 'role' => 'kepala_divisi', 'branch_id' => 2, 'department_id' => Department::where('branch_id', 2)->where('name', 'Operational')->first()->id, 'jabatan_id' => $jabatanKDCabang, 'nik' => 'KD001']);
        $kds[] = User::create(['name' => 'Dewi Lestari', 'email' => 'dewi@sidomulyo.com', 'password' => Hash::make('password'), 'role' => 'kepala_divisi', 'branch_id' => 2, 'department_id' => Department::where('branch_id', 2)->where('name', 'Finance & Accounting')->first()->id, 'jabatan_id' => $jabatanKDCabang, 'nik' => 'KD002']);
        $kds[] = User::create(['name' => 'Rina Melati', 'email' => 'rina@sidomulyo.com', 'password' => Hash::make('password'), 'role' => 'kepala_divisi', 'branch_id' => 2, 'department_id' => Department::where('branch_id', 2)->where('name', 'HC & GA')->first()->id, 'jabatan_id' => $jabatanKDCabang, 'nik' => 'KD003']);
        $kds[] = User::create(['name' => 'Hendra Setiawan', 'email' => 'hendra@sidomulyo.com', 'password' => Hash::make('password'), 'role' => 'kepala_divisi', 'branch_id' => 1, 'department_id' => Department::where('branch_id', 1)->where('name', 'Information & Technology')->first()->id, 'jabatan_id' => $jabatanKDPusat, 'nik' => 'KD004']);
        $kds[] = User::create(['name' => 'Maya Sari', 'email' => 'maya@sidomulyo.com', 'password' => Hash::make('password'), 'role' => 'kepala_divisi', 'branch_id' => 1, 'department_id' => Department::where('branch_id', 1)->where('name', 'Finance & Accounting')->first()->id, 'jabatan_id' => $jabatanKDPusat, 'nik' => 'KD005']);

        // 15 Karyawan (10 di Cilegon, 5 di Pusat) - assign ke dept yg ada KD nya
        $karyawans = [];
        $karyawanNames = ['Eko', 'Fitri', 'Gilang', 'Hana', 'Indra', 'Joko', 'Kiki', 'Lina', 'Mira', 'Nanda', 'Oki', 'Putri', 'Qori', 'Rizky', 'Surya'];
        for ($i=0; $i<15; $i++) {
            $kdIndex = $i % 5; // distribute among the 5 KDs
            $kd = $kds[$kdIndex];
            $karyawans[] = User::create([
                'name' => $karyawanNames[$i] . ' ' . Str::random(3),
                'email' => strtolower($karyawanNames[$i]) . '@sidomulyo.com',
                'password' => Hash::make('password'),
                'role' => 'karyawan',
                'branch_id' => $kd->branch_id,
                'department_id' => $kd->department_id,
                'jabatan_id' => $kd->branch_id == 1 ? $jabatanKaryawanPusat : $jabatanKaryawanCabang,
                'nik' => 'KR0' . str_pad($i+1, 2, '0', STR_PAD_LEFT)
            ]);
        }

        $hrd = User::where('role', 'hrd')->first();

        // --- 2. SEED PERIOD & KPI ---
        
        // Helper to create KPI
        $createKPI = function($periodId, $type) use ($hrd) {
            $kpi = KpiTemplate::create(['period_id' => $periodId, 'type' => $type, 'created_by' => $hrd->id]);
            
            $c1 = KpiCriteria::create(['kpi_template_id' => $kpi->id, 'name' => 'Kebiasaan Kerja']);
            $c2 = KpiCriteria::create(['kpi_template_id' => $kpi->id, 'name' => 'Efisiensi']);
            
            KpiSubcriteria::create(['kpi_criteria_id' => $c1->id, 'name' => 'Disiplin Waktu', 'ahp_weight' => 0.15]);
            KpiSubcriteria::create(['kpi_criteria_id' => $c1->id, 'name' => 'Kerjasama Tim', 'ahp_weight' => 0.10]);
            
            KpiSubcriteria::create(['kpi_criteria_id' => $c2->id, 'name' => 'Pencapaian Target', 'ahp_weight' => 0.60]);
            KpiSubcriteria::create(['kpi_criteria_id' => $c2->id, 'name' => 'Kualitas Kerja', 'ahp_weight' => 0.15]);
            return $kpi;
        };

        // PERIODE 1: MARET 2025 (CLOSED)
        $p1 = Period::create([
            'name' => 'Maret 2025',
            'start_date' => Carbon::create(2025, 3, 1),
            'end_date' => Carbon::create(2025, 3, 31),
            'deadline_penilaian' => Carbon::create(2025, 3, 7),
            'status' => 'closed',
            'created_by' => $hrd->id
        ]);
        
        $kpiAtasP1 = $createKPI($p1->id, 'atas');
        $kpiBawahP1 = $createKPI($p1->id, 'bawah');

        // Helper to do assessments
        $doAssessment = function($period, $assessor, $assessee, $kpiTemplate, $assessmentRole, $isDraft = false, $scoreVariation = 0) {
            $ass = Assessment::create([
                'period_id' => $period->id,
                'assessor_id' => $assessor->id,
                'assessee_id' => $assessee->id,
                'branch_id' => $assessee->branch_id,
                'assessment_role' => $assessmentRole,
                'kpi_template_id' => $kpiTemplate->id,
                'status' => $isDraft ? 'draft' : 'submitted',
                'submitted_at' => $isDraft ? null : now(),
                'total_score' => 0 // calculated later
            ]);

            $totalScore = 0;
            foreach ($kpiTemplate->kpiCriteria as $crit) {
                foreach ($crit->kpiSubcriteria as $sub) {
                    $baseScore = rand(3, 5) - $scoreVariation;
                    if ($baseScore < 1) $baseScore = 1;
                    if ($baseScore > 5) $baseScore = 5;

                    $weighted = $baseScore * $sub->ahp_weight;
                    AssessmentDetail::create([
                        'assessment_id' => $ass->id,
                        'kpi_subcriteria_id' => $sub->id,
                        'score' => $baseScore,
                        'weighted_score' => $weighted
                    ]);
                    $totalScore += $weighted;
                }
            }
            if (!$isDraft) {
                $ass->update(['total_score' => $totalScore]);
                app(\App\Services\AssessmentService::class)->finalizeIfComplete($ass);
            }
        };

        // ASSESSMENTS P1 (All Submitted with varying scores)
        // HRD -> KC (3)
        foreach ($kcs as $kc) $doAssessment($p1, $hrd, $kc, $kpiAtasP1, 'hrd', false, rand(0, 2));
        
        // KD Pusat: HRD -> KD Pusat (2)
        foreach ($kds as $kd) {
            if ($kd->branch_id == 1) $doAssessment($p1, $hrd, $kd, $kpiAtasP1, 'hrd', false, rand(0, 1));
        }

        // KD Cabang: HRD (60%), KC (40%)
        $kcCilegon = $kcs[0];
        foreach ($kds as $kd) {
            if ($kd->branch_id == 2) {
                $doAssessment($p1, $hrd, $kd, $kpiAtasP1, 'hrd', false, rand(0, 1)); // HRD assesses
                $doAssessment($p1, $kcCilegon, $kd, $kpiAtasP1, 'kepala_cabang', false, rand(0, 2)); // KC assesses
            }
        }

        // Karyawan Cabang: KC (60%), KD (40%)
        // Karyawan Pusat: HRD (60%), KD (40%)
        foreach ($karyawans as $kry) {
            $assessorKd = collect($kds)->firstWhere('department_id', $kry->department_id);
            if ($assessorKd) {
                // KD Assessment
                $doAssessment($p1, $assessorKd, $kry, $kpiBawahP1, 'kepala_divisi', false, rand(0, 3));
                
                // KC / HRD Assessment
                if ($kry->branch_id == 1) {
                    $doAssessment($p1, $hrd, $kry, $kpiBawahP1, 'hrd', false, rand(0, 2));
                } else {
                    $doAssessment($p1, $kcCilegon, $kry, $kpiBawahP1, 'kepala_cabang', false, rand(0, 2));
                }
            }
        }

        // PERIODE 2: JULI 2025 (ACTIVE)
        $p2 = Period::create([
            'name' => 'Juli 2025',
            'start_date' => Carbon::create(2025, 7, 1),
            'end_date' => Carbon::create(2025, 7, 31),
            'deadline_penilaian' => Carbon::create(2025, 7, 8),
            'status' => 'active',
            'created_by' => $hrd->id
        ]);
        
        $kpiAtasP2 = $createKPI($p2->id, 'atas');
        $kpiBawahP2 = $createKPI($p2->id, 'bawah');

        // ASSESSMENTS P2 (Mixed)
        // HRD -> KC
        $doAssessment($p2, $hrd, $kcs[0], $kpiAtasP2, 'hrd', false, 0);
        $doAssessment($p2, $hrd, $kcs[1], $kpiAtasP2, 'hrd', true, 0); // draft
        
        // HRD -> KD Pusat
        $doAssessment($p2, $hrd, $kds[3], $kpiAtasP2, 'hrd', false, 1);
        
        // KD Cilegon (Multi)
        $doAssessment($p2, $hrd, $kds[0], $kpiAtasP2, 'hrd', false, 0);
        $doAssessment($p2, $kcCilegon, $kds[0], $kpiAtasP2, 'kepala_cabang', true, 0); // KC draft

        // Karyawan
        $doneCount = 0;
        foreach ($karyawans as $kry) {
            $assessorKd = collect($kds)->firstWhere('department_id', $kry->department_id);
            if ($assessorKd) {
                if ($doneCount < 5) {
                    $doAssessment($p2, $assessorKd, $kry, $kpiBawahP2, 'kepala_divisi', false, rand(0, 1));
                    if ($kry->branch_id == 1) {
                        $doAssessment($p2, $hrd, $kry, $kpiBawahP2, 'hrd', false, rand(0, 1));
                    } else {
                        $doAssessment($p2, $kcCilegon, $kry, $kpiBawahP2, 'kepala_cabang', false, rand(0, 1));
                    }
                    $doneCount++;
                }
            }
        }

        $this->call([
            RolePermissionSeeder::class,
        ]);

        $this->command->info('Demo data seeded successfully! You can now test the dashboard with realistic progress.');
    }
}
