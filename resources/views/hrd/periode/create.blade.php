@extends('layouts.app')

@section('title', 'Buat Periode Baru')
@section('header_title', 'Buat Periode Penilaian Baru')

@section('content')
<div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto" x-data="periodForm()">
    
    <div class="mb-6 bg-blue-50 border-l-4 border-blue-400 p-4">
        <div class="flex items-start">
            <svg class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div class="ml-3">
                <p class="text-sm text-blue-700 font-medium">
                    Info Pembuatan Periode
                </p>
                <p class="text-sm text-blue-600 mt-1">
                    Periode yang baru dibuat akan berstatus <strong>Draft</strong>. Anda harus mengatur KPI terlebih dahulu sebelum mengaktifkannya. Deadline Penilaian otomatis dihitung <strong>7 hari</strong> sejak tanggal mulai.
                </p>
            </div>
        </div>
    </div>

    <form action="{{ route('periode.store') }}" method="POST">
        @csrf
        
        <div class="mb-5">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Periode <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Contoh: Periode Semester 1 2026" required
                class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2 @error('name') border-red-500 @enderror">
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">
            <div>
                <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai <span class="text-red-500">*</span></label>
                <input type="date" name="start_date" id="start_date" x-model="startDate" @change="calculateDeadline()" required min="{{ date('Y-m-d') }}"
                    class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2 @error('start_date') border-red-500 @enderror">
                @error('start_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai <span class="text-red-500">*</span></label>
                <input type="date" name="end_date" id="end_date" value="{{ old('end_date') }}" required :min="minEndDate"
                    class="shadow-sm focus:ring-[#1e3a5f] focus:border-[#1e3a5f] block w-full sm:text-sm border-gray-300 rounded-md border p-2 @error('end_date') border-red-500 @enderror">
                @error('end_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mb-6 p-4 border border-orange-200 bg-orange-50 rounded-lg">
            <h4 class="text-sm font-semibold text-orange-800 mb-2">Simulasi Jadwal:</h4>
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
                Simpan & Lanjut Setup KPI
            </button>
        </div>
    </form>
</div>

<script>
function periodForm() {
    return {
        startDate: '{{ old('start_date', date('Y-m-d')) }}',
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
