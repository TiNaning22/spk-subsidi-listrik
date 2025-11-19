    <div x-show="showDetailModal" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" @click="closeDetailModal"></div>
            
            <div class="relative inline-block w-full max-w-2xl px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:p-6">
                <div class="absolute top-0 right-0 pt-4 pr-4">
                    <button @click="closeDetailModal" class="text-gray-400 hover:text-gray-500">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="sm:flex sm:items-start">
                    <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 mx-auto bg-blue-100 rounded-full sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="w-6 h-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg font-medium leading-6 text-gray-900" x-text="'Detail Parameter Nilai'"></h3>
                        
                        <div class="mt-4 space-y-4" x-show="detailData.id">
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">ID Parameter</label>
                                    <p class="mt-1 text-sm text-gray-900" x-text="detailData.id"></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Sub Kriteria</label>
                                    <p class="mt-1 text-sm text-gray-900" x-text="detailData.sub_kriteria.kode_sub_kriteria + ' - ' + detailData.sub_kriteria.nama_sub_kriteria"></p>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kriteria Induk</label>
                                <p class="mt-1 text-sm text-gray-900" x-text="detailData.sub_kriteria.kriteria_utama.nama_kriteria"></p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Deskripsi Lengkap</label>
                                <p class="mt-1 text-sm text-gray-900 bg-gray-50 p-3 rounded-lg" x-text="detailData.deskripsi"></p>
                            </div>
                            
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Nilai Mentah</label>
                                    <div class="mt-1 flex items-center gap-2">
                                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                                            <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue h-2 rounded-full" 
                                                 :style="'width: ' + (detailData.nilai_mentah / 5 * 100) + '%'"></div>
                                        </div>
                                        <span class="font-semibold text-pln-darkblue" x-text="detailData.nilai_mentah"></span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Urutan Prioritas</label>
                                    <p class="mt-1 text-sm text-gray-900">
                                        <span class="px-3 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded-full" x-text="detailData.urutan"></span>
                                    </p>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal Dibuat</label>
                                <p class="mt-1 text-sm text-gray-900" x-text="new Date(detailData.created_at).toLocaleString('id-ID')"></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                    <button 
                        @click="closeDetailModal"
                        type="button"
                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-pln-lightblue text-base font-medium text-white hover:bg-pln-darkblue focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pln-lightblue sm:ml-3 sm:w-auto sm:text-sm"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>