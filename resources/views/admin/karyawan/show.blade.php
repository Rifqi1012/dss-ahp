@extends('layouts.app')

@section('title', 'Detail Karyawan')
@section('header_title', 'Detail Data Karyawan')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <a href="{{ route('admin.karyawan.index') }}" class="text-[#1e3a5f] hover:text-blue-800 font-medium text-sm flex items-center">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kembali ke Daftar
    </a>
    <div class="flex space-x-3">
        <a href="{{ route('admin.karyawan.edit', $karyawan->id) }}" class="bg-indigo-50 text-indigo-700 border border-indigo-200 hover:bg-indigo-100 font-medium py-2 px-4 rounded text-sm transition duration-150">
            Edit Karyawan
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Kolom Info Karyawan -->
    <div class="md:col-span-2 space-y-6">
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200">
                <h3 class="text-lg leading-6 font-medium text-gray-900">
                    Informasi Pribadi & Penempatan
                </h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                    Detail profil dan posisi karyawan di perusahaan.
                </p>
            </div>
            <div class="px-6 py-5">
                <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Nama Lengkap</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $karyawan->name }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">NIK</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $karyawan->nik ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Cabang</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $karyawan->branch->name ?? '-' }} {!! ($karyawan->branch && $karyawan->branch->is_pusat) ? '<span class="text-xs text-purple-600">(Pusat)</span>' : '' !!}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Departemen</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $karyawan->department->name ?? '-' }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Jabatan</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $karyawan->jabatan->name ?? '-' }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Tanggal Masuk</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $karyawan->hire_date ? date('d M Y', strtotime($karyawan->hire_date)) : '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200">
                <h3 class="text-lg leading-6 font-medium text-gray-900">
                    Riwayat Penilaian (AHP)
                </h3>
            </div>
            <div class="px-6 py-5 text-center text-gray-500 text-sm">
                Belum ada data penilaian untuk karyawan ini.
            </div>
        </div>
    </div>

    <!-- Kolom Akun -->
    <div class="md:col-span-1">
        <div class="bg-white shadow rounded-lg overflow-hidden sticky top-6">
            <div class="px-6 py-5 border-b border-gray-200">
                <h3 class="text-lg leading-6 font-medium text-gray-900">
                    Akun Sistem
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Akses login karyawan.
                </p>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div>
                    <span class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Status</span>
                    <div class="mt-1">
                        @if($karyawan->is_active)
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Akun Aktif</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Dinonaktifkan</span>
                        @endif
                    </div>
                </div>
                
                <div>
                    <span class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Email Login</span>
                    <div class="mt-1 text-sm text-gray-900 bg-gray-50 p-2 rounded border border-gray-200 select-all">
                        {{ $karyawan->email }}
                    </div>
                </div>

                <div>
                    <span class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Hak Akses (Role)</span>
                    <div class="mt-1 text-sm text-gray-900 capitalize">
                        {{ str_replace('_', ' ', $karyawan->role) }}
                    </div>
                </div>

                <div class="pt-4 mt-2 border-t border-gray-200">
                    <button type="button" @click="$dispatch('open-confirm-modal', { action: '{{ route('admin.karyawan.reset-password', $karyawan->id) }}' })" 
                        class="w-full flex justify-center items-center px-4 py-2 border border-orange-300 shadow-sm text-sm font-medium rounded-md text-orange-700 bg-orange-50 hover:bg-orange-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 mb-3">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                        Reset Password
                    </button>
                    
                    <p class="text-xs text-gray-500 text-center">
                        Password akan di-reset kembali menjadi: <strong class="font-mono text-gray-700">password</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<x-confirm-modal 
    title="Reset Password Karyawan" 
    message="Anda yakin ingin mereset password akun ini? Karyawan nantinya dapat login menggunakan password 'password'."
    form-method="POST"
/>
@endsection
