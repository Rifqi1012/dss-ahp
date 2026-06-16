@extends('layouts.app')

@section('title', 'Tambah Karyawan')
@section('header_title', 'Tambah Karyawan Baru')

@section('content')
<div x-data="employeeForm()" class="bg-white rounded-lg shadow p-6 max-w-4xl mx-auto">
    <form action="{{ route('admin.karyawan.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Kolom Kiri: Data Pribadi & Preview -->
            <div>
                <h4 class="text-md font-semibold text-[#1e3a5f] border-b border-gray-200 pb-2 mb-4">Step 1 - Data Pribadi</h4>
                
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" x-model="name" @input.debounce.500ms="fetchEmailPreview()" value="{{ old('name') }}" required
                        class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="nik" class="block text-sm font-medium text-gray-700 mb-1">NIK (Nomor Induk Karyawan)</label>
                    <input type="text" name="nik" id="nik" value="{{ old('nik') }}"
                        class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2 @error('nik') border-red-500 @enderror">
                    @error('nik')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="hire_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Masuk Kerja</label>
                    <input type="date" name="hire_date" id="hire_date" value="{{ old('hire_date', date('Y-m-d')) }}"
                        class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2 @error('hire_date') border-red-500 @enderror">
                    @error('hire_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Preview Akun Panel -->
                <div class="bg-blue-50 rounded-lg p-4 border border-blue-100">
                    <h5 class="text-sm font-semibold text-blue-800 mb-2 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Preview Akun Sistem
                    </h5>
                    <div class="text-sm text-gray-700 space-y-1">
                        <p><strong>Email:</strong> <span x-text="emailPreview || 'Ketik nama untuk melihat...'" class="text-blue-600"></span></p>
                        <p><strong>Password:</strong> <span class="text-gray-500 font-mono">password</span> <span class="text-xs text-gray-400">(dapat direset nanti)</span></p>
                    </div>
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
                            <option value="{{ $branch->id }}" data-ispusat="{{ $branch->is_pusat ? '1' : '0' }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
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
                    <p x-show="branchId && departments.length === 0" class="mt-1 text-xs text-orange-500">Tidak ada departemen di cabang ini.</p>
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
            </div>
        </div>

        <div class="flex justify-end space-x-3 pt-6 mt-6 border-t border-gray-200">
            <a href="{{ route('admin.karyawan.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1e3a5f]">
                Batal
            </a>
            <button type="submit" class="bg-[#1e3a5f] border border-transparent rounded-md shadow-sm py-2 px-4 inline-flex justify-center text-sm font-medium text-white hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1e3a5f]">
                Simpan & Generate Akun
            </button>
        </div>
    </form>
</div>

<script>
function employeeForm() {
    return {
        name: '{{ old('name') }}',
        emailPreview: '',
        branchId: '{{ old('branch_id') }}',
        departmentId: '{{ old('department_id') }}',
        jabatanId: '{{ old('jabatan_id') }}',
        departments: [],
        jabatans: [],
        
        init() {
            if (this.name) this.fetchEmailPreview();
            if (this.branchId) this.handleBranchChange(true);
        },
        
        fetchEmailPreview() {
            if (!this.name.trim()) {
                this.emailPreview = '';
                return;
            }
            fetch(`/api/internal/email-preview?name=${encodeURIComponent(this.name)}`)
                .then(res => res.json())
                .then(data => {
                    this.emailPreview = data.email;
                });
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

            // Fetch jabatans based on scope (get is_pusat data attr from selected option)
            const selectEl = document.getElementById('branch_id');
            const selectedOption = selectEl.options[selectEl.selectedIndex];
            const isPusat = selectedOption.getAttribute('data-ispusat') === '1';
            const scope = isPusat ? 'pusat' : 'cabang';

            fetch(`/api/internal/jabatan?scope=${scope}`)
                .then(res => res.json())
                .then(data => this.jabatans = data);
        }
    }
}
</script>
@endsection
