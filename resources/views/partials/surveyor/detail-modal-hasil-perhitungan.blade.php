    <div x-show="showDetailModal" 
         x-cloak
         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-hidden"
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
                    <h3 class="text-lg font-semibold">Detail Perhitungan</h3>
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
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 mb-1">Nama Calon</h4>
                        <p class="text-lg font-medium text-gray-900" x-text="detailData.calon_penerima?.nama_kepala_keluarga || 'N/A'"></p>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 mb-1">NIK</h4>
                        <p class="text-lg font-mono text-gray-900" x-text="detailData.calon_penerima?.no_kk || 'N/A'"></p>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 mb-1">Peringkat</h4>
                        <p class="text-lg font-bold text-gray-900" x-text="detailData.peringkat"></p>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 mb-1">Status</h4>
                        <span x-show="detailData.status_rekomendasi === 'Layak'" 
                              class="px-3 py-1 bg-green-100 text-green-700 text-sm font-semibold rounded-full">
                            Layak
                        </span>
                        <span x-show="detailData.status_rekomendasi === 'Tidak Layak'" 
                              class="px-3 py-1 bg-red-100 text-red-700 text-sm font-semibold rounded-full">
                            Tidak Layak
                        </span>
                    </div>
                </div>

                {{-- Skor Detail --}}
                <div x-show="detailData.detail_skor && Object.keys(detailData.detail_skor).length > 0">
                    <h4 class="text-sm font-semibold text-gray-500 mb-3">Detail Skor Kriteria</h4>
                    <div class="space-y-3">
                        <template x-for="(score, criterion) in detailData.detail_skor" :key="criterion">
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <span class="text-sm font-medium text-gray-700 capitalize" x-text="formatCriterionName(criterion)"></span>
                                <div class="flex items-center gap-3">
                                    <div class="w-24 bg-gray-200 rounded-full h-2">
                                        <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue h-2 rounded-full" 
                                             :style="`width: ${score * 100}%`"></div>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900 w-12 text-right" 
                                          x-text="typeof score === 'number' ? score.toFixed(3) : score"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Skor Akhir --}}
                <div class="p-4 bg-pln-softblue rounded-lg">
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-semibold text-pln-darkblue">Skor Akhir SMART</span>
                        <span class="text-2xl font-bold text-pln-darkblue" 
                              x-text="typeof detailData.skor_akhir_smart === 'number' ? detailData.skor_akhir_smart.toFixed(3) : detailData.skor_akhir_smart"></span>
                    </div>
                </div>

                {{-- Catatan --}}
                <div x-show="detailData.catatan">
                    <h4 class="text-sm font-semibold text-gray-500 mb-2">Catatan</h4>
                    <p class="text-gray-700 bg-yellow-50 p-3 rounded-lg" x-text="detailData.catatan"></p>
                </div>

                {{-- Timestamp --}}
                <div class="text-xs text-gray-400 text-center">
                    Diperbarui: <span x-text="detailData.created_at ? new Date(detailData.created_at).toLocaleString('id-ID') : '-'"></span>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end">
                <button @click="closeDetailModal" 
                        class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>