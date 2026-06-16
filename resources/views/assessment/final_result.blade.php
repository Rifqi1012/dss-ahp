@extends('layouts.app')

@section('title', 'Rekap Hasil Penilaian')
@section('header_title', 'Rekap Hasil Penilaian Multi-Evaluator')

@section('content')
@php
    $score = $finalAssessment->final_score;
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

<div class="max-w-5xl mx-auto space-y-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ $finalAssessment->period->name }}</h2>
                <p class="text-sm text-gray-500">Hasil Kalkulasi Gabungan Multi-Evaluator</p>
            </div>
            <a href="{{ route('assessment.my-results') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                &larr; Kembali ke Daftar
            </a>
        </div>
        
        <div class="p-8 gap-8">
            <div class="flex flex-col items-center justify-center p-8 bg-gray-50 rounded-xl border border-gray-100">
                <span class="text-sm font-medium text-gray-500 mb-2 uppercase tracking-wide">Nilai Akhir</span>
                <div class="flex items-end space-x-2 mb-4">
                    <span class="text-7xl font-black {{ $color }}">{{ number_format($score, 2) }}</span>
                    <span class="text-2xl font-bold text-gray-300 pb-2">/ 5.00</span>
                </div>
                <span class="px-6 py-2 rounded-full border {{ $bgClass }} {{ $color }} text-sm font-bold uppercase tracking-wider">
                    {{ $label }}
                </span>
            </div>
            
            <div class="flex flex-col justify-center space-y-6">
                <div>
                    <h3 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider">Rincian Nilai Evaluator</h3>
                    <div class="space-y-4">
                        @if($finalAssessment->hrd_score)
                        <div class="flex justify-between items-center p-3 bg-white border border-gray-100 rounded-lg shadow-sm">
                            <span class="font-medium text-gray-700">HRD</span>
                            <span class="text-lg font-bold text-gray-900">{{ number_format($finalAssessment->hrd_score, 2) }}</span>
                        </div>
                        @endif
                        
                        @if($finalAssessment->kepala_cabang_score)
                        <div class="flex justify-between items-center p-3 bg-white border border-gray-100 rounded-lg shadow-sm">
                            <span class="font-medium text-gray-700">Kepala Cabang</span>
                            <span class="text-lg font-bold text-gray-900">{{ number_format($finalAssessment->kepala_cabang_score, 2) }}</span>
                        </div>
                        @endif
                        
                        @if($finalAssessment->kepala_divisi_score)
                        <div class="flex justify-between items-center p-3 bg-white border border-gray-100 rounded-lg shadow-sm">
                            <span class="font-medium text-gray-700">Kepala Divisi</span>
                            <span class="text-lg font-bold text-gray-900">{{ number_format($finalAssessment->kepala_divisi_score, 2) }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-bold text-gray-900 mb-4">Akses Detail AHP per Evaluator</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($rawAssessments as $raw)
            <a href="{{ route('assessment.result', $raw->id) }}" class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-xl hover:border-[#1e3a5f] hover:shadow-md transition-all group">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-lg">
                        {{ substr($raw->assessor->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase">{{ str_replace('_', ' ', $raw->assessment_role) }}</p>
                        <p class="text-lg font-bold text-gray-900">{{ $raw->assessor->name }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-xl font-black text-[#1e3a5f] group-hover:scale-110 transition-transform">{{ number_format($raw->total_score, 2) }}</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
