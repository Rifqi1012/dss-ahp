@extends('layouts.app')

@section('title', isset($type) ? ($type == 'kepala_cabang' ? 'Penilaian Kepala Cabang' : 'Penilaian Kepala Divisi Pusat') : 'Daftar Penilaian')
@section('header_title', isset($type) ? ($type == 'kepala_cabang' ? 'Daftar Penilaian Kepala Cabang' : 'Daftar Penilaian Kepala Divisi Pusat') : 'Daftar Penilaian')

@section('content')

@if(!$activePeriod)
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 shadow-sm">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700 font-medium">
                    Tidak ada periode penilaian yang aktif saat ini.
                </p>
            </div>
        </div>
    </div>
@else
    @php
        $isPassed = $activePeriod->isDeadlinePassed();
    @endphp

    @if($isPassed)
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 shadow-sm">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700 font-bold">
                        Periode penilaian telah berakhir. Anda tidak dapat lagi mengubah form penilaian.
                    </p>
                    <p class="text-xs text-red-600 mt-1">Deadline: {{ $activePeriod->deadline_penilaian->translatedFormat('d F Y H:i') }}</p>
                </div>
            </div>
        </div>
    @else
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 shadow-sm" x-data="deadlineTimer('{{ $activePeriod->deadline_penilaian->toIso8601String() }}')">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-500" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3 flex-1 flex justify-between items-center">
                    <div>
                        <p class="text-sm text-blue-700 font-bold">
                            Periode Aktif: {{ $activePeriod->name }}
                        </p>
                        <p class="text-xs text-blue-600 mt-1">Batas Waktu Penilaian: {{ $activePeriod->deadline_penilaian->translatedFormat('d F Y H:i') }}</p>
                    </div>
                    <div class="text-right">
                        <span class="text-xs font-bold text-blue-800 bg-blue-200 px-2 py-1 rounded-full" x-text="timeLeft">Menghitung sisa waktu...</span>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
            <h3 class="text-lg font-bold text-[#1e3a5f]">Daftar Karyawan Untuk Dinilai</h3>
        </div>
        
        @if($assessableUsers->isEmpty())
            <div class="p-8 text-center text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <p>Tidak ada karyawan yang berada di bawah kewenangan Anda untuk periode ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Karyawan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jabatan / Departemen</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status Penilaian</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($assessableUsers as $user)
                            @php
                                $assessment = $assessments->get($user->id);
                                $status = $assessment ? $assessment->status : 'belum';
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-[#1e3a5f] flex items-center justify-center text-white font-bold text-sm">
                                                {{ substr($user->name, 0, 2) }}
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $user->nik ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $user->jabatan->name ?? '-' }}</div>
                                    <div class="text-xs text-gray-500">{{ $user->department->name ?? '-' }} | {{ $user->branch->name ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @if($status === 'belum')
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            Belum Dinilai
                                        </span>
                                    @elseif($status === 'draft')
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            Tersimpan (Draft)
                                        </span>
                                    @elseif($status === 'submitted')
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Selesai
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    @if($status === 'submitted')
                                        <a href="{{ route('assessment.result', $assessment->id) }}" class="text-[#1e3a5f] hover:text-blue-900 font-bold bg-blue-50 px-3 py-1 rounded">Lihat Hasil</a>
                                    @elseif($isPassed)
                                        <span class="text-gray-400 italic text-xs">Terkunci</span>
                                    @else
                                        @if($status === 'belum')
                                            <a href="{{ route('assessment.create', $user->id) }}" class="text-white bg-[#1e3a5f] hover:bg-blue-900 px-3 py-1 rounded font-bold transition-colors">Nilai Sekarang</a>
                                        @elseif($status === 'draft')
                                            <a href="{{ route('assessment.create', $user->id) }}" class="text-yellow-900 bg-yellow-400 hover:bg-yellow-500 px-3 py-1 rounded font-bold transition-colors">Lanjutkan</a>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endif

<script>
function deadlineTimer(deadlineIso) {
    return {
        deadline: new Date(deadlineIso).getTime(),
        timeLeft: '',
        
        init() {
            this.updateTimer();
            setInterval(() => this.updateTimer(), 1000);
        },
        
        updateTimer() {
            const now = new Date().getTime();
            const distance = this.deadline - now;
            
            if (distance < 0) {
                this.timeLeft = "Waktu Habis";
                return;
            }
            
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            
            this.timeLeft = `Sisa waktu: ${days}h ${hours}j ${minutes}m`;
        }
    }
}
</script>
@endsection
