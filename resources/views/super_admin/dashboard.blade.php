@extends('layouts.app')

@section('title', 'Dashboard Super Admin')
@section('header_title', 'Dashboard Analitik')

@section('content')
<div class="space-y-6">

    <!-- Statistik Utama -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Karyawan</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalKaryawan }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Cabang</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalCabang }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Periode</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalPeriode }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Penilaian Selesai</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $penilaianSelesai }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Progress Penilaian Berjalan -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Progress Periode Aktif</h3>
            @if($activePeriod)
                <div class="mb-4">
                    <p class="text-sm text-gray-500 mb-1">Periode:</p>
                    <p class="font-medium text-gray-800">{{ $activePeriod->name }}</p>
                </div>

                <div class="space-y-4 mt-6">
                    @foreach([
                        ['label' => 'Kepala Cabang', 'key' => 'kepala_cabang'],
                        ['label' => 'Kepala Divisi (Pusat)', 'key' => 'kepala_divisi_pusat'],
                        ['label' => 'Kepala Divisi (Cabang)', 'key' => 'kepala_divisi_cabang'],
                        ['label' => 'Karyawan', 'key' => 'karyawan']
                    ] as $item)
                        @php
                            $prog = $progress[$item['key']];
                            $percentage = $prog['total'] > 0 ? round(($prog['done'] / $prog['total']) * 100) : 0;
                        @endphp
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-medium text-gray-700">{{ $item['label'] }}</span>
                                <span class="text-gray-500">{{ $prog['done'] }} / {{ $prog['total'] }} ({{ $percentage }}%)</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state 
                    title="Tidak ada periode aktif" 
                    message="Saat ini tidak ada periode penilaian yang sedang berjalan." 
                />
            @endif
        </div>

        <!-- Rata-rata Skor per Cabang (Periode Terakhir) -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Rata-rata Skor per Cabang</h3>
            @if($latestPeriod && count($branchScores) > 0)
                <div class="mb-4">
                    <p class="text-sm text-gray-500 mb-1">Periode Terakhir Selesai:</p>
                    <p class="font-medium text-gray-800">{{ $latestPeriod->name }}</p>
                </div>

                <div class="space-y-4 mt-6">
                    @foreach($branchScores as $bs)
                        @php
                            $percentage = ($bs['avg_score'] / 5) * 100;
                            
                            $colorClass = 'bg-gray-400';
                            if ($bs['avg_score'] >= 4.5) $colorClass = 'bg-green-500';
                            elseif ($bs['avg_score'] >= 3.5) $colorClass = 'bg-blue-500';
                            elseif ($bs['avg_score'] >= 2.5) $colorClass = 'bg-yellow-500';
                            else $colorClass = 'bg-red-500';
                        @endphp
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-medium text-gray-700">{{ $bs['name'] }}</span>
                                <span class="font-bold text-gray-900">{{ number_format($bs['avg_score'], 2) }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="{{ $colorClass }} h-3 rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-6 flex justify-end">
                    <a href="{{ route('report.show', $latestPeriod->id) }}" class="text-sm font-medium text-blue-600 hover:text-blue-500">Lihat Laporan Lengkap &rarr;</a>
                </div>
            @else
                <x-empty-state 
                    title="Data belum tersedia" 
                    message="Belum ada data periode yang selesai untuk dianalisis." 
                />
            @endif
        </div>
    </div>
</div>
@endsection
