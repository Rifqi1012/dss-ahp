@extends('layouts.app')

@section('title', 'Profil Saya')
@section('header_title', 'Pengaturan Akun')

@section('content')
<x-page-header title="Profil Saya" subtitle="Kelola informasi pribadi dan pengaturan keamanan akun Anda." />

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    
    <!-- Profil Info (Read Only) -->
    <div class="md:col-span-1">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden sticky top-6">
            <div class="bg-[#1e3a5f] p-6 text-center">
                <div class="mx-auto h-24 w-24 rounded-full bg-white flex items-center justify-center shadow-lg mb-4">
                    <span class="text-3xl font-black text-[#1e3a5f]">{{ substr($user->name, 0, 2) }}</span>
                </div>
                <h2 class="text-xl font-bold text-white">{{ $user->name }}</h2>
                <p class="text-blue-200 text-sm mt-1">{{ $user->email }}</p>
                <div class="mt-3">
                    <x-badge type="info" text="{{ ucwords(str_replace('_', ' ', $user->role)) }}" />
                </div>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">NIK</p>
                    <p class="font-medium text-gray-900">{{ $user->nik ?? '-' }}</p>
                </div>
                <div class="pt-4 border-t border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Cabang</p>
                    <p class="font-medium text-gray-900">{{ $user->branch->name ?? '-' }}</p>
                </div>
                <div class="pt-4 border-t border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Departemen</p>
                    <p class="font-medium text-gray-900">{{ $user->department->name ?? '-' }}</p>
                </div>
                <div class="pt-4 border-t border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Jabatan</p>
                    <p class="font-medium text-gray-900">{{ $user->jabatan->name ?? '-' }}</p>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 text-xs text-gray-500 text-center">
                Untuk mengubah data profil, silakan hubungi HRD Pusat.
            </div>
        </div>
    </div>

    <!-- Ubah Password Form -->
    <div class="md:col-span-2">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-800 border-b border-gray-100 pb-4 mb-6">Ubah Kata Sandi</h3>
            
            <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700">Kata Sandi Saat Ini</label>
                    <div class="mt-1">
                        <input type="password" name="current_password" id="current_password" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md" required>
                    </div>
                    @error('current_password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi Baru</label>
                    <div class="mt-1">
                        <input type="password" name="password" id="password" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md" required>
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Kata Sandi Baru</label>
                    <div class="mt-1">
                        <input type="password" name="password_confirmation" id="password_confirmation" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md" required>
                    </div>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit" class="bg-blue-600 border border-transparent rounded-md shadow-sm py-2 px-4 inline-flex justify-center text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
