@extends('layouts.app')

@section('title', 'Kelola Karyawan')
@section('header_title', 'Kelola Karyawan')

@section('content')
<!-- Success Modal for new Account Generation -->
@if(session('account_created'))
    <div x-data="{ show: true }" x-show="show" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="show" x-transition.opacity class="fixed inset-0 bg-gray-500/75 transition-opacity" aria-hidden="true" @click="show = false"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="show" 
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="relative z-10 inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                Karyawan Berhasil Ditambahkan
                            </h3>
                            <div class="mt-2 text-sm text-gray-500">
                                <p class="mb-2">Sistem telah membuatkan akun untuk pengguna ini secara otomatis:</p>
                                <div class="bg-gray-50 p-3 rounded border border-gray-200 text-left font-mono text-sm break-all" id="account-details">
                                    Nama &nbsp;&nbsp;&nbsp;&nbsp;: {{ session('account_created')['name'] }}<br>
                                    Email &nbsp;&nbsp;&nbsp;: {{ session('account_created')['email'] }}<br>
                                    Password : {{ session('account_created')['password'] }}<br>
                                    Role &nbsp;&nbsp;&nbsp;&nbsp;: <span class="capitalize">{{ session('account_created')['role'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" @click="navigator.clipboard.writeText(document.getElementById('account-details').innerText); alert('Info akun disalin!');" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-[#1e3a5f] text-base font-medium text-white hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1e3a5f] sm:ml-3 sm:w-auto sm:text-sm">
                        Salin Info Akun
                    </button>
                    <button type="button" @click="show = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1e3a5f] sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="p-6 border-b border-gray-200 sm:flex sm:justify-between sm:items-center">
        <h3 class="text-lg font-semibold text-[#1e3a5f] mb-4 sm:mb-0">Daftar Karyawan</h3>
        <a href="{{ route('admin.karyawan.create') }}" class="bg-[#1e3a5f] hover:bg-blue-900 text-white font-bold py-2 px-4 rounded text-sm transition duration-150 inline-block text-center">
            + Tambah Karyawan
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-gray-50 p-4 border-b border-gray-200">
        <form action="{{ route('admin.karyawan.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4" x-data="{
            branchId: '{{ request('branch_id') }}',
            deptId: '{{ request('department_id') }}',
            departments: [],
            fetchDepartments() {
                if(!this.branchId) { this.departments = []; return; }
                fetch('/api/internal/departments?branch_id=' + this.branchId)
                    .then(res => res.json())
                    .then(data => this.departments = data);
            }
        }" x-init="fetchDepartments()">
            <div class="flex-1">
                <label class="block text-xs font-medium text-gray-700 mb-1">Cabang</label>
                <select name="branch_id" x-model="branchId" @change="deptId=''; fetchDepartments()" class="w-full text-sm border-gray-300 rounded-md focus:ring-[#1e3a5f] focus:border-[#1e3a5f]">
                    <option value="">Semua Cabang</option>
                    @foreach($branches as $b)
                        <option value="{{ $b->id }}">{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1">
                <label class="block text-xs font-medium text-gray-700 mb-1">Departemen</label>
                <select name="department_id" x-model="deptId" class="w-full text-sm border-gray-300 rounded-md focus:ring-[#1e3a5f] focus:border-[#1e3a5f]">
                    <option value="">Semua Departemen</option>
                    <template x-for="dept in departments" :key="dept.id">
                        <option :value="dept.id" x-text="dept.name" :selected="deptId == dept.id"></option>
                    </template>
                </select>
            </div>
            <div class="flex-1">
                <label class="block text-xs font-medium text-gray-700 mb-1">Jabatan</label>
                <select name="jabatan_id" class="w-full text-sm border-gray-300 rounded-md focus:ring-[#1e3a5f] focus:border-[#1e3a5f]">
                    <option value="">Semua Jabatan</option>
                    @foreach($jabatans as $j)
                        <option value="{{ $j->id }}" {{ request('jabatan_id') == $j->id ? 'selected' : '' }}>{{ $j->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1">
                <label class="block text-xs font-medium text-gray-700 mb-1">Status</label>
                <select name="is_active" class="w-full text-sm border-gray-300 rounded-md focus:ring-[#1e3a5f] focus:border-[#1e3a5f]">
                    <option value="">Semua Status</option>
                    <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded text-sm w-full transition duration-150 border border-gray-300">
                    Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <div class="p-0 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-white">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIK / Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak / Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penempatan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($employees as $index => $emp)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $employees->firstItem() + $index }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-gray-900">{{ $emp->name }}</div>
                        <div class="text-xs text-gray-500 mt-1">NIK: {{ $emp->nik ?: '-' }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-blue-600">{{ $emp->email }}</div>
                        <div class="text-xs text-gray-500 mt-1 capitalize border border-gray-200 rounded px-1.5 py-0.5 inline-block">{{ str_replace('_', ' ', $emp->role) }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900 font-medium">{{ $emp->jabatan->name ?? '-' }}</div>
                        <div class="text-xs text-gray-500 mt-1">{{ $emp->department->name ?? '-' }} • {{ $emp->branch->name ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($emp->is_active)
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route('admin.karyawan.show', $emp->id) }}" class="text-blue-600 hover:text-blue-900 mr-3">Detail</a>
                        <a href="{{ route('admin.karyawan.edit', $emp->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                        
                        <button type="button" @click="$dispatch('open-confirm-modal', { action: '{{ route('admin.karyawan.reset-password', $emp->id) }}' })" class="text-orange-600 hover:text-orange-900 mr-3" title="Reset Password ke: password">Reset Pass</button>

                        @if($emp->is_active)
                            <button type="button" @click="$dispatch('open-confirm-modal', { action: '{{ route('admin.karyawan.toggle-active', $emp->id) }}' })" class="text-red-600 hover:text-red-900">Nonaktifkan</button>
                        @else
                            <button type="button" @click="$dispatch('open-confirm-modal', { action: '{{ route('admin.karyawan.toggle-active', $emp->id) }}' })" class="text-green-600 hover:text-green-900">Aktifkan</button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">Data karyawan tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($employees->hasPages())
    <div class="p-4 border-t border-gray-200">
        {{ $employees->links() }}
    </div>
    @endif
</div>

<x-confirm-modal 
    title="Konfirmasi Tindakan" 
    message="Apakah Anda yakin ingin melakukan tindakan ini pada akun karyawan?"
    form-method="POST"
/>
@endsection
