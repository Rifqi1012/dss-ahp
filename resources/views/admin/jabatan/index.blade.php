@extends('layouts.app')

@section('title', 'Kelola Jabatan')
@section('header_title', 'Kelola Jabatan')

@section('content')
<div class="bg-white rounded-lg shadow overflow-hidden" x-data="{ activeTab: 'pusat' }">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-[#1e3a5f]">Daftar Jabatan</h3>
        <a href="{{ route('admin.jabatan.create') }}" class="bg-[#1e3a5f] hover:bg-blue-900 text-white font-bold py-2 px-4 rounded text-sm transition duration-150">
            + Tambah Jabatan
        </a>
    </div>

    <div class="border-b border-gray-200">
        <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
            <button @click="activeTab = 'pusat'"
                :class="{ 'border-[#1e3a5f] text-[#1e3a5f]': activeTab === 'pusat', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'pusat' }"
                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-150">
                Jabatan Pusat
            </button>
            <button @click="activeTab = 'cabang'"
                :class="{ 'border-[#1e3a5f] text-[#1e3a5f]': activeTab === 'cabang', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'cabang' }"
                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-150">
                Jabatan Cabang
            </button>
        </nav>
    </div>

    <div class="p-0">
        <!-- Tab: Pusat -->
        <div x-show="activeTab === 'pusat'" style="display: none;" class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Jabatan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Level KPI</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role Sistem</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Jml Pemegang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pusatJabatans as $index => $jabatan)
                        @include('admin.jabatan._row', ['jabatan' => $jabatan, 'index' => $loop->iteration])
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">Belum ada data jabatan pusat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tab: Cabang -->
        <div x-show="activeTab === 'cabang'" style="display: none;" class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Jabatan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Level KPI</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role Sistem</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Jml Pemegang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($cabangJabatans as $index => $jabatan)
                        @include('admin.jabatan._row', ['jabatan' => $jabatan, 'index' => $loop->iteration])
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">Belum ada data jabatan cabang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<x-confirm-modal 
    title="Nonaktifkan Jabatan" 
    message="Yakin ingin menonaktifkan jabatan ini? Jika masih ada karyawan aktif yang menggunakannya, proses akan ditolak."
    form-method="DELETE"
/>
@endsection
