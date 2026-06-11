@extends('layouts.app')

@section('title', 'Dashboard HRD')
@section('header_title', 'Dashboard HRD')

@section('content')

<!-- Stat Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-600">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Karyawan Aktif</p>
                <p class="text-2xl font-bold text-gray-900">{{ $totalEmployees }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-green-500">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Cabang Aktif</p>
                <p class="text-2xl font-bold text-gray-900">{{ $activeBranches }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-purple-500">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Status Periode</p>
                <p class="text-lg font-bold {{ $activePeriod ? 'text-green-600' : 'text-gray-500' }}">
                    {{ $activePeriod ? 'Aktif' : 'Tidak Ada' }}
                </p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-yellow-500">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Progress Keseluruhan</p>
                @php
                    $totalAll = 0; $assessedAll = 0;
                    foreach($progress as $p) {
                        $totalAll += $p['total'];
                        $assessedAll += $p['assessed'];
                    }
                    $pct = $totalAll > 0 ? round(($assessedAll / $totalAll) * 100) : 0;
                @endphp
                <p class="text-2xl font-bold text-gray-900">{{ $pct }}%</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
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
                    <h3 class="font-bold text-gray-800">Antrean Penilaian Anda (Kepala Cabang)</h3>
                    <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded">{{ $unassessedKepalaCabang->count() }} Belum Dinilai</span>
                </div>
                <div class="p-0">
                    @if($unassessedKepalaCabang->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cabang</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($unassessedKepalaCabang->take(5) as $user)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $user->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->branch->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('assessment.create', $user->id) }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 px-3 py-1 rounded-md text-xs">Nilai Sekarang</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($unassessedKepalaCabang->count() > 5)
                        <div class="p-3 text-center border-t border-gray-100">
                            <a href="{{ route('assessment.index', ['type' => 'kepala_cabang']) }}" class="text-sm text-blue-600 hover:underline">Lihat Semua Antrean &rarr;</a>
                        </div>
                        @endif
                    @else
                        <div class="p-8 text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p>Luar biasa! Anda telah menyelesaikan seluruh penilaian untuk Kepala Cabang.</p>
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
    <div class="space-y-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-800 mb-4">Akses Cepat</h3>
            <div class="space-y-3">
                <a href="{{ route('karyawan.index') }}" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors group">
                    <div class="bg-blue-100 text-blue-600 p-2 rounded mr-3 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div>
                        <p class="font-medium text-sm text-gray-800">Kelola Karyawan</p>
                        <p class="text-xs text-gray-500">Tambah atau nonaktifkan akun</p>
                    </div>
                </a>
                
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
    </div>
</div>

@endsection
