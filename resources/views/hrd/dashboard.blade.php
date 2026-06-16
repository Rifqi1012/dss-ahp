@extends('layouts.app')

@section('title', 'Dashboard HRD')
@section('header_title', 'Dashboard HRD')

@section('content')

<!-- KPI Summary Cards (Dynamic) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-blue-600">
        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">Total Karyawan Dinilai</p>
        <h3 class="text-2xl font-black text-gray-900" id="kpi-total-assessed">-</h3>
    </div>
    <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-emerald-500">
        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">Rata-rata Nilai</p>
        <h3 class="text-2xl font-black text-gray-900" id="kpi-avg-score">-</h3>
    </div>
    <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-indigo-500">
        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">Nilai Tertinggi</p>
        <h3 class="text-2xl font-black text-gray-900" id="kpi-max-score">-</h3>
    </div>
    <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-orange-500">
        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">Nilai Terendah</p>
        <h3 class="text-2xl font-black text-gray-900" id="kpi-min-score">-</h3>
    </div>
    <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-purple-600">
        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">Cabang Terbaik</p>
        <h3 class="text-lg font-black text-gray-900 truncate mt-1" id="kpi-best-branch">-</h3>
    </div>
</div>

<!-- Analytics Filters -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
    <div class="flex flex-col md:flex-row md:items-end gap-4">
        <div class="flex-1">
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Periode</label>
            <select id="filter-period" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                @foreach($periods as $p)
                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex-1">
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Cabang</label>
            <select id="filter-branch" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                <option value="">Semua Cabang</option>
                @foreach($branches as $b)
                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex-1">
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Departemen</label>
            <select id="filter-department" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                <option value="">Semua Departemen</option>
                <!-- Loaded dynamically -->
            </select>
        </div>
    </div>
</div>

<!-- Analytics Charts -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Chart 1: Distribusi Nilai (Bar) -->
    <!-- <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5">
        <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider mb-4">Distribusi Nilai Karyawan</h3>
        <div id="chart-distribution" class="h-64"></div>
    </div> -->
     <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5">
        <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider mb-4">Perbandingan Rata-rata Cabang</h3>
        <div id="chart-branch-comparison" class="h-64"></div>
    </div>
    
    <!-- Chart 2: Tren Nilai Periode (Line) -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5">
        <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider mb-4">Tren Rata-rata Nilai per Periode</h3>
        <div id="chart-trend" class="h-64"></div>
    </div>

    <!-- Chart 3: Top 10 Karyawan (Horizontal Bar) -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5 lg:col-span-2">
        <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider mb-4">Top 10 Karyawan</h3>
        <div id="chart-top-employees" class="h-80"></div>
    </div>

    <!-- Chart 4: Perbandingan Cabang (Bar) -->

    <!-- Chart 5: Komposisi Kategori (Donut) -->
    <!-- <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5">
        <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider mb-4">Komposisi Kategori Kinerja</h3>
        <div id="chart-category-composition" class="h-64 flex justify-center items-center"></div>
    </div> -->
</div>

