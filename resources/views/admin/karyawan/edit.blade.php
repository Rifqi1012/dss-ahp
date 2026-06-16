@extends('layouts.app')

@section('title', 'Edit Karyawan')
@section('header_title', 'Edit Data Karyawan')

@section('content')
<div x-data="employeeForm()" class="bg-white rounded-lg shadow p-6 max-w-4xl mx-auto">
    
    <div class="mb-6 bg-yellow-50 border-l-4 border-yellow-400 p-4">
        <div class="flex items-start">
            <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
            <div class="ml-3">
                <p class="text-sm text-yellow-700">
                    <strong>Catatan Penting:</strong> Mengubah "Pilih Jabatan" akan otomatis memperbarui hak akses sistem (Role) pada akun pengguna sesuai dengan role jabatan baru.
                </p>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.karyawan.update', $karyawan->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Kolom Kiri: Data Pribadi -->
            <div>
                <h4 class="text-md font-semibold text-[#1e3a5f] border-b border-gray-200 pb-2 mb-4">Step 1 - Data Pribadi</h4>
                
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $karyawan->name) }}" required
                        class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="nik" class="block text-sm font-medium text-gray-700 mb-1">NIK (Nomor Induk Karyawan)</label>
                    <input type="text" name="nik" id="nik" value="{{ old('nik', $karyawan->nik) }}"
                        class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2 @error('nik') border-red-500 @enderror">
                    @error('nik')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="hire_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Masuk Kerja</label>
                    <input type="date" name="hire_date" id="hire_date" value="{{ old('hire_date', $karyawan->hire_date) }}"
                        class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2 @error('hire_date') border-red-500 @enderror">
                    @error('hire_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Kolom Kanan: Penempatan -->
            <div>
                <h4 class="text-md font-semibold text-[#1e3a5f] border-b border-gray-200 pb-2 mb-4">Step 2 - Penempatan</h4>
                
                <div class="mb-4">
                    <label for="branch_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Cabang <span class="text-red-500">*</span></label>
                    <select name="branch_id" id="branch_id" x-model="branchId" @change="handleBranchChange()" required
                        class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2 @error('branch_id') border-red-500 @enderror">
                        <option value="">-- Pilih Cabang --</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" data-ispusat="{{ $branch->is_pusat ? '1' : '0' }}" {{ old('branch_id', $karyawan->branch_id) == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }} {{ $branch->is_pusat ? '(Kantor Pusat)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('branch_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="department_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Departemen <span class="text-red-500">*</span></label>
                    <select name="department_id" id="department_id" x-model="departmentId" :disabled="departments.length === 0" required
                        class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2 disabled:bg-gray-100 @error('department_id') border-red-500 @enderror">
                        <option value="">-- Pilih Departemen --</option>
                        <template x-for="dept in departments" :key="dept.id">
                            <option :value="dept.id" x-text="dept.name" :selected="departmentId == dept.id"></option>
                        </template>
                    </select>
                    @error('department_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="jabatan_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Jabatan <span class="text-red-500">*</span></label>
                    <select name="jabatan_id" id="jabatan_id" x-model="jabatanId" :disabled="jabatans.length === 0" required
                        class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2 disabled:bg-gray-100 @error('jabatan_id') border-red-500 @enderror">
                        <option value="">-- Pilih Jabatan --</option>
                        <template x-for="jab in jabatans" :key="jab.id">
                            <option :value="jab.id" x-text="jab.name" :selected="jabatanId == jab.id"></option>
                        </template>
                    </select>
                    @error('jabatan_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4 mt-6">
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', $karyawan->is_active) ? 'checked' : '' }} class="focus:ring-[#1e3a5f] h-4 w-4 text-[#1e3a5f] border-gray-300 rounded">
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="is_active" class="font-medium text-gray-700">Status Aktif</label>
                            <p class="text-gray-500">Uncheck untuk menonaktifkan karyawan (tidak dapat login).</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end space-x-3 pt-6 mt-6 border-t border-gray-200">
            <a href="{{ route('admin.karyawan.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1e3a5f]">
                Batal
            </a>
            <button type="submit" class="bg-[#1e3a5f] border border-transparent rounded-md shadow-sm py-2 px-4 inline-flex justify-center text-sm font-medium text-white hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1e3a5f]">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
function employeeForm() {
    return {
        branchId: '{{ old('branch_id', $karyawan->branch_id) }}',
        departmentId: '{{ old('department_id', $karyawan->department_id) }}',
        jabatanId: '{{ old('jabatan_id', $karyawan->jabatan_id) }}',
        departments: [],
        jabatans: [],
        
        init() {
            if (this.branchId) {
                this.handleBranchChange(true);
            }
        },
        
        handleBranchChange(isInit = false) {
            if (!isInit) {
                this.departmentId = '';
                this.jabatanId = '';
            }
            
            if (!this.branchId) {
                this.departments = [];
                this.jabatans = [];
                return;
            }

            // Fetch departments
            fetch(`/api/internal/departments?branch_id=${this.branchId}`)
                .then(res => res.json())
                .then(data => this.departments = data);

            // Fetch jabatans based on scope
            // We wait a bit to let DOM update if needed, but selecting options works directly
            setTimeout(() => {
                const selectEl = document.getElementById('branch_id');
                if(!selectEl) return;
                const selectedOption = selectEl.options[selectEl.selectedIndex];
                if(!selectedOption) return;
                const isPusat = selectedOption.getAttribute('data-ispusat') === '1';
                const scope = isPusat ? 'pusat' : 'cabang';

                fetch(`/api/internal/jabatan?scope=${scope}`)
                    .then(res => res.json())
                    .then(data => this.jabatans = data);
            }, 100);
        }
    }
}
</script>
@endsection
