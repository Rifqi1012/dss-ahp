@extends('layouts.app')

@section('title', 'Setup KPI ' . ucfirst($type))
@section('header_title', 'Setup KPI ' . ucfirst($type))

@section('content')

<div class="mb-4 flex justify-between items-center">
    <a href="{{ route('periode.show', $period->id) }}" class="text-[#1e3a5f] hover:text-blue-800 font-medium text-sm flex items-center">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kembali ke Detail Periode
    </a>
    
    <div>
        <span class="text-sm font-semibold text-gray-600 mr-3">Periode: {{ $period->name }}</span>
        @if($period->isDraft())
            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Draft</span>
        @elseif($period->isActive())
            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Aktif</span>
        @else
            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#1e3a5f] text-white">Selesai</span>
        @endif
    </div>
</div>

<div x-data="kpiBuilder()" x-init="fetchData()" class="relative">
    
    <!-- Loading Overlay -->
    <div x-show="isLoading" class="absolute inset-0 bg-white bg-opacity-75 z-50 flex items-center justify-center rounded-lg" style="display: none;">
        <div class="flex flex-col items-center">
            <svg class="animate-spin h-8 w-8 text-[#1e3a5f] mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span class="text-sm font-medium text-gray-700">Memuat data...</span>
        </div>
    </div>

    @if($period->isDraft() && $hasPreviousClosed)
        <div x-show="criteriaList.length === 0 && !isLoading" class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6" style="display: none;">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">Salin dari Periode Sebelumnya</h3>
                    <div class="mt-2 text-sm text-blue-700">
                        <p>Anda belum memiliki Kriteria. Anda dapat menyalin seluruh struktur KPI dan Bobot dari periode aktif terakhir untuk menghemat waktu.</p>
                    </div>
                    <div class="mt-4">
                        <button type="button" @click="copyFromPrevious()" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Salin KPI Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Three Panel Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- PANEL 1: Kriteria -->
        <div class="bg-white rounded-lg shadow flex flex-col h-[600px]">
            <div class="px-4 py-3 border-b border-gray-200 bg-gray-50 flex justify-between items-center rounded-t-lg">
                <h3 class="text-sm font-bold text-gray-700">Kriteria Utama</h3>
                <span class="bg-[#1e3a5f] text-white text-xs font-bold px-2 py-1 rounded-full" x-text="criteriaList.length"></span>
            </div>
            
            <div class="flex-1 overflow-y-auto p-2">
                <template x-if="criteriaList.length === 0">
                    <div class="text-center py-8 text-gray-500 text-sm">Belum ada kriteria.</div>
                </template>
                
                <ul class="space-y-2">
                    <template x-for="c in criteriaList" :key="c.id">
                        <li class="relative">
                            <div @click="selectCriteria(c)" 
                                 :class="selectedCriteria && selectedCriteria.id === c.id ? 'bg-blue-50 border-blue-300 ring-1 ring-blue-500' : 'bg-white border-gray-200 hover:bg-gray-50'"
                                 class="border rounded-md p-3 cursor-pointer transition-colors flex justify-between items-center group">
                                <div class="flex-1 pr-2">
                                    <div class="text-sm font-bold text-gray-900" x-text="c.name"></div>
                                    <div class="text-xs mt-1" :class="parseFloat(c.ahp_weight) > 0 ? 'text-green-600 font-medium' : 'text-gray-400'">
                                        Bobot: <span x-text="formatWeight(c.ahp_weight)"></span>
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        <span x-text="c.kpi_subcriteria ? c.kpi_subcriteria.length : 0"></span> Subkriteria
                                    </div>
                                </div>
                                <div class="flex space-x-1 opacity-0 group-hover:opacity-100 transition-opacity" x-show="isDraft">
                                    <button @click.stop="editCriteria(c)" class="p-1 text-gray-400 hover:text-blue-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg></button>
                                    <button @click.stop="deleteCriteria(c.id)" class="p-1 text-gray-400 hover:text-red-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>
                                </div>
                            </div>
                        </li>
                    </template>
                </ul>
            </div>
            
            <div class="p-4 border-t border-gray-200" x-show="isDraft">
                <form @submit.prevent="addCriteria" class="flex">
                    <input type="text" x-model="newCriteriaName" placeholder="Tambah Kriteria Baru..." required
                        class="flex-1 min-w-0 block w-full px-3 py-2 rounded-l-md sm:text-sm border-gray-300 focus:ring-[#1e3a5f] focus:border-[#1e3a5f]">
                    <button type="submit" class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-r-md text-white bg-[#1e3a5f] hover:bg-blue-900">
                        Tambah
                    </button>
                </form>
            </div>
        </div>

        <!-- PANEL 2: Sub-Kriteria -->
        <div class="bg-white rounded-lg shadow flex flex-col h-[600px]">
            <div class="px-4 py-3 border-b border-gray-200 bg-gray-50 flex justify-between items-center rounded-t-lg">
                <h3 class="text-sm font-bold text-gray-700">Subkriteria</h3>
                <span x-show="selectedCriteria" class="bg-blue-100 text-blue-800 text-xs font-bold px-2 py-1 rounded-full truncate max-w-[150px]" x-text="selectedCriteria ? selectedCriteria.name : ''"></span>
            </div>
            
            <div class="flex-1 overflow-y-auto p-2">
                <template x-if="!selectedCriteria">
                    <div class="text-center py-8 text-gray-500 text-sm flex flex-col items-center justify-center h-full">
                        <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Pilih kriteria di sebelah kiri untuk melihat subkriteria.
                    </div>
                </template>

                <template x-if="selectedCriteria && selectedCriteria.kpi_subcriteria.length === 0">
                    <div class="text-center py-8 text-gray-500 text-sm">Belum ada subkriteria untuk kriteria ini.</div>
                </template>
                
                <ul class="space-y-2" x-show="selectedCriteria">
                    <template x-for="sub in (selectedCriteria ? selectedCriteria.kpi_subcriteria : [])" :key="sub.id">
                        <li class="bg-white border border-gray-200 rounded-md p-3 hover:bg-gray-50 transition-colors group">
                            <div class="flex justify-between items-start">
                                <div class="flex-1 pr-2">
                                    <div class="text-sm font-bold text-gray-900" x-text="sub.name"></div>
                                    <div class="text-xs mt-1 text-gray-600 line-clamp-2" x-text="sub.description || '-'"></div>
                                    <div class="text-xs mt-2" :class="parseFloat(sub.ahp_weight) > 0 ? 'text-green-600 font-medium' : 'text-gray-400'">
                                        Bobot Lokal: <span x-text="formatWeight(sub.ahp_weight)"></span>
                                    </div>
                                </div>
                                <div class="flex flex-col space-y-1 opacity-0 group-hover:opacity-100 transition-opacity" x-show="isDraft">
                                    <button @click="editSub(sub)" class="p-1 text-gray-400 hover:text-blue-600 bg-white rounded shadow-sm border"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg></button>
                                    <button @click="deleteSub(sub.id)" class="p-1 text-gray-400 hover:text-red-600 bg-white rounded shadow-sm border"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>
                                </div>
                            </div>
                        </li>
                    </template>
                </ul>
            </div>
            
            <div class="p-4 border-t border-gray-200 bg-gray-50" x-show="selectedCriteria && isDraft">
                <form @submit.prevent="addSub">
                    <div class="space-y-2">
                        <input type="text" x-model="newSubName" placeholder="Nama Subkriteria..." required
                            class="block w-full px-3 py-2 rounded-md sm:text-sm border-gray-300 focus:ring-[#1e3a5f] focus:border-[#1e3a5f]">
                        <textarea x-model="newSubDesc" placeholder="Deskripsi/Indikator (Opsional)" rows="2"
                            class="block w-full px-3 py-2 rounded-md sm:text-sm border-gray-300 focus:ring-[#1e3a5f] focus:border-[#1e3a5f]"></textarea>
                        <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none">
                            Tambah Subkriteria
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- PANEL 3: Rekap AHP -->
        <div class="bg-[#1e3a5f] rounded-lg shadow flex flex-col h-[600px] text-white">
            <div class="px-4 py-3 border-b border-blue-800 bg-black bg-opacity-20 flex justify-between items-center rounded-t-lg">
                <h3 class="text-sm font-bold">Panel Perbandingan AHP</h3>
            </div>
            
            <div class="flex-1 overflow-y-auto p-4 flex flex-col">
                
                <!-- AHP untuk Kriteria Utama -->
                <div class="mb-6">
                    <div class="flex justify-between items-end mb-2 border-b border-blue-800 pb-2">
                        <h4 class="font-semibold text-blue-200 text-sm">Bobot Kriteria Utama</h4>
                        <button x-show="criteriaList.length > 1 && isDraft" @click="openMatrixModal('criteria', null)" class="text-xs bg-yellow-500 text-yellow-900 font-bold py-1 px-2 rounded hover:bg-yellow-400">
                            Input Matriks
                        </button>
                    </div>
                    
                    <template x-if="criteriaList.length < 2">
                        <p class="text-xs text-blue-300 italic">Butuh minimal 2 kriteria untuk melakukan perbandingan AHP.</p>
                    </template>
                    
                    <ul class="space-y-1 mt-2">
                        <template x-for="c in criteriaList" :key="c.id">
                            <li class="flex justify-between items-center text-sm">
                                <span class="truncate max-w-[150px]" x-text="c.name"></span>
                                <span class="font-mono bg-blue-900 px-2 py-0.5 rounded text-xs" :class="parseFloat(c.ahp_weight) > 0 ? 'text-green-300' : 'text-gray-400'" x-text="formatWeight(c.ahp_weight)"></span>
                            </li>
                        </template>
                    </ul>
                </div>

                <!-- AHP untuk Subkriteria Terpilih -->
                <div x-show="selectedCriteria" class="mt-4">
                    <div class="flex justify-between items-end mb-2 border-b border-blue-800 pb-2">
                        <h4 class="font-semibold text-blue-200 text-sm">Bobot Subkriteria <br><span class="text-xs text-blue-400 truncate block max-w-[150px]" x-text="selectedCriteria ? selectedCriteria.name : ''"></span></h4>
                        <button x-show="selectedCriteria && selectedCriteria.kpi_subcriteria.length > 1 && isDraft" @click="openMatrixModal('subcriteria', selectedCriteria.id)" class="text-xs bg-blue-500 text-white font-bold py-1 px-2 rounded hover:bg-blue-400">
                            Input Matriks
                        </button>
                    </div>
                    
                    <template x-if="selectedCriteria && selectedCriteria.kpi_subcriteria.length < 2">
                        <p class="text-xs text-blue-300 italic">Butuh minimal 2 subkriteria untuk melakukan perbandingan AHP.</p>
                    </template>
                    
                    <ul class="space-y-1 mt-2">
                        <template x-for="sub in (selectedCriteria ? selectedCriteria.kpi_subcriteria : [])" :key="sub.id">
                            <li class="flex justify-between items-center text-sm">
                                <span class="truncate max-w-[150px] text-gray-300" x-text="sub.name"></span>
                                <span class="font-mono bg-blue-900 px-2 py-0.5 rounded text-xs" :class="parseFloat(sub.ahp_weight) > 0 ? 'text-green-300' : 'text-gray-400'" x-text="formatWeight(sub.ahp_weight)"></span>
                            </li>
                        </template>
                    </ul>
                </div>

            </div>
            
            <div class="p-4 border-t border-blue-800 text-xs text-blue-300 bg-black bg-opacity-20 text-center">
                Total bobot masing-masing kelompok harus divalidasi hingga mencapai nilai konsistensi (CR ≤ 0.1).
            </div>
        </div>
    </div>

    <!-- MODAL AHP MATRIX -->
    <div x-show="isMatrixModalOpen" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto" style="display: none;">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 z-40 transition-opacity" @click="isMatrixModalOpen = false"></div>
        <div class="relative z-50 w-full max-w-4xl mx-auto bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all my-8">
                
                <div class="bg-[#1e3a5f] px-4 py-3 border-b border-blue-800 flex justify-between items-center">
                    <h3 class="text-lg leading-6 font-bold text-white">
                        Matriks Perbandingan Berpasangan AHP
                    </h3>
                    <button @click="isMatrixModalOpen = false" class="text-white hover:text-gray-300">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 overflow-x-auto">
                    
                    <p class="text-sm text-gray-500 mb-4">
                        Isi sel nilai perbandingan baris terhadap kolom (Skala Saaty 1-9). Bagian bawah diagonal akan diisi otomatis kebalikannya secara sistem.
                    </p>

                    <div class="w-full">
                        <table class="min-w-full divide-y divide-gray-200 border">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-2 py-2 border border-gray-200 bg-gray-100 text-center text-xs font-bold text-gray-500 uppercase">Kriteria</th>
                                    <template x-for="(item, index) in matrixItems" :key="'h'+index">
                                        <th class="px-2 py-2 border border-gray-200 bg-blue-50 text-center text-xs font-bold text-[#1e3a5f] truncate max-w-[100px]" :title="item.name" x-text="'['+(index+1)+'] ' + item.name.substring(0, 10)"></th>
                                    </template>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <template x-for="(row, i) in matrixItems" :key="'r'+i">
                                    <tr>
                                        <td class="px-2 py-2 border border-gray-200 bg-blue-50 font-bold text-xs text-[#1e3a5f] whitespace-nowrap" x-text="'['+(i+1)+'] ' + row.name"></td>
                                        
                                        <template x-for="(col, j) in matrixItems" :key="'c'+j">
                                            <td class="px-1 py-1 border border-gray-200 text-center" :class="i === j ? 'bg-gray-100' : (j < i ? 'bg-gray-50' : '')">
                                                
                                                <template x-if="i === j">
                                                    <input type="text" value="1" disabled class="w-16 text-center text-sm bg-transparent border-0 font-bold text-gray-500">
                                                </template>
                                                
                                                <template x-if="i < j">
                                                    <select x-model="matrixData[i][j]" @change="updateReciprocal(i, j)" class="w-20 text-center text-sm border-gray-300 rounded focus:ring-blue-500 focus:border-blue-500 p-1">
                                                        <option value="9">9</option>
                                                        <option value="8">8</option>
                                                        <option value="7">7</option>
                                                        <option value="6">6</option>
                                                        <option value="5">5</option>
                                                        <option value="4">4</option>
                                                        <option value="3">3</option>
                                                        <option value="2">2</option>
                                                        <option value="1">1</option>
                                                        <option value="0.5">1/2</option>
                                                        <option value="0.333">1/3</option>
                                                        <option value="0.25">1/4</option>
                                                        <option value="0.2">1/5</option>
                                                        <option value="0.166">1/6</option>
                                                        <option value="0.142">1/7</option>
                                                        <option value="0.125">1/8</option>
                                                        <option value="0.111">1/9</option>
                                                    </select>
                                                </template>
                                                
                                                <template x-if="i > j">
                                                    <input type="text" :value="formatDecimal(matrixData[i][j])" disabled class="w-16 text-center text-sm bg-transparent border-0 text-gray-500">
                                                </template>
                                                
                                            </td>
                                        </template>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <!-- Hasil AHP -->
                    <div x-show="ahpResult" class="mt-6 p-4 rounded-lg border" :class="ahpResult && ahpResult.consistent ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200'" style="display: none;">
                        <h4 class="font-bold mb-2 flex items-center" :class="ahpResult && ahpResult.consistent ? 'text-green-800' : 'text-red-800'">
                            <span x-text="ahpResult && ahpResult.consistent ? '✓ Matriks Konsisten' : '✗ Matriks Tidak Konsisten'"></span>
                        </h4>
                        
                        <div class="grid grid-cols-3 gap-4 text-sm mt-3">
                            <div>
                                <span class="block text-gray-500 text-xs">Consistency Ratio (CR)</span>
                                <span class="font-bold text-lg" :class="ahpResult && ahpResult.consistent ? 'text-green-600' : 'text-red-600'" x-text="ahpResult ? ahpResult.CR : '-'"></span>
                                <span class="text-xs text-gray-500 ml-1">(Batas ≤ 0.1)</span>
                            </div>
                            <div>
                                <span class="block text-gray-500 text-xs">Consistency Index (CI)</span>
                                <span class="font-bold text-gray-800" x-text="ahpResult ? ahpResult.CI : '-'"></span>
                            </div>
                            <div>
                                <span class="block text-gray-500 text-xs">Lambda Max</span>
                                <span class="font-bold text-gray-800" x-text="ahpResult ? ahpResult.lambda_max : '-'"></span>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t" :class="ahpResult && ahpResult.consistent ? 'border-green-200' : 'border-red-200'">
                            <span class="block text-gray-500 text-xs font-bold mb-2">Estimasi Bobot Prioritas (Vektor Eigen):</span>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="(item, idx) in matrixItems" :key="'w'+idx">
                                    <div class="bg-white border px-2 py-1 rounded text-xs shadow-sm">
                                        <span class="font-semibold text-gray-700" x-text="item.name.substring(0, 15) + '...'"></span>: 
                                        <span class="font-mono text-blue-600 font-bold" x-text="ahpResult ? formatWeight(ahpResult.weights[idx]) : ''"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                </div>
                
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-200">
                    <button type="button" @click="saveAhp()" :disabled="!ahpResult || !ahpResult.consistent" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none disabled:bg-gray-400 disabled:cursor-not-allowed sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                        Simpan Bobot
                    </button>
                    <button type="button" @click="calculateAhp()" class="mt-3 w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-[#1e3a5f] text-base font-medium text-white hover:bg-blue-900 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Hitung Konsistensi (AHP)
                    </button>
                    <button type="button" @click="isMatrixModalOpen = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </div>
        </div>
</div>

<script>
function kpiBuilder() {
    return {
        isDraft: {{ $period->isDraft() ? 'true' : 'false' }},
        periodId: {{ $period->id }},
        type: '{{ $type }}',
        isLoading: false,
        
        criteriaList: [],
        comparisons: [],
        
        selectedCriteria: null,
        newCriteriaName: '',
        
        newSubName: '',
        newSubDesc: '',
        
        // Matrix State
        isMatrixModalOpen: false,
        matrixLevel: '', // 'criteria' or 'subcriteria'
        matrixParentId: null,
        matrixItems: [],
        matrixData: [],
        ahpResult: null,
        
        fetchData() {
            this.isLoading = true;
            try {
                fetch(`/hrd/kpi/${this.periodId}/${this.type}/data`)
                    .then(res => res.json())
                    .then(data => {
                        this.criteriaList = data.criteria || [];
                        this.comparisons = data.comparisons || [];
                        
                        // Re-select criteria if previously selected to refresh subcriteria
                        if (this.selectedCriteria) {
                            const found = this.criteriaList.find(c => c.id === this.selectedCriteria.id);
                            this.selectedCriteria = found || null;
                        }
                    })
                    .catch(e => {
                        console.error('Error fetching data:', e);
                        alert('Terjadi kesalahan saat memuat data. Silakan muat ulang halaman.');
                    })
                    .finally(() => {
                        this.isLoading = false;
                    });
            } catch (e) {
                console.error(e);
                this.isLoading = false;
                alert('Terjadi kesalahan sistem.');
            }
        },
        
        selectCriteria(c) {
            this.selectedCriteria = c;
            this.newSubName = '';
            this.newSubDesc = '';
        },
        
        // CRITERIA CRUD
        addCriteria() {
            if (!this.newCriteriaName.trim()) return;
            this.isLoading = true;
            
            this.postData(`/hrd/kpi/${this.periodId}/${this.type}/criteria`, { name: this.newCriteriaName })
                .then(res => {
                    if(res.success) {
                        this.newCriteriaName = '';
                        this.fetchData();
                    }
                });
        },
        editCriteria(c) {
            const name = prompt("Ubah nama kriteria:", c.name);
            if (name && name.trim() !== c.name) {
                this.isLoading = true;
                this.putData(`/hrd/kpi/${this.periodId}/${this.type}/criteria/${c.id}`, { name: name })
                    .then(() => this.fetchData());
            }
        },
        deleteCriteria(id) {
            if (confirm("Yakin ingin menghapus kriteria ini beserta subkriteria-nya?")) {
                this.isLoading = true;
                if(this.selectedCriteria && this.selectedCriteria.id === id) this.selectedCriteria = null;
                this.deleteData(`/hrd/kpi/${this.periodId}/${this.type}/criteria/${id}`)
                    .then(() => this.fetchData());
            }
        },
        
        // SUBCRITERIA CRUD
        addSub() {
            if (!this.newSubName.trim() || !this.selectedCriteria) return;
            this.isLoading = true;
            
            this.postData(`/hrd/kpi/${this.periodId}/${this.type}/subcriteria`, { 
                kpi_criteria_id: this.selectedCriteria.id,
                name: this.newSubName,
                description: this.newSubDesc
            }).then(res => {
                if(res.success) {
                    this.newSubName = '';
                    this.newSubDesc = '';
                    this.fetchData();
                }
            });
        },
        editSub(sub) {
            const name = prompt("Ubah nama subkriteria:", sub.name);
            if (name && name.trim() !== sub.name) {
                this.isLoading = true;
                this.putData(`/hrd/kpi/${this.periodId}/${this.type}/subcriteria/${sub.id}`, { name: name, description: sub.description })
                    .then(() => this.fetchData());
            }
        },
        deleteSub(id) {
            if (confirm("Yakin hapus subkriteria ini?")) {
                this.isLoading = true;
                this.deleteData(`/hrd/kpi/${this.periodId}/${this.type}/subcriteria/${id}`)
                    .then(() => this.fetchData());
            }
        },
        
        // AHP MATRIX LOGIC
        openMatrixModal(level, parentId) {
            this.matrixLevel = level;
            this.matrixParentId = parentId;
            this.ahpResult = null;
            
            let tempItems = [];
            if (level === 'criteria') {
                if (this.criteriaList.length < 2) return;
                tempItems = this.criteriaList.map(c => ({ id: c.id, name: c.name }));
            } else {
                if (!this.selectedCriteria || this.selectedCriteria.kpi_subcriteria.length < 2) return;
                tempItems = this.selectedCriteria.kpi_subcriteria.map(s => ({ id: s.id, name: s.name }));
            }
            
            const n = tempItems.length;
            let tempData = Array(n).fill().map(() => Array(n).fill(1));
            
            // Try to load existing comparisons
            this.comparisons.forEach(comp => {
                if (comp.level === level && comp.parent_id == parentId) {
                    const idxI = tempItems.findIndex(item => item.id === comp.item_i_id);
                    const idxJ = tempItems.findIndex(item => item.id === comp.item_j_id);
                    if (idxI !== -1 && idxJ !== -1) {
                        tempData[idxI][idxJ] = parseFloat(comp.saaty_value);
                    }
                }
            });
            
            this.matrixData = tempData;
            this.matrixItems = tempItems;
            this.isMatrixModalOpen = true;
        },
        
        updateReciprocal(i, j) {
            const val = parseFloat(this.matrixData[i][j]);
            if (val > 0) {
                this.matrixData[j][i] = 1 / val;
            }
            this.ahpResult = null; // reset result on change
        },
        
        calculateAhp() {
            const matrixToSubmit = this.matrixData.map(row => row.map(cell => parseFloat(cell)));
            
            this.isLoading = true;
            try {
                fetch(`/hrd/kpi/${this.periodId}/${this.type}/ahp`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({
                        level: this.matrixLevel,
                        parent_id: this.matrixParentId,
                        matrix: matrixToSubmit,
                        items: this.matrixItems.map(i => i.id)
                    })
                })
                .then(res => res.json())
                .then(data => {
                    this.isLoading = false;
                    if (data.result) {
                        this.ahpResult = data.result;
                    }
                    if (data.success) {
                        // Saved successfully
                        // We don't close modal here, wait for user to click Save or we just show success
                        this.fetchData();
                    } else if(data.message) {
                        alert(data.message);
                    }
                })
                .catch(e => {
                    this.isLoading = false;
                    console.error('Error posting AHP:', e);
                    alert('Gagal menghitung matriks AHP. Periksa koneksi atau console log.');
                });
            } catch (e) {
                this.isLoading = false;
                console.error(e);
                alert('Terjadi kesalahan sistem.');
            }
        },
        
        saveAhp() {
            // Already saved by calculateAhp if consistent, just close and refresh
            this.isMatrixModalOpen = false;
            this.fetchData();
        },
        
        copyFromPrevious() {
            if(confirm("Apakah Anda yakin ingin menyalin seluruh KPI dari periode aktif terakhir? Ini akan menggantikan pengaturan saat ini.")) {
                this.isLoading = true;
                this.postData(`/hrd/kpi/${this.periodId}/${this.type}/copy`, {})
                    .then(res => {
                        if(res.success) {
                            alert(res.message);
                            this.fetchData();
                        } else {
                            alert(res.message || "Gagal menyalin data.");
                            this.isLoading = false;
                        }
                    });
            }
        },
        
        // HELPERS
        formatWeight(val) {
            if (!val || val == 0) return '0.000';
            return parseFloat(val).toFixed(3);
        },
        formatDecimal(val) {
            return parseFloat(val).toFixed(3);
        },
        
        // HTTP WRAPPERS
        postData(url, data, skipToken = false) {
            return fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(data)
            }).then(r => r.json());
        },
        putData(url, data) {
            return fetch(url, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(data)
            }).then(r => r.json());
        },
        deleteData(url) {
            return fetch(url, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            }).then(r => r.json());
        }
    }
}
</script>
@endsection
