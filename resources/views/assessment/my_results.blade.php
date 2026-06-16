@extends('layouts.app')

@section('title', 'Hasil Penilaian Saya')
@section('header_title', 'Hasil Penilaian Saya')

@section('content')

@if($finalAssessments->isEmpty())
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-10 text-center">
        <svg class="mx-auto h-16 w-16 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <h3 class="text-lg font-medium text-gray-900 mb-1">Belum Ada Hasil Penilaian</h3>
        <p class="text-gray-500">Anda belum menerima hasil penilaian kinerja yang telah difinalisasi.</p>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($finalAssessments as $assessment)
            @php
                $score = $assessment->final_score;
                if ($score >= 4.5) {
                    $color = 'text-green-600';
                    $bgClass = 'bg-green-50 border-green-200';
                    $label = 'Sangat Baik';
                } elseif ($score >= 3.5) {
                    $color = 'text-blue-600';
                    $bgClass = 'bg-blue-50 border-blue-200';
                    $label = 'Baik';
                } elseif ($score >= 2.5) {
                    $color = 'text-yellow-600';
                    $bgClass = 'bg-yellow-50 border-yellow-200';
                    $label = 'Cukup';
                } elseif ($score >= 1.5) {
                    $color = 'text-orange-600';
                    $bgClass = 'bg-orange-50 border-orange-200';
                    $label = 'Kurang';
                } else {
                    $color = 'text-red-600';
                    $bgClass = 'bg-red-50 border-red-200';
                    $label = 'Sangat Kurang';
                }
            @endphp
            
            <a href="{{ route('assessment.final_result', $assessment->id) }}" class="block group relative bg-white rounded-xl shadow-sm hover:shadow-md transition-all duration-300 border border-gray-200 overflow-hidden">
                <div class="absolute top-0 right-0 p-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                        {{ \Carbon\Carbon::parse($assessment->updated_at)->translatedFormat('d M Y') }}
                    </span>
                </div>
                
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-1 group-hover:text-[#1e3a5f] transition-colors">{{ $assessment->period->name }}</h3>
                    <p class="text-xs text-gray-500 mb-4">Nilai Multi-Evaluator</p>
                    
                    <div class="flex items-end space-x-3 mb-4">
                        <div class="text-5xl font-black {{ $color }}">{{ number_format($score, 2) }}</div>
                        <div class="text-lg font-medium text-gray-400 mb-1">/ 5.00</div>
                    </div>
                    
                    <div class="text-xs text-gray-600 space-y-1 mb-4">
                        @if($assessment->hrd_score) 
                        <div class="flex justify-between"><span>HRD:</span> <span class="font-semibold">{{ number_format($assessment->hrd_score, 2) }}</span></div> 
                        @endif
                        @if($assessment->kepala_cabang_score) 
                        <div class="flex justify-between"><span>Kepala Cabang:</span> <span class="font-semibold">{{ number_format($assessment->kepala_cabang_score, 2) }}</span></div> 
                        @endif
                        @if($assessment->kepala_divisi_score) 
                        <div class="flex justify-between"><span>Kepala Divisi:</span> <span class="font-semibold">{{ number_format($assessment->kepala_divisi_score, 2) }}</span></div> 
                        @endif
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <span class="px-3 py-1 rounded-full border {{ $bgClass }} {{ $color }} text-xs font-bold uppercase tracking-wider">
                            {{ $label }}
                        </span>
                    </div>
                </div>
                
                <div class="bg-gray-50 px-6 py-3 border-t border-gray-100 flex justify-between items-center group-hover:bg-[#1e3a5f] group-hover:text-white transition-colors">
                    <span class="text-sm font-medium">Lihat Rekap Penilaian</span>
                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </a>
        @endforeach
    </div>
@endif

@endsection
