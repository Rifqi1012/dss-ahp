@extends('layouts.app')

@section('title', 'Kelola Departemen')
@section('header_title', 'Kelola Departemen')

@section('content')
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="p-6 border-b border-gray-200 sm:flex sm:justify-between sm:items-center">
        <h3 class="text-lg font-semibold text-[#1e3a5f] mb-4 sm:mb-0">Daftar Departemen</h3>
        
        <div class="flex flex-col sm:flex-row sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
            <form action="{{ route('admin.departemen.index') }}" method="GET" x-data @change="$el.submit()" class="flex items-center">
                <label for="branch_id" class="mr-2 text-sm text-gray-600">Filter Cabang:</label>
                <select name="branch_id" id="branch_id" class="text-sm border-gray-300 rounded-md focus:ring-[#1e3a5f] focus:border-[#1e3a5f]">
                    <option value="">-- Semua Cabang --</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                            {{ $branch->name }} {{ $branch->is_pusat ? '(Pusat)' : '' }}
                        </option>
                    @endforeach
                </select>
            </form>

            <a href="{{ route('admin.departemen.create') }}" class="bg-[#1e3a5f] hover:bg-blue-900 text-white font-bold py-2 px-4 rounded text-sm transition duration-150 inline-block text-center">
                + Tambah Departemen
            </a>
        </div>
    </div>

    <div class="p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Departemen</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cabang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($departments as $index => $dept)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $index + 1 }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $dept->name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-500">{{ $dept->branch->name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($dept->is_active)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('admin.departemen.edit', $dept->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                            
                            @if($dept->is_active)
                                <button type="button" @click="$dispatch('open-confirm-modal', { action: '{{ route('admin.departemen.destroy', $dept->id) }}' })" class="text-red-600 hover:text-red-900">Nonaktifkan</button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">Belum ada data departemen.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<x-confirm-modal 
    title="Nonaktifkan Departemen" 
    message="Yakin ingin menonaktifkan departemen ini? Data tidak akan terhapus namun statusnya menjadi nonaktif."
    form-method="DELETE"
/>
@endsection
