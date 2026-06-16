@extends('layouts.app')

@section('title', 'Edit Jabatan')
@section('header_title', 'Edit Jabatan')

@section('content')
<div class="bg-white rounded-lg shadow p-6 max-w-3xl">
    <form action="{{ route('admin.jabatan.update', $jabatan->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-5">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Jabatan <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name', $jabatan->name) }}" required
                class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2 @error('name') border-red-500 @enderror">
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5 border border-gray-200 rounded-md p-4">
            <label class="block text-sm font-medium text-gray-700 mb-3">Level KPI <span class="text-red-500">*</span></label>
            <div class="flex flex-col sm:flex-row sm:space-x-6 space-y-2 sm:space-y-0">
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="level_atas" name="level" type="radio" value="atas" {{ old('level', $jabatan->level) == 'atas' ? 'checked' : '' }} required class="focus:ring-[#1e3a5f] h-4 w-4 text-[#1e3a5f] border-gray-300">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="level_atas" class="font-medium text-gray-700">KPI Jabatan Atas</label>
                        <p class="text-gray-500 text-xs mt-1">Untuk menilai Kepala Cabang dan Kepala Divisi.</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="level_bawah" name="level" type="radio" value="bawah" {{ old('level', $jabatan->level) == 'bawah' ? 'checked' : '' }} required class="focus:ring-[#1e3a5f] h-4 w-4 text-[#1e3a5f] border-gray-300">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="level_bawah" class="font-medium text-gray-700">KPI Jabatan Bawah</label>
                        <p class="text-gray-500 text-xs mt-1">Untuk menilai Karyawan operasional.</p>
                    </div>
                </div>
            </div>
            @error('level')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5 border border-gray-200 rounded-md p-4">
            <label class="block text-sm font-medium text-gray-700 mb-3">Berlaku Untuk (Scope) <span class="text-red-500">*</span></label>
            <div class="flex flex-col sm:flex-row sm:space-x-6 space-y-2 sm:space-y-0">
                <div class="flex items-center">
                    <input id="scope_pusat" name="scope" type="radio" value="pusat" {{ old('scope', $jabatan->scope) == 'pusat' ? 'checked' : '' }} required class="focus:ring-[#1e3a5f] h-4 w-4 text-[#1e3a5f] border-gray-300">
                    <label for="scope_pusat" class="ml-3 block text-sm font-medium text-gray-700">Kantor Pusat</label>
                </div>
                <div class="flex items-center">
                    <input id="scope_cabang" name="scope" type="radio" value="cabang" {{ old('scope', $jabatan->scope) == 'cabang' ? 'checked' : '' }} required class="focus:ring-[#1e3a5f] h-4 w-4 text-[#1e3a5f] border-gray-300">
                    <label for="scope_cabang" class="ml-3 block text-sm font-medium text-gray-700">Kantor Cabang</label>
                </div>
                <div class="flex items-center">
                    <input id="scope_all" name="scope" type="radio" value="all" {{ old('scope', $jabatan->scope) == 'all' ? 'checked' : '' }} required class="focus:ring-[#1e3a5f] h-4 w-4 text-[#1e3a5f] border-gray-300">
                    <label for="scope_all" class="ml-3 block text-sm font-medium text-gray-700">Semua</label>
                </div>
            </div>
            @error('scope')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label class="block text-sm font-medium text-gray-700 mb-1">Role Sistem</label>
            
            <div class="bg-gray-100 border border-gray-200 rounded-md p-3 text-sm text-gray-700 capitalize flex items-center justify-between cursor-not-allowed">
                <span>{{ str_replace('_', ' ', $jabatan->role_system) }}</span>
                <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            
            <p class="text-gray-500 text-xs mt-2">
                <strong class="text-gray-700">Role sistem terkunci</strong> dan tidak dapat diubah setelah jabatan dibuat, untuk menjaga konsistensi hak akses akun yang sudah terdaftar dengan jabatan ini.
            </p>
        </div>

        <div class="mb-6">
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi / Keterangan (Opsional)</label>
            <textarea name="description" id="description" rows="3"
                class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2">{{ old('description', $jabatan->description) }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <div class="flex items-start">
                <div class="flex items-center h-5">
                    <input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', $jabatan->is_active) ? 'checked' : '' }} class="focus:ring-[#1e3a5f] h-4 w-4 text-[#1e3a5f] border-gray-300 rounded">
                </div>
                <div class="ml-3 text-sm">
                    <label for="is_active" class="font-medium text-gray-700">Status Aktif</label>
                    <p class="text-gray-500">Jabatan dapat digunakan dalam sistem.</p>
                </div>
            </div>
        </div>

        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
            <a href="{{ route('admin.jabatan.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1e3a5f]">
                Batal
            </a>
            <button type="submit" class="bg-[#1e3a5f] border border-transparent rounded-md shadow-sm py-2 px-4 inline-flex justify-center text-sm font-medium text-white hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1e3a5f]">
                Update
            </button>
        </div>
    </form>
</div>
@endsection
