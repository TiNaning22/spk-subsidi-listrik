{{-- Modal Detail --}}
<div x-show="showDetailModal" 
     x-cloak
     class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">
    
    <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-hidden"
         x-show="showDetailModal"
         @click.away="closeDetailModal"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform scale-95"
         x-transition:enter-end="opacity-100 transform scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform scale-100"
         x-transition:leave-end="opacity-0 transform scale-95">
        
        {{-- Modal Header --}}
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold">Detail Perhitungan SMART</h3>
                <button @click="closeDetailModal" class="text-white hover:text-gray-200 transition-colors">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Modal Content --}}
        <div class="p-6 space-y-6 overflow-y-auto max-h-[calc(90vh-120px)]">
            {{-- Info Calon --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 bg-gray-50 rounded-lg">
                <div>
                    <h4 class="text-sm font-semibold text-gray-500 mb-1">Nama Calon</h4>
                    <p class="text-lg font-medium text-gray-900" x-text="detailData.kandidat?.nama_kepala_keluarga || 'N/A'"></p>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-gray-500 mb-1">NIK / No. KK</h4>
                    <p class="text-lg font-mono text-gray-900" x-text="detailData.kandidat?.no_kk || 'N/A'"></p>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-gray-500 mb-1">Alamat</h4>
                    <p class="text-gray-900" x-text="detailData.kandidat?.alamat || 'N/A'"></p>
                </div>
                <div class="flex flex-col">
                    <div class="flex items-center gap-4">
                        <div>
                            <h4 class="text-sm font-semibold text-gray-500 mb-1">Peringkat</h4>
                            <p class="text-2xl font-bold text-gray-900" x-text="detailData.hasil?.peringkat || '-'"></p>
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-gray-500 mb-1">Status</h4>
                            <span x-show="detailData.hasil?.status_rekomendasi === 'Layak'" 
                                  class="px-3 py-1 bg-green-100 text-green-700 text-sm font-semibold rounded-full">
                                Layak
                            </span>
                            <span x-show="detailData.hasil?.status_rekomendasi === 'Tidak Layak'" 
                                  class="px-3 py-1 bg-red-100 text-red-700 text-sm font-semibold rounded-full">
                                Tidak Layak
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Ringkasan Skor --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <h4 class="text-sm font-semibold text-blue-600 mb-1">Skor Akhir</h4>
                    <p class="text-3xl font-bold text-blue-700" 
                       x-text="detailData.hasil?.skor_akhir_smart ? parseFloat(detailData.hasil.skor_akhir_smart).toFixed(4) : '0.0000'">
                    </p>
                </div>
                <div class="p-4 bg-green-50 rounded-lg border border-green-200">
                    <h4 class="text-sm font-semibold text-green-600 mb-1">Periode</h4>
                    <p class="text-lg font-medium text-green-700" 
                       x-text="detailData.periode?.nama_periode || '{{ $periodeAktif->nama_periode ?? "N/A" }}'">
                    </p>
                </div>
                <div class="p-4 bg-purple-50 rounded-lg border border-purple-200">
                    <h4 class="text-sm font-semibold text-purple-600 mb-1">Tanggal Hitung</h4>
                    <p class="text-lg font-medium text-purple-700" 
                       x-text="detailData.hasil?.created_at ? new Date(detailData.hasil.created_at).toLocaleDateString('id-ID') : '-'">
                    </p>
                </div>
            </div>

            {{-- Detail Per Kriteria Utama --}}
            <div x-show="detailData.detail_by_kriteria && Object.keys(detailData.detail_by_kriteria).length > 0">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Detail Perhitungan per Kriteria</h4>
                
                <template x-for="(kriteriaData, kriteriaName) in detailData.detail_by_kriteria" :key="kriteriaName">
                    <div class="mb-6 border border-gray-200 rounded-lg overflow-hidden">
                        {{-- Header Kriteria --}}
                        <div class="bg-gray-100 px-4 py-3 border-b border-gray-200">
                            <div class="flex justify-between items-center">
                                <h5 class="font-semibold text-gray-800" x-text="kriteriaData.nama_kriteria"></h5>
                                <span class="text-sm font-medium text-gray-600">
                                    Total Utility: <span class="font-bold" 
                                    x-text="kriteriaData.total_utility ? parseFloat(kriteriaData.total_utility).toFixed(4) : '0.0000'">
                                    </span>
                                </span>
                            </div>
                        </div>

                        {{-- Tabel Sub Kriteria --}}
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Sub Kriteria</th>
                                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Nilai Mentah</th>
                                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Normalisasi</th>
                                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Bobot Global</th>
                                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Utility</th>
                                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Tipe</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <template x-for="(subKriteria, index) in kriteriaData.sub_kriterias" :key="index">
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-800" 
                                                x-text="subKriteria.sub_kriteria"></td>
                                            <td class="px-4 py-3 text-sm text-gray-700 font-medium" 
                                                x-text="subKriteria.nilai_mentah"></td>
                                            <td class="px-4 py-3 text-sm text-gray-700" 
                                                x-text="parseFloat(subKriteria.nilai_normalisasi).toFixed(4)"></td>
                                            <td class="px-4 py-3 text-sm text-gray-700" 
                                                x-text="parseFloat(subKriteria.bobot_global).toFixed(4)"></td>
                                            <td class="px-4 py-3">
                                                <div class="flex items-center gap-2">
                                                    {{-- <div class="w-20 bg-gray-200 rounded-full h-2">
                                                        <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue h-2 rounded-full" 
                                                             :style="`width: ${(subKriteria.utility / subKriteria.bobot_global) * 100 || 0}%`"></div>
                                                    </div> --}}
                                                    <span class="text-sm font-semibold text-gray-800" 
                                                          x-text="parseFloat(subKriteria.utility).toFixed(4)"></span>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3">
                                                <span x-show="subKriteria.tipe === 'benefit'" 
                                                      class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded">
                                                    Benefit
                                                </span>
                                                <span x-show="subKriteria.tipe === 'cost'" 
                                                      class="px-2 py-1 bg-red-100 text-red-700 text-xs rounded">
                                                    Cost
                                                </span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Data tidak ditemukan --}}
            <div x-show="!detailData.detail_by_kriteria || Object.keys(detailData.detail_by_kriteria).length === 0" 
                 class="text-center p-8 bg-gray-50 rounded-lg">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                </svg>
                <p class="text-gray-500">Data detail perhitungan tidak tersedia</p>
            </div>
        </div>

        {{-- Modal Footer --}}
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-between">
            <div class="text-sm text-gray-500">
                Metode: SMART (Simple Multi-Attribute Rating Technique)
            </div>
            <button @click="closeDetailModal" 
                    class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>