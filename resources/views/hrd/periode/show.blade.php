@extends('layouts.app')

@section('title', 'Detail Periode')
@section('header_title', 'Pemantauan Periode Penilaian')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <a href="{{ route('periode.index') }}" class="text-[#1e3a5f] hover:text-blue-800 font-medium text-sm flex items-center">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kembali ke Daftar
    </a>
    <div class="flex space-x-3">
        @if($periode->isActive())
            <button type="button" @click="$dispatch('open-confirm-modal', { 
                action: '{{ route('periode.close', $periode->id) }}',
                title: 'Tutup Periode',
                message: 'Anda yakin ingin menutup periode ini secara permanen? Seluruh KPI dan formulir akan terkunci menjadi arsip tertutup.'
            })" class="bg-gray-800 text-white hover:bg-black font-medium py-2 px-4 rounded text-sm transition duration-150 shadow-sm flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                Tutup Periode Secara Paksa
            </button>
        @endif
        @if($periode->isDraft())
            <button type="button" @click="$dispatch('open-confirm-modal', { 
                action: '{{ route('periode.activate', $periode->id) }}',
                title: 'Aktifkan Periode',
                message: 'Anda yakin ingin mengaktifkan periode ini? Pastikan KPI Atas dan Bawah sudah di-setup. Periode yang aktif tidak dapat diedit lagi.'
            })" class="bg-green-600 text-white hover:bg-green-700 font-medium py-2 px-4 rounded text-sm transition duration-150 shadow-sm flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Aktifkan Sekarang
            </button>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Kolom Detail Info & Countdown -->
    <div class="md:col-span-1 space-y-6">
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg leading-6 font-semibold text-gray-900">
                        Info Periode
                    </h3>
                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full {{ $periode->status_color }}">
                        {{ strtoupper($periode->status_label) }}
                    </span>
                </div>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div>
                    <span class="text-xs text-gray-500 uppercase font-semibold">Nama Periode</span>
                    <div class="mt-1 text-base font-bold text-[#1e3a5f]">{{ $periode->name }}</div>
                </div>
                <div>
                    <span class="text-xs text-gray-500 uppercase font-semibold">Jadwal Siklus</span>
                    <div class="mt-1 text-sm font-medium text-gray-900">{{ $periode->start_date->format('d M Y') }} - {{ $periode->end_date->format('d M Y') }}</div>
                </div>
                <div>
                    <span class="text-xs text-gray-500 uppercase font-semibold">Batas Akhir (Deadline) Penilaian</span>
                    <div class="mt-1 text-sm font-bold text-red-600">{{ $periode->deadline_penilaian->format('d M Y') }}</div>
                </div>
                <div>
                    <span class="text-xs text-gray-500 uppercase font-semibold">Pembuat</span>
                    <div class="mt-1 text-sm text-gray-700">{{ $periode->creator->name ?? 'Sistem' }}</div>
                </div>
            </div>
        </div>

        @if($periode->isActive())
            <!-- Countdown Timer AlpineJS -->
            <div x-data="countdownTimer('{{ $periode->deadline_penilaian->format('Y-m-d 23:59:59') }}')" x-init="startCountdown()" class="bg-[#1e3a5f] shadow rounded-lg overflow-hidden text-white">
                <div class="px-6 py-4 border-b border-blue-800 text-center">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-blue-200">Sisa Waktu Penilaian</h3>
                </div>
                <div class="px-6 py-6 flex justify-center space-x-4 text-center">
                    <div x-show="!isExpired" class="flex space-x-4">
                        <div class="flex flex-col">
                            <span class="text-3xl font-bold" x-text="days">00</span>
                            <span class="text-xs text-blue-300">HARI</span>
                        </div>
                        <span class="text-3xl font-bold text-blue-400">:</span>
                        <div class="flex flex-col">
                            <span class="text-3xl font-bold" x-text="hours">00</span>
                            <span class="text-xs text-blue-300">JAM</span>
                        </div>
                        <span class="text-3xl font-bold text-blue-400">:</span>
                        <div class="flex flex-col">
                            <span class="text-3xl font-bold" x-text="minutes">00</span>
                            <span class="text-xs text-blue-300">MNT</span>
                        </div>
                    </div>
                    <div x-show="isExpired" style="display: none;">
                        <span class="text-xl font-bold text-red-400">WAKTU HABIS</span>
                    </div>
                </div>
            </div>
            
            <script>
            function countdownTimer(deadlineStr) {
                return {
                    deadline: new Date(deadlineStr).getTime(),
                    days: '00',
                    hours: '00',
                    minutes: '00',
                    isExpired: false,
                    
                    startCountdown() {
                        this.updateTime();
                        setInterval(() => this.updateTime(), 60000); // update every minute
                    },
                    
                    updateTime() {
                        const now = new Date().getTime();
                        const distance = this.deadline - now;
                        
                        if (distance < 0) {
                            this.isExpired = true;
                            return;
                        }
                        
                        this.days = String(Math.floor(distance / (1000 * 60 * 60 * 24))).padStart(2, '0');
                        this.hours = String(Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))).padStart(2, '0');
                        this.minutes = String(Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60))).padStart(2, '0');
                    }
                }
            }
            </script>
        @endif
    </div>

    <!-- Kolom Progress & KPI -->
    <div class="md:col-span-2 space-y-6">
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200">
                <h3 class="text-lg leading-6 font-medium text-gray-900">
                    Status Setup Indikator (KPI)
                </h3>
            </div>
            <div class="px-6 py-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- KPI Atas -->
                    <div class="border rounded-lg p-4 flex items-center justify-between {{ $hasKpiAtas ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200' }}">
                        <div class="flex items-center">
                            @if($hasKpiAtas)
                                <div class="bg-green-100 rounded-full p-2 mr-3">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-gray-900">KPI Jabatan Atas</h4>
                                    <p class="text-xs text-green-600 font-medium mt-1">Sudah Diatur</p>
                                </div>
                            @else
                                <div class="bg-gray-200 rounded-full p-2 mr-3">
                                    <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-gray-900">KPI Jabatan Atas</h4>
                                    <p class="text-xs text-red-500 font-medium mt-1">Belum Diatur</p>
                                </div>
                            @endif
                        </div>
                        @if(!$hasKpiAtas && $periode->isDraft())
                            <a href="{{ route('kpi.index', ['period' => $periode->id, 'type' => 'atas']) }}" class="text-xs font-bold bg-[#1e3a5f] text-white py-1.5 px-3 rounded hover:bg-blue-900">Setup</a>
                        @elseif($hasKpiAtas)
                            <a href="{{ route('kpi.index', ['period' => $periode->id, 'type' => 'atas']) }}" class="text-xs font-bold text-[#1e3a5f] hover:underline">Lihat / Edit</a>
                        @endif
                    </div>

                    <!-- KPI Bawah -->
                    <div class="border rounded-lg p-4 flex items-center justify-between {{ $hasKpiBawah ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200' }}">
                        <div class="flex items-center">
                            @if($hasKpiBawah)
                                <div class="bg-green-100 rounded-full p-2 mr-3">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-gray-900">KPI Jabatan Bawah</h4>
                                    <p class="text-xs text-green-600 font-medium mt-1">Sudah Diatur</p>
                                </div>
                            @else
                                <div class="bg-gray-200 rounded-full p-2 mr-3">
                                    <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-gray-900">KPI Jabatan Bawah</h4>
                                    <p class="text-xs text-red-500 font-medium mt-1">Belum Diatur</p>
                                </div>
                            @endif
                        </div>
                        @if(!$hasKpiBawah && $periode->isDraft())
                            <a href="{{ route('kpi.index', ['period' => $periode->id, 'type' => 'bawah']) }}" class="text-xs font-bold bg-[#1e3a5f] text-white py-1.5 px-3 rounded hover:bg-blue-900">Setup</a>
                        @elseif($hasKpiBawah)
                            <a href="{{ route('kpi.index', ['period' => $periode->id, 'type' => 'bawah']) }}" class="text-xs font-bold text-[#1e3a5f] hover:underline">Lihat / Edit</a>
                        @endif
                    </div>
                </div>
                
                @if($periode->isDraft() && (!$hasKpiAtas || !$hasKpiBawah))
                    <div class="mt-4 text-xs text-red-500 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Periode tidak dapat diaktifkan sebelum semua KPI selesai diatur.
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200">
                <h3 class="text-lg leading-6 font-medium text-gray-900">
                    Statistik Progres Penilaian
                </h3>
            </div>
            <div class="px-6 py-6">
                @if($periode->isDraft())
                    <div class="text-center text-gray-500 py-4 text-sm flex flex-col items-center">
                        <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        Data statistik belum tersedia karena periode masih dalam status Draft.
                    </div>
                @else
                    <div class="space-y-5">
                        <!-- Mockup Statistik -->
                        <div>
                            <div class="flex justify-between text-sm font-medium mb-1">
                                <span class="text-gray-700">Kepala Cabang Menilai Kepala Divisi</span>
                                <span class="text-blue-600">0 dari 0 (0%)</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-blue-600 h-2.5 rounded-full" style="width: 0%"></div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="flex justify-between text-sm font-medium mb-1">
                                <span class="text-gray-700">HRD Menilai Kepala Divisi (Pusat)</span>
                                <span class="text-purple-600">0 dari 0 (0%)</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-purple-600 h-2.5 rounded-full" style="width: 0%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-sm font-medium mb-1">
                                <span class="text-gray-700">Kepala Divisi Menilai Karyawan</span>
                                <span class="text-emerald-600">0 dari 0 (0%)</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-emerald-600 h-2.5 rounded-full" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<x-confirm-modal 
    title="Konfirmasi Tindakan" 
    message="Apakah Anda yakin ingin melanjutkan tindakan ini?"
    form-method="POST"
/>
@endsection
