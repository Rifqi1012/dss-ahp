@extends('layouts.app')

@section('title', 'Detail Laporan: ' . $period->name)
@section('header_title', 'Laporan Periode')

@push('styles')
<style>
    @media print {
        body { background: white !important; font-size: 12pt; }
        .no-print { display: none !important; }
        .print-only { display: block !important; }
        .shadow-sm, .shadow-md { box-shadow: none !important; border: 1px solid #ddd !important; }
        .page-break { page-break-before: always; }
        .print-container { padding: 0 !important; margin: 0 !important; max-width: 100% !important; }
        /* Prevent background colors from being stripped by browser */
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    }
</style>
@endpush

@section('content')

<div class="print-container">
    
    <!-- Action Bar -->
    <div class="flex justify-between items-center mb-6 no-print">
        <a href="{{ route('report.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center text-sm font-medium">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar Laporan
        </a>
        <div class="flex space-x-3">
            <button onclick="window.print()" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-md text-sm font-medium flex items-center shadow-sm transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak PDF
            </button>
        </div>
    </div>

    <!-- Print Header -->
    <div class="hidden print-only text-center mb-8 border-b-2 border-gray-800 pb-4">
        <h1 class="text-2xl font-black text-gray-900 uppercase">Laporan Kinerja Karyawan</h1>
        <h2 class="text-xl font-bold text-gray-700">PT Sidomulyo Selaras TBK</h2>
        <p class="text-gray-500 mt-2">Periode: {{ $period->name }} ({{ \Carbon\Carbon::parse($period->start_date)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($period->end_date)->translatedFormat('d M Y') }})</p>
    </div>

    <!-- SECTION 1: Ringkasan Periode -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Ringkasan Eksekutif</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div>
                <p class="text-xs text-gray-500 uppercase font-bold tracking-wider mb-1">Periode</p>
                <p class="font-semibold text-gray-900">{{ $period->name }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase font-bold tracking-wider mb-1">Total Penilaian</p>
                <p class="font-black text-2xl text-blue-600">{{ $totalAssessments }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase font-bold tracking-wider mb-1">Rincian Per Jabatan</p>
                <ul class="text-sm space-y-1 text-gray-700">
                    <li>Kepala Cabang: <strong>{{ $totalKepalaCabang }}</strong></li>
                    <li>Kepala Divisi: <strong>{{ $totalKepalaDivisi }}</strong></li>
                    <li>Karyawan: <strong>{{ $totalKaryawan }}</strong></li>
                </ul>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase font-bold tracking-wider mb-1">Status Periode</p>
                @if($period->status === 'closed')
                    <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-md bg-gray-100 text-gray-800">Selesai (Terkunci)</span>
                @else
                    <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-md bg-green-100 text-green-800">Sedang Berjalan</span>
                @endif
            </div>
        </div>
    </div>

    <!-- SECTION 3: Grafik Distribusi Kinerja (Dipindah ke atas untuk kemudahan baca Eksekutif) -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Distribusi Kategori Kinerja</h3>
        
        @if($totalAssessments > 0)
            <!-- CSS Bar Graph -->
            <div class="space-y-4 max-w-3xl mx-auto">
                @foreach([
                    ['label' => 'Sangat Baik (≥ 4.5)', 'key' => 'Sangat Baik', 'color' => 'bg-emerald-500'],
                    ['label' => 'Baik (3.5 - 4.4)', 'key' => 'Baik', 'color' => 'bg-green-500'],
                    ['label' => 'Cukup (2.5 - 3.4)', 'key' => 'Cukup', 'color' => 'bg-yellow-400'],
                    ['label' => 'Kurang (1.5 - 2.4)', 'key' => 'Kurang', 'color' => 'bg-orange-500'],
                    ['label' => 'Sangat Kurang (< 1.5)', 'key' => 'Sangat Kurang', 'color' => 'bg-red-500']
                ] as $item)
                    <div class="flex items-center text-sm">
                        <div class="w-48 flex-shrink-0 font-medium text-gray-700">{{ $item['label'] }}</div>
                        <div class="flex-1 px-4">
                            <div class="w-full bg-gray-100 rounded-sm h-5 overflow-hidden flex">
                                <div class="{{ $item['color'] }} h-full text-xs text-white font-bold flex items-center justify-end px-2" style="width: {{ max($distributionPct[$item['key']], 5) }}%;">
                                    @if($distributionPct[$item['key']] >= 5)
                                        {{ $distributionPct[$item['key']] }}%
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="w-20 text-right font-bold text-gray-900">
                            {{ $distribution[$item['key']] }} <span class="text-gray-500 font-normal text-xs">org</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center text-gray-500 py-6">Belum ada data penilaian untuk didistribusikan.</div>
        @endif
    </div>

    <!-- SECTION 2: Rincian Per Cabang (Accordion) -->
    <h3 class="text-xl font-black text-gray-900 mb-4 mt-12 page-break">Rincian Penilaian Per Cabang</h3>
    
    <div class="space-y-6" x-data="{ openBranch: null }">
        @foreach($reportByBranch as $branchId => $data)
            @php 
                $hasData = ($data['kepala_cabang']->count() + $data['kepala_divisi']->count() + $data['karyawan']->count()) > 0;
            @endphp
            
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden {{ !$hasData ? 'opacity-60' : '' }}">
                
                <!-- Accordion Header -->
                <button @click="openBranch = openBranch === {{ $branchId }} ? null : {{ $branchId }}" 
                        class="w-full px-6 py-4 flex justify-between items-center focus:outline-none hover:bg-gray-50 bg-gray-50 border-b border-gray-100 no-print">
                    <div class="flex items-center">
                        <h4 class="font-bold text-gray-900 text-lg mr-4">{{ $data['branch']->name }}</h4>
                        @if($hasData)
                            <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2 py-0.5 rounded-full">Rata-rata: {{ number_format($data['average'], 2) }}</span>
                        @else
                            <span class="bg-gray-100 text-gray-500 text-xs font-medium px-2 py-0.5 rounded-full">Belum ada data</span>
                        @endif
                    </div>
                    <div>
                        <svg class="w-5 h-5 text-gray-500 transform transition-transform duration-200" :class="{'rotate-180': openBranch === {{ $branchId }}}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </button>

                <!-- Print Version Header (Always visible when printing) -->
                <div class="hidden print-only px-6 py-2 bg-gray-100 border-b border-gray-300">
                    <h4 class="font-bold text-gray-900 text-lg">{{ $data['branch']->name }} (Rata-rata: {{ $hasData ? number_format($data['average'], 2) : '-' }})</h4>
                </div>

                <!-- Accordion Body -->
                <div x-show="openBranch === {{ $branchId }}" class="p-6 print-only" style="display: block;">
                    @if($hasData)
                        
                        <!-- Kepala Cabang -->
                        @if($data['kepala_cabang']->count() > 0)
                            <h5 class="font-bold text-gray-800 mb-3 text-sm uppercase tracking-wider">Kepala Cabang</h5>
                            <div class="overflow-x-auto mb-6">
                                <table class="min-w-full divide-y divide-gray-200 border border-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-bold text-gray-500">Nama</th>
                                            <th class="px-4 py-2 text-center text-xs font-bold text-gray-500 w-32">Nilai Akhir</th>
                                            <th class="px-4 py-2 text-center text-xs font-bold text-gray-500 w-40">Kategori</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white">
                                        @foreach($data['kepala_cabang'] as $ass)
                                        <tr>
                                            <td class="px-4 py-2 text-sm font-medium text-gray-900">{{ $ass->assessee->name }}</td>
                                            <td class="px-4 py-2 text-center text-sm font-bold text-gray-900">{{ number_format(($ass->final_score / 5) * 100, 2) }}</td>
                                            <td class="px-4 py-2 text-center text-xs font-bold">{{ \App\Services\AssessmentService::getCategory($ass->final_score) }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        <!-- Kepala Divisi -->
                        @if($data['kepala_divisi']->count() > 0)
                            <h5 class="font-bold text-gray-800 mb-3 text-sm uppercase tracking-wider">Kepala Divisi</h5>
                            <div class="overflow-x-auto mb-6">
                                <table class="min-w-full divide-y divide-gray-200 border border-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-bold text-gray-500">Nama</th>
                                            <th class="px-4 py-2 text-left text-xs font-bold text-gray-500">Departemen</th>
                                            <th class="px-4 py-2 text-center text-xs font-bold text-gray-500 w-32">Nilai Akhir</th>
                                            <th class="px-4 py-2 text-center text-xs font-bold text-gray-500 w-40">Kategori</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white">
                                        @foreach($data['kepala_divisi'] as $ass)
                                        <tr>
                                            <td class="px-4 py-2 text-sm font-medium text-gray-900">{{ $ass->assessee->name }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-600">{{ $ass->assessee->department->name ?? '-' }}</td>
                                            <td class="px-4 py-2 text-center text-sm font-bold text-gray-900">{{ number_format(($ass->final_score / 5) * 100, 2) }}</td>
                                            <td class="px-4 py-2 text-center text-xs font-bold">{{ \App\Services\AssessmentService::getCategory($ass->final_score) }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        <!-- Karyawan -->
                        @if($data['karyawan']->count() > 0)
                            <h5 class="font-bold text-gray-800 mb-3 text-sm uppercase tracking-wider">Karyawan</h5>
                            <div class="overflow-x-auto mb-2">
                                <table class="min-w-full divide-y divide-gray-200 border border-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-bold text-gray-500">Nama</th>
                                            <th class="px-4 py-2 text-left text-xs font-bold text-gray-500">Departemen</th>
                                            <th class="px-4 py-2 text-center text-xs font-bold text-gray-500 w-32">Nilai Akhir</th>
                                            <th class="px-4 py-2 text-center text-xs font-bold text-gray-500 w-40">Kategori</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white">
                                        @foreach($data['karyawan'] as $ass)
                                        <tr>
                                            <td class="px-4 py-2 text-sm font-medium text-gray-900">{{ $ass->assessee->name }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-600">{{ $ass->assessee->department->name ?? '-' }}</td>
                                            <td class="px-4 py-2 text-center text-sm font-bold text-gray-900">{{ number_format(($ass->final_score / 5) * 100, 2) }}</td>
                                            <td class="px-4 py-2 text-center text-xs font-bold">{{ \App\Services\AssessmentService::getCategory($ass->final_score) }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                    @else
                        <div class="text-center text-gray-500 py-6 italic">Belum ada data penilaian di cabang ini.</div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection
