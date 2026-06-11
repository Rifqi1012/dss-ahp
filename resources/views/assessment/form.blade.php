@extends('layouts.app')

@section('title', 'Form Penilaian Karyawan')
@section('header_title', 'Form Penilaian')

@section('content')
<div x-data="assessmentForm()" class="pb-10">
    
    <!-- User Info Header -->
    <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden mb-6">
        <div class="bg-[#1e3a5f] px-6 py-4 flex justify-between items-center text-white">
            <div>
                <h2 class="text-xl font-bold">{{ $assessee->name }}</h2>
                <p class="text-blue-200 text-sm mt-1">{{ $assessee->jabatan->name ?? '-' }} | {{ $assessee->department->name ?? '-' }} - {{ $assessee->branch->name ?? '-' }}</p>
            </div>
            <div class="text-right">
                <div class="bg-blue-800 bg-opacity-50 px-3 py-1 rounded-lg text-sm inline-block mb-1 border border-blue-700">
                    <span class="font-bold text-blue-200">Periode:</span> {{ $activePeriod->name }}
                </div>
                <div class="text-xs text-yellow-300 font-medium">
                    Sisa waktu: {{ \Carbon\Carbon::now()->diffInDays($activePeriod->deadline_penilaian) }} hari lagi
                </div>
            </div>
        </div>
        
        <!-- Progress Bar -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center">
            <div class="w-full">
                <div class="flex justify-between items-center mb-1">
                    <span class="text-sm font-bold text-gray-700">Progress Pengisian</span>
                    <span class="text-sm font-bold" :class="isComplete ? 'text-green-600' : 'text-blue-600'" x-text="filledCount + ' dari ' + totalQuestions"></span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2.5">
                    <div class="h-2.5 rounded-full transition-all duration-300" :class="isComplete ? 'bg-green-500' : 'bg-blue-600'" :style="'width: ' + progressPercentage + '%'"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Forms -->
    <form id="assessmentForm" method="POST" action="{{ route('assessment.submit', $assessment->id) }}">
        @csrf

        <div class="space-y-6">
            @foreach($kpiTemplate->kpiCriteria as $index => $criteria)
                <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                    <div class="bg-gray-100 border-b border-gray-200 px-6 py-3 flex justify-between items-center">
                        <h3 class="font-bold text-gray-800 text-lg flex items-center">
                            <span class="bg-[#1e3a5f] text-white rounded-full w-8 h-8 flex items-center justify-center mr-3 text-sm">{{ chr(65 + $index) }}</span>
                            {{ $criteria->name }}
                        </h3>
                        <span class="text-xs font-bold text-gray-500 bg-gray-200 px-2 py-1 rounded-full">
                            Bobot: {{ number_format($criteria->ahp_weight * 100, 1) }}%
                        </span>
                    </div>
                    
                    <div class="divide-y divide-gray-100">
                        @foreach($criteria->kpiSubcriteria as $sub)
                            <div class="px-6 py-5 hover:bg-gray-50 transition-colors">
                                <div class="mb-3 flex justify-between">
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-base">{{ $sub->name }}</h4>
                                        <p class="text-sm text-gray-500 mt-1 italic">{{ $sub->description ?? 'Indikator penilaian...' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-semibold text-blue-600 bg-blue-50 border border-blue-100 px-2 py-1 rounded">
                                            Bobot Sub: {{ number_format($sub->ahp_weight * 100, 1) }}%
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="mt-4">
                                    <div class="flex flex-wrap gap-3">
                                        @php
                                            $currentScore = $existingScores[$sub->id] ?? null;
                                        @endphp
                                        
                                        @foreach([
                                            1 => 'Sangat Kurang',
                                            2 => 'Kurang',
                                            3 => 'Cukup',
                                            4 => 'Baik',
                                            5 => 'Sangat Baik'
                                        ] as $val => $label)
                                            <label class="relative flex items-center justify-center cursor-pointer">
                                                <input type="radio" 
                                                       name="scores[{{ $sub->id }}]" 
                                                       value="{{ $val }}" 
                                                       class="peer sr-only"
                                                       x-model="scores[{{ $sub->id }}]"
                                                       @change="updateProgress()">
                                                <div class="px-4 py-2 rounded-full border-2 text-sm font-medium transition-all
                                                    peer-checked:bg-[#1e3a5f] peer-checked:text-white peer-checked:border-[#1e3a5f]
                                                    text-gray-600 border-gray-300 hover:border-blue-400 hover:bg-blue-50 peer-focus:ring-2 peer-focus:ring-[#1e3a5f] peer-focus:ring-offset-2">
                                                    {{ $val }} - {{ $label }}
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Sticky Footer Action Bar -->
        <div class="fixed bottom-0 left-0 right-0 lg:left-64 bg-white border-t border-gray-200 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] p-4 z-40">
            <div class="max-w-7xl mx-auto flex justify-between items-center">
                <div class="text-sm font-medium text-gray-500">
                    <span x-show="isSaving" class="text-blue-600 flex items-center">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Menyimpan draft...
                    </span>
                    <span x-show="!isSaving && lastSaved" class="text-green-600">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Draft disimpan pada <span x-text="lastSaved"></span>
                    </span>
                </div>
                <div class="flex space-x-3">
                    <button type="button" @click="saveDraft()" class="px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1e3a5f]">
                        Simpan Draft
                    </button>
                    <button type="button" 
                            @click="if(isComplete) { saveDraft().then(success => { if(success) $dispatch('open-confirm-modal', { action: '{{ route('assessment.submit', $assessment->id) }}', method: 'POST', title: 'Finalisasi Penilaian', message: 'Setelah penilaian difinalisasi (submit), data tidak dapat diubah lagi dan akan digunakan untuk perhitungan bonus/promosi. Anda yakin ingin melanjutkan?' }) }) } else { alert('Silakan lengkapi semua ' + totalQuestions + ' indikator penilaian terlebih dahulu sebelum melakukan finalisasi.') }"
                            :class="isComplete ? 'bg-green-600 hover:bg-green-700 text-white shadow-sm' : 'bg-gray-300 text-gray-500 cursor-not-allowed'"
                            class="px-4 py-2 border border-transparent text-sm font-bold rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                        Submit Penilaian
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@php
    $totalQuestions = 0;
    foreach($kpiTemplate->kpiCriteria as $crit) {
        $totalQuestions += $crit->kpiSubcriteria->count();
    }
@endphp

<script>
function assessmentForm() {
    return {
        totalQuestions: {{ $totalQuestions }},
        scores: {!! json_encode(empty($existingScores) ? new stdClass() : (object) $existingScores) !!},
        isSaving: false,
        lastSaved: '',
        
        get filledCount() {
            return Object.keys(this.scores).filter(k => this.scores[k] !== null && this.scores[k] !== '').length;
        },
        
        get progressPercentage() {
            return this.totalQuestions > 0 ? Math.round((this.filledCount / this.totalQuestions) * 100) : 0;
        },
        
        get isComplete() {
            return this.filledCount === this.totalQuestions;
        },
        
        updateProgress() {
            // Auto-save on every change
            this.saveDraft();
        },
        
        saveDraft() {
            if (this.filledCount === 0) return Promise.resolve(false);
            
            this.isSaving = true;
            
            return fetch("{{ route('assessment.store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    assessment_id: {{ $assessment->id }},
                    scores: this.scores
                })
            })
            .then(res => res.json())
            .then(data => {
                this.isSaving = false;
                if (data.success) {
                    const now = new Date();
                    this.lastSaved = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
                    return true;
                } else {
                    alert(data.message || 'Terjadi kesalahan saat menyimpan draft.');
                    return false;
                }
            })
            .catch(err => {
                this.isSaving = false;
                console.error(err);
                alert('Gagal terhubung ke server. Periksa koneksi internet Anda.');
                return false;
            });
        }
    }
}
</script>

<x-confirm-modal />
@endsection
