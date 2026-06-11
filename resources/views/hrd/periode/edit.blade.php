@extends('layouts.app')

@section('title', 'Edit Periode')
@section('header_title', 'Edit Periode Penilaian')

@section('content')
<div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto" x-data="periodForm()">
    
    <div class="mb-6 bg-yellow-50 border-l-4 border-yellow-400 p-4">
        <div class="flex items-start">
            <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
            <div class="ml-3">
                <p class="text-sm text-yellow-700">
                    Anda sedang mengedit periode <strong>Draft</strong>. Harap perhatikan bahwa mengubah tanggal mulai akan otomatis memodifikasi tanggal batas akhir (*deadline*) pengisian penilaian oleh karyawan.
                </p>
            </div>
        </div>
    </div>

    <form action="{{ route('periode.update', $periode->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-5">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Periode <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name', $periode->name) }}" required
                class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2 @error('name') border-red-500 @enderror">
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">
            <div>
                <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai <span class="text-red-500">*</span></label>
                <input type="date" name="start_date" id="start_date" x-model="startDate" @change="calculateDeadline()" required
                    class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2 @error('start_date') border-red-500 @enderror">
                @error('start_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai <span class="text-red-500">*</span></label>
                <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $periode->end_date->format('Y-m-d')) }}" required :min="minEndDate"
                    class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2 @error('end_date') border-red-500 @enderror">
                @error('end_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mb-6 p-4 border border-orange-200 bg-orange-50 rounded-lg">
            <h4 class="text-sm font-semibold text-orange-800 mb-2">Simulasi Jadwal Baru:</h4>
            <div class="flex items-center text-sm text-orange-900">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>Sistem akan menutup formulir penilaian secara otomatis pada:</span>
            </div>
            <div class="mt-2 text-lg font-bold text-orange-700 ml-7" x-text="deadlineText">Pilih tanggal mulai terlebih dahulu</div>
        </div>

        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
            <a href="{{ route('periode.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1e3a5f]">
                Batal
            </a>
            <button type="submit" class="bg-[#1e3a5f] border border-transparent rounded-md shadow-sm py-2 px-4 inline-flex justify-center text-sm font-medium text-white hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1e3a5f]">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
function periodForm() {
    return {
        startDate: '{{ old('start_date', $periode->start_date->format('Y-m-d')) }}',
        deadlineText: 'Menunggu input...',
        minEndDate: '',
        
        init() {
            this.calculateDeadline();
        },
        
        calculateDeadline() {
            if (!this.startDate) {
                this.deadlineText = 'Pilih tanggal mulai terlebih dahulu';
                this.minEndDate = '';
                return;
            }
            
            // Generate minimum end date (start date + 1 day at least)
            const dDate = new Date(this.startDate);
            
            const nextDay = new Date(dDate);
            nextDay.setDate(dDate.getDate() + 1);
            this.minEndDate = nextDay.toISOString().split('T')[0];

            // Calculate deadline (+7 days)
            const deadline = new Date(dDate);
            deadline.setDate(dDate.getDate() + 7);
            
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            this.deadlineText = deadline.toLocaleDateString('id-ID', options) + ' (Tepat Jam 23:59)';
        }
    }
}
</script>
@endsection
