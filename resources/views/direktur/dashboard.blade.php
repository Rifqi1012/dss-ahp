@extends('layouts.app')

@section('title', 'Dashboard Direktur')
@section('header_title', 'Ringkasan Eksekutif')

@section('content')

<!-- Status Banner -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-lg font-bold text-gray-800">Laporan Eksekutif Analytics</h2>
        <p class="text-sm text-gray-500">Visualisasi data kinerja karyawan dan cabang.</p>
    </div>
    @if($activePeriod)
        <div class="bg-blue-50 border border-blue-200 text-blue-800 text-sm px-4 py-2 rounded-full font-medium flex items-center shadow-sm">
            <span class="w-2 h-2 rounded-full bg-blue-600 mr-2 animate-pulse"></span>
            Periode Aktif: {{ $activePeriod->name }}
        </div>
    @endif
</div>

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
                    <option value="{{ $p->id }}" {{ ($lastClosedPeriod && $lastClosedPeriod->id == $p->id) ? 'selected' : '' }}>{{ $p->name }}</option>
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
        <input type="hidden" id="filter-department" value="">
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

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    let charts = {};

    const elPeriod = document.getElementById('filter-period');
    const elBranch = document.getElementById('filter-branch');
    const elDepartment = document.getElementById('filter-department');

    elPeriod.addEventListener('change', fetchAnalytics);
    elBranch.addEventListener('change', fetchAnalytics);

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
