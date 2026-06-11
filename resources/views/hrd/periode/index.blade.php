@extends('layouts.app')

@section('title', 'Kelola Periode Penilaian')
@section('header_title', 'Kelola Periode Penilaian')

@section('content')

<!-- Statistic Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow p-5 border-l-4 border-gray-400">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-gray-100 mr-4">
                <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Periode</p>
                <p class="text-2xl font-bold text-gray-800">{{ $total }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-5 border-l-4 border-green-500 relative overflow-hidden">
        @if($active > 0)
        <div class="absolute top-0 right-0 -mt-2 -mr-2">
            <span class="flex h-6 w-6">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-6 w-6 bg-green-500"></span>
            </span>
        </div>
        @endif
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 mr-4">
                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Sedang Aktif</p>
                <p class="text-2xl font-bold text-gray-800">{{ $active }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-5 border-l-4 border-[#1e3a5f]">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 mr-4">
                <svg class="w-6 h-6 text-[#1e3a5f]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Periode Selesai</p>
                <p class="text-2xl font-bold text-gray-800">{{ $closed }}</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="p-6 border-b border-gray-200 sm:flex sm:justify-between sm:items-center">
        <h3 class="text-lg font-semibold text-[#1e3a5f] mb-4 sm:mb-0">Daftar Periode Penilaian</h3>
        <a href="{{ route('periode.create') }}" class="bg-[#1e3a5f] hover:bg-blue-900 text-white font-bold py-2 px-4 rounded text-sm transition duration-150 inline-block text-center">
            + Buat Periode Baru
        </a>
    </div>

    <div class="p-0 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Periode</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Mulai & Selesai</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deadline Penilaian</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Setup KPI</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($periods as $index => $period)
                @php
                    $hasKpiAtas = $period->kpiTemplates->where('type', 'atas')->count() > 0;
                    $hasKpiBawah = $period->kpiTemplates->where('type', 'bawah')->count() > 0;
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $index + 1 }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-gray-900">{{ $period->name }}</div>
                        <div class="text-xs text-gray-500 mt-1">Dibuat: {{ $period->created_at->format('d M Y') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $period->start_date->format('d M Y') }}</div>
                        <div class="text-xs text-gray-500 mt-1">s/d {{ $period->end_date->format('d M Y') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-semibold {{ $period->isDeadlinePassed() ? 'text-red-600' : 'text-orange-600' }}">
                            {{ $period->deadline_penilaian->format('d M Y') }}
                        </div>
                        @if($period->isActive())
                            <div class="text-xs mt-1 {{ $period->remaining_days <= 2 ? 'text-red-500 font-bold' : 'text-gray-500' }}">
                                {{ $period->remaining_days > 0 ? $period->remaining_days . ' hari lagi' : 'Waktu Habis' }}
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $period->status_color }}">
                            @if($period->isActive())
                                <span class="animate-pulse mr-1">●</span>
                            @endif
                            {{ $period->status_label }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex flex-col space-y-1">
                            <span class="text-xs {{ $hasKpiAtas ? 'text-green-600 font-medium' : 'text-gray-400' }}">
                                {!! $hasKpiAtas ? '✓' : '✗' !!} KPI Atas
                            </span>
                            <span class="text-xs {{ $hasKpiBawah ? 'text-green-600 font-medium' : 'text-gray-400' }}">
                                {!! $hasKpiBawah ? '✓' : '✗' !!} KPI Bawah
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        
                        @if($period->isDraft())
                            <a href="{{ route('periode.show', $period->id) }}" class="text-blue-600 hover:text-blue-900 mr-3 font-bold">Detail & Setup KPI</a>
                            <a href="{{ route('periode.edit', $period->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                            
                            <button type="button" @click="$dispatch('open-confirm-modal', { 
                                action: '{{ route('periode.activate', $period->id) }}',
                                title: 'Aktifkan Periode',
                                message: 'Anda yakin ingin mengaktifkan periode ini? Pastikan KPI Atas dan Bawah sudah di-setup. Periode yang aktif tidak dapat diedit lagi.'
                            })" class="text-green-600 hover:text-green-900 mr-3">Aktifkan</button>
                            
                            @if($period->kpiTemplates->count() == 0)
                                <button type="button" @click="$dispatch('open-confirm-modal', { action: '{{ route('periode.destroy', $period->id) }}', method: 'DELETE', title: 'Hapus Periode', message: 'Anda yakin ingin menghapus periode ini? Tindakan ini tidak dapat dibatalkan.' })" class="text-red-600 hover:text-red-900">Hapus</button>
                            @endif
                        @elseif($period->isActive())
                            <a href="{{ route('periode.show', $period->id) }}" class="text-blue-600 hover:text-blue-900 mr-3">Pantau</a>
                            
                            <button type="button" @click="$dispatch('open-confirm-modal', { 
                                action: '{{ route('periode.close', $period->id) }}',
                                title: 'Tutup Periode',
                                message: 'Anda yakin ingin menutup periode ini secara permanen? Form penilaian akan dikunci secara keseluruhan.'
                            })" class="text-gray-600 hover:text-gray-900 font-bold">Tutup Periode</button>
                        @else
                            <a href="{{ route('periode.show', $period->id) }}" class="text-blue-600 hover:text-blue-900">Lihat Detail</a>
                        @endif
                        
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">Belum ada data periode.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<x-confirm-modal 
    title="Konfirmasi Tindakan" 
    message="Apakah Anda yakin ingin melakukan tindakan ini?"
    form-method="POST"
/>
@endsection