<div class="grid grid-cols-1 gap-8">
    
    <!-- Left Column: Period Info & Progress -->
    <div class="lg:col-span-2 space-y-8">
        
        <!-- Active Period Banner -->
        @if($activePeriod)
            <div class="bg-white rounded-lg shadow-sm overflow-hidden border border-blue-100">
                <div class="bg-[#1e3a5f] p-4 text-white flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-bold">Periode Penilaian Berjalan</h2>
                        <p class="text-blue-200 text-sm">{{ $activePeriod->name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-blue-200 mb-1">Batas Waktu</p>
                        <p class="font-bold">{{ $activePeriod->deadline_penilaian->translatedFormat('d F Y') }}</p>
                    </div>
                </div>
                
                <div class="p-6">
                    <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Progress Penilaian</h3>
                    
                    <div class="space-y-5">
                        <!-- Kepala Cabang -->
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-medium text-gray-700">Kepala Cabang</span>
                                <span class="text-gray-500">{{ $progress['kepala_cabang']['assessed'] }} / {{ $progress['kepala_cabang']['total'] }} Dinilai</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                @php $pctKc = $progress['kepala_cabang']['total'] > 0 ? ($progress['kepala_cabang']['assessed'] / $progress['kepala_cabang']['total']) * 100 : 0; @endphp
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $pctKc }}%"></div>
                            </div>
                        </div>
                        
                        <!-- Kepala Divisi Pusat -->
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-medium text-gray-700">Kepala Divisi Pusat</span>
                                <span class="text-gray-500">{{ $progress['kepala_divisi_pusat']['assessed'] }} / {{ $progress['kepala_divisi_pusat']['total'] }} Dinilai</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                @php $pctKdp = $progress['kepala_divisi_pusat']['total'] > 0 ? ($progress['kepala_divisi_pusat']['assessed'] / $progress['kepala_divisi_pusat']['total']) * 100 : 0; @endphp
                                <div class="bg-indigo-500 h-2 rounded-full" style="width: {{ $pctKdp }}%"></div>
                            </div>
                        </div>

                        <!-- Kepala Divisi Cabang -->
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-medium text-gray-700">Kepala Divisi Cabang</span>
                                <span class="text-gray-500">{{ $progress['kepala_divisi_cabang']['assessed'] }} / {{ $progress['kepala_divisi_cabang']['total'] }} Dinilai</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                @php $pctKdc = $progress['kepala_divisi_cabang']['total'] > 0 ? ($progress['kepala_divisi_cabang']['assessed'] / $progress['kepala_divisi_cabang']['total']) * 100 : 0; @endphp
                                <div class="bg-teal-500 h-2 rounded-full" style="width: {{ $pctKdc }}%"></div>
                            </div>
                        </div>
                        
                        <!-- Karyawan -->
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-medium text-gray-700">Karyawan</span>
                                <span class="text-gray-500">{{ $progress['karyawan']['assessed'] }} / {{ $progress['karyawan']['total'] }} Dinilai</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                @php $pctKry = $progress['karyawan']['total'] > 0 ? ($progress['karyawan']['assessed'] / $progress['karyawan']['total']) * 100 : 0; @endphp
                                <div class="bg-green-500 h-2 rounded-full" style="width: {{ $pctKry }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Antrean Penilaian HRD -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                    <h3 class="font-bold text-gray-800">Antrean Penilaian Anda (Kepala Cabang, Kepala Divisi, Karyawan Pusat)</h3>
                    <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded">{{ $unassessedByHRD->count() }} Belum Dinilai</span>
                </div>
                <div class="p-0">
                    @if($unassessedByHRD->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jabatan / Role</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cabang</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($unassessedByHRD->take(5) as $user)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $user->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ ucwords(str_replace('_', ' ', $user->role)) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->branch->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('assessment.create', $user->id) }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 px-3 py-1 rounded-md text-xs">Nilai Sekarang</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($unassessedByHRD->count() > 5)
                        <div class="p-3 text-center border-t border-gray-100">
                            <a href="{{ route('assessment.index') }}" class="text-sm text-blue-600 hover:underline">Lihat Semua Antrean &rarr;</a>
                        </div>
                        @endif
                    @else
                        <div class="p-8 text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p>Luar biasa! Anda telah menyelesaikan seluruh penilaian antrean Anda.</p>
                        </div>
                    @endif
                </div>
            </div>

        @else
            <!-- No Active Period State -->
            <div class="bg-white rounded-lg shadow-sm p-10 text-center border border-gray-200">
                <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Tidak Ada Periode Aktif</h3>
                <p class="text-gray-500 mb-6 max-w-md mx-auto">Sistem saat ini tidak memiliki periode penilaian yang sedang berjalan. Seluruh form penilaian ditutup sementara.</p>
                <a href="{{ route('periode.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                    Buka Kelola Periode
                </a>
            </div>
        @endif
    </div>
    
    <!-- Right Column: Quick Links -->
    <!-- <div class="space-y-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-800 mb-4">Akses Cepat</h3>
            <div class="space-y-3">

                <a href="{{ route('periode.index') }}" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors group">
                    <div class="bg-green-100 text-green-600 p-2 rounded mr-3 group-hover:bg-green-600 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <div>
                        <p class="font-medium text-sm text-gray-800">Setup KPI (AHP)</p>
                        <p class="text-xs text-gray-500">Atur bobot kriteria</p>
                    </div>
                </a>

                @if($activePeriod)
                <a href="{{ route('assessment.index', ['type' => 'kepala_cabang']) }}" class="flex items-center p-3 border border-blue-200 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors group">
                    <div class="bg-blue-600 text-white p-2 rounded mr-3 shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                    <div>
                        <p class="font-medium text-sm text-blue-900">Mulai Penilaian</p>
                        <p class="text-xs text-blue-700">Nilai Kepala Cabang</p>
                    </div>
                </a>
                @endif
            </div>
        </div>
    </div> -->
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    let charts = {};

    const elPeriod = document.getElementById('filter-period');
    const elBranch = document.getElementById('filter-branch');
    const elDepartment = document.getElementById('filter-department');

    // Load departments when branch changes
    elBranch.addEventListener('change', function() {
        elDepartment.innerHTML = '<option value="">Semua Departemen</option>';
        if (!this.value) {
            fetchAnalytics();
            return;
        }

        fetch(`/api/internal/departments?branch_id=${this.value}`)
            .then(res => res.json())
            .then(data => {
                data.forEach(dept => {
                    elDepartment.innerHTML += `<option value="${dept.id}">${dept.name}</option>`;
                });
                fetchAnalytics();
            });
    });

    elPeriod.addEventListener('change', fetchAnalytics);
    elDepartment.addEventListener('change', fetchAnalytics);

    function formatNumber(num) {
        return num.toLocaleString('id-ID');
    }

    function renderChart(id, options) {
        if (charts[id]) {
            charts[id].destroy();
        }
        const el = document.querySelector(id);
        if(el) {
            charts[id] = new ApexCharts(el, options);
            charts[id].render();
        }
    }

    function fetchAnalytics() {
        const period_id = elPeriod.value;
        const branch_id = elBranch.value;
        const department_id = elDepartment.value;

        if(!period_id) return; // Wajib

        const url = `/api/internal/analytics/dashboard?period_id=${period_id}&branch_id=${branch_id}&department_id=${department_id}`;

        fetch(url)
            .then(res => res.json())
            .then(data => {
                updateKpiCards(data.summary);
                renderDistributionChart(data.distribution);
                renderTrendChart(data.trend);
                renderTopEmployeesChart(data.topEmployees);
                renderBranchComparisonChart(data.branchComparison);
                renderCategoryCompositionChart(data.categoryComposition);
            });
    }

    function updateKpiCards(summary) {
        document.getElementById('kpi-total-assessed').innerText = formatNumber(summary.totalAssessed);
        document.getElementById('kpi-avg-score').innerText = summary.avgScore;
        document.getElementById('kpi-max-score').innerText = summary.maxScore;
        document.getElementById('kpi-min-score').innerText = summary.minScore;
        document.getElementById('kpi-best-branch').innerText = summary.bestBranch;
    }

    function renderDistributionChart(data) {
        renderChart('#chart-distribution', {
            series: [{ name: 'Jumlah Karyawan', data: data.data }],
            chart: { type: 'bar', height: 250, toolbar: { show: false } },
            plotOptions: { bar: { borderRadius: 4, horizontal: false, columnWidth: '50%' } },
            dataLabels: { enabled: true },
            xaxis: { categories: data.labels },
            colors: ['#3b82f6']
        });
    }

    function renderTrendChart(data) {
        renderChart('#chart-trend', {
            series: [{ name: 'Rata-rata Nilai', data: data.data }],
            chart: { type: 'line', height: 250, toolbar: { show: false } },
            stroke: { curve: 'smooth', width: 3 },
            markers: { size: 5 },
            xaxis: { categories: data.labels },
            colors: ['#10b981']
        });
    }

    function renderTopEmployeesChart(data) {
        renderChart('#chart-top-employees', {
            series: [{ name: 'Nilai Akhir', data: data.data }],
            chart: { type: 'bar', height: 320, toolbar: { show: false } },
            plotOptions: { bar: { horizontal: true, borderRadius: 4 } },
            dataLabels: { enabled: true },
            xaxis: { categories: data.labels, max: 100 },
            colors: ['#6366f1']
        });
    }

    function renderBranchComparisonChart(data) {
        renderChart('#chart-branch-comparison', {
            series: [{ name: 'Rata-rata Nilai', data: data.data }],
            chart: { type: 'bar', height: 250, toolbar: { show: false } },
            plotOptions: { bar: { borderRadius: 4, distributed: true } },
            dataLabels: { enabled: true, formatter: function (val) { return val + "%"; } },
            xaxis: { categories: data.labels },
            legend: { show: false },
            colors: ['#f59e0b', '#10b981', '#3b82f6', '#8b5cf6', '#ef4444']
        });
    }

    function renderCategoryCompositionChart(data) {
        renderChart('#chart-category-composition', {
            series: data.data,
            chart: { type: 'donut', height: 250 },
            labels: data.labels,
            dataLabels: { enabled: true },
            plotOptions: { pie: { donut: { size: '60%' } } },
            colors: ['#10b981', '#3b82f6', '#f59e0b', '#ef4444']
        });
    }

    // Init
    fetchAnalytics();
});
</script>
@endsection
