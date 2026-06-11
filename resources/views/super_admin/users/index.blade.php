@extends('layouts.app')

@section('title', 'Manajemen User')
@section('header_title', 'Manajemen User')

@section('content')
<x-page-header title="Manajemen User" subtitle="Kelola semua akun pengguna di dalam sistem">
    <a href="{{ route('super_admin.users.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
        + Tambah User
    </a>
</x-page-header>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-6">
    <div class="p-4 border-b border-gray-200 bg-gray-50">
        <form action="{{ route('super_admin.users.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
            <div class="w-full md:w-1/3">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari User</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Nama, Email, NIK..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
            </div>
            <div class="w-full md:w-1/4">
                <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select name="role" id="role" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    <option value="">Semua Role</option>
                    <option value="direktur" {{ request('role') == 'direktur' ? 'selected' : '' }}>Direktur</option>
                    <option value="hrd" {{ request('role') == 'hrd' ? 'selected' : '' }}>HRD</option>
                    <option value="kepala_cabang" {{ request('role') == 'kepala_cabang' ? 'selected' : '' }}>Kepala Cabang</option>
                    <option value="kepala_divisi" {{ request('role') == 'kepala_divisi' ? 'selected' : '' }}>Kepala Divisi</option>
                    <option value="karyawan" {{ request('role') == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                    <option value="super_admin" {{ request('role') == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                </select>
            </div>
            <div class="w-full md:w-1/4">
                <label for="branch_id" class="block text-sm font-medium text-gray-700 mb-1">Cabang</label>
                <select name="branch_id" id="branch_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    <option value="">Semua Cabang</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Filter
                </button>
                <a href="{{ route('super_admin.users.index') }}" class="ml-2 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-gray-500 hover:text-gray-700">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama & Email</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role & Status</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi & Dept</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($users as $u)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold uppercase">
                                        {{ substr($u->name, 0, 2) }}
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $u->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $u->email }}</div>
                                    @if($u->nik) <div class="text-xs text-gray-400">NIK: {{ $u->nik }}</div> @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($u->role === 'super_admin')
                                <x-badge type="danger" text="Super Admin" />
                            @else
                                <x-badge type="info" text="{{ ucwords(str_replace('_', ' ', $u->role)) }}" />
                            @endif
                            <div class="mt-1">
                                @if($u->is_active)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">Nonaktif</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $u->branch->name ?? '-' }}</div>
                            <div class="text-sm text-gray-500">{{ $u->department->name ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex justify-end gap-2">
                                @if($u->role !== 'super_admin')
                                    <form action="{{ route('super_admin.users.reset-password', $u->id) }}" method="POST" onsubmit="return confirm('Reset password user ini ke default (password)?');">
                                        @csrf
                                        <button type="submit" class="text-yellow-600 hover:text-yellow-900 bg-yellow-50 px-2 py-1 rounded">Reset Pass</button>
                                    </form>
                                @endif
                                
                                <a href="{{ route('super_admin.users.edit', $u->id) }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 px-2 py-1 rounded">Edit</a>
                                
                                @if($u->role !== 'super_admin')
                                    <form action="{{ route('super_admin.users.toggle-active', $u->id) }}" method="POST" onsubmit="return confirm('Yakin mengubah status aktif user ini?');">
                                        @csrf
                                        <button type="submit" class="text-gray-600 hover:text-gray-900 bg-gray-100 px-2 py-1 rounded">
                                            {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('super_admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin MENGHAPUS user ini secara permanen? Data penilaian yang terkait mungkin akan hilang.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 px-2 py-1 rounded">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                            Tidak ada user yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($users->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
