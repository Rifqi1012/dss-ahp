@extends('layouts.app')

@section('title', 'Hasil Penilaian Karyawan')
@section('header_title', 'Hasil Penilaian')

@section('content')

<div class="max-w-5xl mx-auto pb-10">
    <div class="mb-4">
        <a href="javascript:history.back()" class="text-[#1e3a5f] hover:underline font-medium text-sm flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>

    <!-- Header Card -->
    <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden mb-6">
        <div class="bg-[#1e3a5f] px-6 py-4 flex justify-between items-center text-white">
            <div>
                <h2 class="text-2xl font-bold">{{ $assessment->assessee->name }}</h2>
                <p class="text-blue-200 text-sm mt-1">{{ $assessment->assessee->jabatan->name ?? '-' }} | {{ $assessment->assessee->department->name ?? '-' }} - {{ $assessment->assessee->branch->name ?? '-' }}</p>
            </div>
            <div class="text-right">
                <div class="bg-blue-800 bg-opacity-50 px-3 py-1 rounded-lg text-sm inline-block mb-1 border border-blue-700">
                    <span class="font-bold text-blue-200">Periode:</span> {{ $assessment->period->name }}
                </div>
                <div class="text-xs text-blue-300">
                    Dinilai oleh: {{ $assessment->assessor->name }}
                </div>
                <div class="text-xs text-blue-300">
                    Disubmit: {{ $assessment->submitted_at ? \Carbon\Carbon::parse($assessment->submitted_at)->translatedFormat('d M Y H:i') : '-' }}
                </div>
            </div>
        </div>
        
        <!-- Score Summary -->
        <div class="px-6 py-8 bg-gray-50 flex flex-col md:flex-row items-center justify-center border-b border-gray-200">
            @php
                $score = $assessment->total_score;
                if ($score >= 4.5) {
                    $color = 'text-green-600';
                    $bgClass = 'bg-green-100 border-green-200';
                    $label = 'Sangat Baik';
                } elseif ($score >= 3.5) {
                    $color = 'text-blue-600';
                    $bgClass = 'bg-blue-100 border-blue-200';
                    $label = 'Baik';
                } elseif ($score >= 2.5) {
                    $color = 'text-yellow-600';
                    $bgClass = 'bg-yellow-100 border-yellow-200';
                    $label = 'Cukup';
                } elseif ($score >= 1.5) {
                    $color = 'text-orange-600';
                    $bgClass = 'bg-orange-100 border-orange-200';
                    $label = 'Kurang';
                } else {
                    $color = 'text-red-600';
                    $bgClass = 'bg-red-100 border-red-200';
                    $label = 'Sangat Kurang';
                }
            @endphp
            
            <div class="text-center md:mr-12 mb-6 md:mb-0">
                <div class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-2">Nilai Akhir AHP</div>
                <div class="text-6xl font-black {{ $color }} drop-shadow-sm">
                    {{ number_format($score, 2) }} <span class="text-2xl text-gray-400 font-medium">/ 5.00</span>
                </div>
            </div>
            
            <div class="text-center">
                <div class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-2">Kategori Kinerja</div>
                <div class="px-6 py-3 rounded-full border-2 {{ $bgClass }} {{ $color }} font-black text-2xl uppercase tracking-widest shadow-sm inline-block">
                    {{ $label }}
                </div>
            </div>
        </div>
        
        <!-- Bar Chart (Pure CSS) -->
        <div class="px-6 py-6">
            <h3 class="text-base font-bold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-[#1e3a5f]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Distribusi Nilai Per Kriteria
            </h3>
            <div class="space-y-4">
                @foreach($criteriaScores as $cs)
                    @php
                        // Percentage of score relative to its max possible score
                        $scorePercentage = $cs['max_score'] > 0 ? ($cs['score'] / $cs['max_score']) * 100 : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-semibold text-gray-700">{{ $cs['name'] }} <span class="text-gray-400 font-normal">(Bobot: {{ number_format($cs['weight'], 1) }}%)</span></span>
                            <span class="font-bold text-[#1e3a5f]">{{ number_format($cs['score'], 2) }} / {{ number_format($cs['max_score'], 2) }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-[#1e3a5f] h-3 rounded-full transition-all" style="width: {{ $scorePercentage }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Details Table -->
    <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <h3 class="text-base font-bold text-gray-800 flex items-center">
                <svg class="w-5 h-5 mr-2 text-[#1e3a5f]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                Rincian Penilaian (AHP)
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-white">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/3">Kriteria & Sub-kriteria</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai Input (1-5)</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Bobot Kriteria</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Bobot Sub</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider bg-blue-50 text-[#1e3a5f] font-bold">Nilai Tertimbang</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($assessment->kpiTemplate->kpiCriteria as $crit)
                        <tr class="bg-gray-50 border-t-2 border-gray-200">
                            <td colspan="5" class="px-6 py-2 font-bold text-gray-800 text-sm">
                                {{ $crit->name }}
                            </td>
                        </tr>
                        @foreach($crit->kpiSubcriteria as $sub)
                            @php
                                $detail = $detailsDict[$sub->id] ?? null;
                                $score = $detail ? $detail->score : 0;
                                $weighted = $detail ? $detail->weighted_score : 0;
                            @endphp
                            <tr class="hover:bg-blue-50/50 transition-colors">
                                <td class="px-6 py-3 pl-10">
                                    <div class="text-sm font-medium text-gray-900">{{ $sub->name }}</div>
                                </td>
                                <td class="px-6 py-3 text-center">
                                    <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-[#1e3a5f] text-white font-bold text-sm">
                                        {{ $score }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-center text-sm text-gray-500">
                                    {{ number_format($crit->ahp_weight * 100, 1) }}%
                                </td>
                                <td class="px-6 py-3 text-center text-sm text-gray-500">
                                    {{ number_format($sub->ahp_weight * 100, 1) }}%
                                </td>
                                <td class="px-6 py-3 text-center text-sm font-black text-blue-700 bg-blue-50/30">
                                    {{ number_format($weighted, 4) }}
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                    <tr class="bg-gray-800 text-white border-t-4 border-[#1e3a5f]">
                        <td colspan="4" class="px-6 py-4 text-right font-bold uppercase tracking-wider">
                            Total Skor Akhir
                        </td>
                        <td class="px-6 py-4 text-center text-lg font-black text-yellow-300">
                            {{ number_format($assessment->total_score, 4) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
