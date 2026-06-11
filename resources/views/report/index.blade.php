@extends('layouts.app')

@section('title', 'Laporan Penilaian')
@section('header_title', 'Direktori Laporan')

@section('content')

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Daftar Laporan Berdasarkan Periode</h3>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-white">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Periode</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Total Dinilai</th>
                    <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Rata-rata Keseluruhan</th>
                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($reportData as $row)
                    @php 
                        $p = $row['period'];
                        $isClosed = $p->status === 'closed';
                        $isActive = $p->status === 'active';
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-900">{{ $p->name }}</div>
                            <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($p->start_date)->translatedFormat('M Y') }} - {{ \Carbon\Carbon::parse($p->end_date)->translatedFormat('M Y') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($isClosed)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Selesai (Closed)</span>
                            @elseif($isActive)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Sedang Berjalan</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Draft</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">
                            {{ $row['total_assessed'] }} <span class="text-xs text-gray-500">orang</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($row['total_assessed'] > 0)
                                <span class="text-sm font-bold {{ $row['avg_score'] >= 3.5 ? 'text-emerald-600' : ($row['avg_score'] >= 2.5 ? 'text-yellow-600' : 'text-red-600') }}">
                                    {{ number_format($row['avg_score'], 2) }}
                                </span>
                            @else
                                <span class="text-sm text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            @if($row['total_assessed'] > 0)
                                <a href="{{ route('report.show', $p->id) }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-md transition-colors">Lihat Laporan Lengkap</a>
                            @else
                                <span class="text-gray-400 text-xs italic">Belum ada data</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">
                            Belum ada satupun periode penilaian yang dibuat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
