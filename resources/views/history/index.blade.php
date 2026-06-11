@extends('layouts.app')

@section('title', 'Histori Penilaian')
@section('header_title', 'Histori Penilaian')

@section('content')

<!-- Filter Bar -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
    <form action="{{ route('history.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Periode</label>
            <select name="period_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                <option value="">Semua Periode</option>
                @foreach($periods as $p)
                    <option value="{{ $p->id }}" {{ request('period_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Cabang</label>
            <select name="branch_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                <option value="">Semua Cabang</option>
                @foreach($branches as $b)
                    <option value="{{ $b->id }}" {{ request('branch_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Jabatan</label>
            <select name="role" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                <option value="">Semua Jabatan</option>
                <option value="kepala_cabang" {{ request('role') == 'kepala_cabang' ? 'selected' : '' }}>Kepala Cabang</option>
                <option value="kepala_divisi" {{ request('role') == 'kepala_divisi' ? 'selected' : '' }}>Kepala Divisi</option>
                <option value="karyawan" {{ request('role') == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Pencarian Nama</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
        </div>
        <div class="flex items-end space-x-2">
            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md shadow-sm transition-colors text-sm">Terapkan</button>
            <a href="{{ route('history.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-2 px-4 rounded-md transition-colors text-sm border border-gray-300">Reset</a>
        </div>
    </form>
</div>

<!-- History Table -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tgl Submit</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama & Jabatan</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Periode</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Penilai</th>
                    <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Nilai AHP</th>
                    <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($histories as $row)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $row->created_at->format('d M Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-900">{{ $row->assessee->name }}</div>
                            <div class="text-xs text-gray-500">{{ ucwords(str_replace('_', ' ', $row->assessee->role)) }} • {{ $row->assessee->branch->name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $row->period->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $row->assessor->name ?? 'Sistem' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="text-sm font-black">{{ number_format($row->total_score, 2) }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @php
                                $cat = \App\Services\AssessmentService::getCategory($row->total_score);
                                $catColor = 'bg-gray-100 text-gray-800';
                                if ($cat == 'Sangat Baik') $catColor = 'bg-emerald-100 text-emerald-800';
                                elseif ($cat == 'Baik') $catColor = 'bg-green-100 text-green-800';
                                elseif ($cat == 'Cukup') $catColor = 'bg-yellow-100 text-yellow-800';
                                elseif ($cat == 'Kurang') $catColor = 'bg-orange-100 text-orange-800';
                                elseif ($cat == 'Sangat Kurang') $catColor = 'bg-red-100 text-red-800';
                            @endphp
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-md {{ $catColor }}">
                                {{ $cat }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('assessment.result', $row->id) }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-md transition-colors">Lihat Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">
                            Tidak ada data histori penilaian yang ditemukan dengan kriteria tersebut.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($histories->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $histories->links() }}
        </div>
    @endif
</div>

@endsection
