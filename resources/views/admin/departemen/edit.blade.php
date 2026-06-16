@extends('layouts.app')

@section('title', 'Edit Departemen')
@section('header_title', 'Edit Departemen')

@section('content')
<div class="bg-white rounded-lg shadow p-6 max-w-2xl">
    <form action="{{ route('admin.departemen.update', $departemen->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label for="branch_id" class="block text-sm font-medium text-gray-700 mb-1">Cabang <span class="text-red-500">*</span></label>
            <select name="branch_id" id="branch_id" required
                class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2 @error('branch_id') border-red-500 @enderror">
                <option value="">-- Pilih Cabang --</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" {{ old('branch_id', $departemen->branch_id) == $branch->id ? 'selected' : '' }}>
                        {{ $branch->name }} {{ $branch->is_pusat ? '(Kantor Pusat)' : '' }}
                    </option>
                @endforeach
            </select>
            @error('branch_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Departemen <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name', $departemen->name) }}" required
                class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2 @error('name') border-red-500 @enderror">
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <div class="flex items-start">
                <div class="flex items-center h-5">
                    <input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', $departemen->is_active) ? 'checked' : '' }} class="focus:ring-[#1e3a5f] h-4 w-4 text-[#1e3a5f] border-gray-300 rounded">
                </div>
                <div class="ml-3 text-sm">
                    <label for="is_active" class="font-medium text-gray-700">Status Aktif</label>
                    <p class="text-gray-500">Departemen ini akan tersedia dalam daftar.</p>
                </div>
            </div>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.departemen.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1e3a5f]">
                Batal
            </a>
            <button type="submit" class="bg-[#1e3a5f] border border-transparent rounded-md shadow-sm py-2 px-4 inline-flex justify-center text-sm font-medium text-white hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1e3a5f]">
                Update
            </button>
        </div>
    </form>
</div>
@endsection
