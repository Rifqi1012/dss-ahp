@extends('layouts.app')

@section('title', 'Dashboard Direktur')
@section('header_title', 'Ringkasan Eksekutif')

@section('content')

@if(!$lastClosedPeriod)
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
        <div class="mx-auto w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center mb-4 text-blue-500">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Belum ada periode yang selesai</h2>
        <p class="text-gray-500 max-w-md mx-auto">Sistem belum memiliki data historis penilaian yang telah final (closed). Laporan dan ringkasan eksekutif akan muncul di sini setelah HRD menutup periode penilaian yang berjalan.</p>
        
        @if($activePeriod)
            <div class="mt-8 inline-block bg-blue-50 border border-blue-100 rounded-lg p-4">
                <p class="text-sm text-blue-800 font-medium">Periode saat ini sedang berjalan: <strong>{{ $activePeriod->name }}</strong></p>
                <p class="text-xs text-blue-600 mt-1">Batas waktu penilaian: {{ $activePeriod->deadline_penilaian->translatedFormat('d F Y') }}</p>
            </div>
        @endif
    </div>
@else
    
    <!-- Status Banner -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-bold text-gray-800">Laporan Eksekutif: {{ $lastClosedPeriod->name }}</h2>
            <p class="text-sm text-gray-500">Menampilkan data dari periode terakhir yang ditutup.</p>
        </div>
        @if($activePeriod)
            <div class="bg-blue-50 border border-blue-200 text-blue-800 text-sm px-4 py-2 rounded-full font-medium flex items-center shadow-sm">
                <span class="w-2 h-2 rounded-full bg-blue-600 mr-2 animate-pulse"></span>
                Periode Aktif: {{ $activePeriod->name }}
            </div>
        @endif
    </div>

    <!-- Big Overall Average -->
    @php
        $overallAvg = collect($branchAverages)->avg('average') ?? 0;
        $category = 'Sangat Kurang';
        $color = 'text-red-600';
        $bg = 'bg-red-50';
        $border = 'border-red-200';
        if ($overallAvg >= 4.5) { $category = 'Sangat Baik'; $color = 'text-emerald-600'; $bg = 'bg-emerald-50'; $border = 'border-emerald-200'; }
        elseif ($overallAvg >= 3.5) { $category = 'Baik'; $color = 'text-green-600'; $bg = 'bg-green-50'; $border = 'border-green-200'; }
        elseif ($overallAvg >= 2.5) { $category = 'Cukup'; $color = 'text-yellow-600'; $bg = 'bg-yellow-50'; $border = 'border-yellow-200'; }
        elseif ($overallAvg >= 1.5) { $category = 'Kurang'; $color = 'text-orange-600'; $bg = 'bg-orange-50'; $border = 'border-orange-200'; }
    @endphp
    
    <div class="mb-8 bg-white rounded-xl shadow-sm border {{ $border }} overflow-hidden flex flex-col md:flex-row">
        <div class="{{ $bg }} p-8 md:w-1/3 flex flex-col justify-center items-center text-center border-b md:border-b-0 md:border-r {{ $border }}">
            <p class="text-sm font-bold uppercase tracking-wider {{ $color }} opacity-80 mb-2">Nilai Rata-rata Keseluruhan</p>
            <div class="text-5xl font-black {{ $color }} mb-2">{{ number_format($overallAvg, 2) }}</div>
            <div class="inline-flex items-center px-3 py-1 rounded-full bg-white bg-opacity-60 font-semibold text-sm {{ $color }}">
                {{ $category }}
            </div>
        </div>
        <div class="p-8 md:w-2/3 flex flex-col justify-center">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Rata-rata Berdasarkan Jabatan</h3>
            <div class="space-y-4">
                @foreach([
                    ['name' => 'Kepala Cabang', 'key' => 'kepala_cabang', 'color' => 'bg-blue-500'],
                    ['name' => 'Kepala Divisi', 'key' => 'kepala_divisi', 'color' => 'bg-indigo-500'],
                    ['name' => 'Karyawan', 'key' => 'karyawan', 'color' => 'bg-teal-500']
                ] as $role)
                    @php 
                        $val = $roleAverages[$role['key']] ?? 0; 
                        $pct = ($val / 5) * 100;
                    @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium text-gray-700">{{ $role['name'] }}</span>
                            <span class="font-bold text-gray-900">{{ number_format($val, 2) }} / 5.00</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2.5">
                            <div class="{{ $role['color'] }} h-2.5 rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Branch Breakdown & Top Employees -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Branches -->
        <div class="lg:col-span-2">
            <div class="flex justify-between items-end mb-4">
                <h3 class="text-lg font-bold text-gray-800">Performa per Cabang</h3>
                <a href="{{ route('report.show', $lastClosedPeriod->id) }}" class="text-sm text-blue-600 hover:text-blue-800 hover:underline">Lihat Laporan Lengkap &rarr;</a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($branchAverages as $b)
                    @php
                        $bAvg = $b['average'];
                        $bCat = 'Sangat Kurang';
                        $bColor = 'bg-red-100 text-red-800 border-red-200';
                        if ($bAvg >= 4.5) { $bCat = 'Sangat Baik'; $bColor = 'bg-emerald-100 text-emerald-800 border-emerald-200'; }
                        elseif ($bAvg >= 3.5) { $bCat = 'Baik'; $bColor = 'bg-green-100 text-green-800 border-green-200'; }
                        elseif ($bAvg >= 2.5) { $bCat = 'Cukup'; $bColor = 'bg-yellow-100 text-yellow-800 border-yellow-200'; }
                        elseif ($bAvg >= 1.5) { $bCat = 'Kurang'; $bColor = 'bg-orange-100 text-orange-800 border-orange-200'; }
                        
                        // If no assessments
                        if ($b['count'] == 0) {
                            $bAvg = 0;
                            $bCat = 'Belum Ada Data';
                            $bColor = 'bg-gray-100 text-gray-600 border-gray-200';
                        }
                    @endphp
                    <div class="bg-white border rounded-lg p-5 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h4 class="font-bold text-gray-800 text-lg">{{ $b['branch']->name }}</h4>
                                <p class="text-xs text-gray-500">{{ $b['count'] }} penilaian</p>
                            </div>
                            <div class="text-2xl font-black {{ str_replace('bg-', 'text-', explode(' ', $bColor)[0]) }}">
                                {{ $b['count'] > 0 ? number_format($bAvg, 2) : '-' }}
                            </div>
                        </div>
                        <div class="mt-4">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-md border {{ $bColor }}">
                                {{ $bCat }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Top Employees -->
        <div>
            <h3 class="text-lg font-bold text-gray-800 mb-4">Top 5 Karyawan Terbaik</h3>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                @if($topEmployees->count() > 0)
                    <ul class="divide-y divide-gray-100">
                        @foreach($topEmployees as $index => $ass)
                            <li class="p-4 hover:bg-gray-50 flex items-center">
                                <div class="flex-shrink-0 mr-4">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm
                                        {{ $index == 0 ? 'bg-yellow-100 text-yellow-700 border border-yellow-300' : 
                                           ($index == 1 ? 'bg-gray-100 text-gray-600 border border-gray-300' : 
                                           ($index == 2 ? 'bg-orange-100 text-orange-800 border border-orange-300' : 
                                           'bg-blue-50 text-blue-600')) }}">
                                        {{ $index + 1 }}
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-900 truncate">{{ $ass->assessee->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ $ass->assessee->branch->name }} • {{ ucwords(str_replace('_', ' ', $ass->assessee->role)) }}</p>
                                </div>
                                <div class="font-bold text-emerald-600 ml-2">
                                    {{ number_format($ass->total_score, 2) }}
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="p-8 text-center text-gray-500 text-sm">
                        Belum ada data karyawan terbaik.
                    </div>
                @endif
            </div>
        </div>
    </div>

@endif

@endsection
