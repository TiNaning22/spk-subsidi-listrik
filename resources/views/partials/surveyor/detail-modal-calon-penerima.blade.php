<div x-show="showDetailModal" 
     x-cloak
     class="fixed inset-0 z-50 overflow-y-auto"
     aria-labelledby="modal-title" 
     role="dialog" 
     aria-modal="true"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     style="display: none;">

    {{-- Backdrop --}}
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
         @click="closeDetailModal()"></div>

    {{-- Modal Body --}}
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-white rounded-lg shadow-xl max-w-2xl w-full z-10 overflow-hidden"
             x-show="showDetailModal"
             @click.stop
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

            {{-- Header --}}
            <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue px-6 py-4 rounded-t-lg">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold text-white">Detail Calon Penerima</h3>
                    <button @click="closeDetailModal()" 
                            class="text-white hover:text-gray-200">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Content --}}
            <div class="p-6 space-y-6 max-h-[70vh] overflow-y-auto">

                {{-- Identitas --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 mb-1">Nama Kepala Keluarga</h4>
                        <p class="text-lg font-medium text-gray-900" x-text="detailData.nama_kepala_keluarga"></p>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 mb-1">No. KK</h4>
                        <p class="text-lg font-mono text-gray-900" x-text="detailData.no_kk"></p>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 mb-1">ID Pelanggan PLN</h4>
                        <p class="text-lg font-mono text-gray-900" x-text="detailData.id_pelanggan_pln || '-'"></p>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 mb-1">No. HP</h4>
                        <p class="text-lg text-gray-900" x-text="detailData.no_hp || '-'"></p>
                    </div>
                </div>

                {{-- Alamat --}}
                <div>
                    <h4 class="text-sm font-semibold text-gray-500 mb-2">Alamat Lengkap</h4>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-900" x-text="detailData.alamat"></p>
                        <div class="mt-2 text-sm text-gray-600">
                            <span x-text="'RT ' + detailData.rt"></span> /
                            <span x-text="'RW ' + detailData.rw"></span>, 
                            <span x-text="detailData.kelurahan"></span>, 
                            <span x-text="detailData.kecamatan"></span>
                        </div>
                    </div>
                </div>

                {{-- Surveyor --}}
                <div>
                    <h4 class="text-sm font-semibold text-gray-500 mb-2">Informasi Surveyor</h4>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <span class="text-sm text-gray-600">Nama Surveyor:</span>
                                <p class="font-medium text-gray-900" x-text="detailData.surveyor?.name || '-'"></p>
                            </div>

                            <div>
                                <span class="text-sm text-gray-600">Email Surveyor:</span>
                                <p class="font-medium text-gray-900" x-text="detailData.surveyor?.email || '-'"></p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Status & Tanggal --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 mb-1">Status</h4>

                        <template x-if="detailData.status === 'pending'">
                            <span class="px-3 py-1 bg-amber-100 text-amber-700 text-sm font-semibold rounded-full">Pending</span>
                        </template>

                        <template x-if="detailData.status === 'dinilai'">
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 text-sm font-semibold rounded-full">Sedang Dinilai</span>
                        </template>

                        <template x-if="detailData.status === 'final'">
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-sm font-semibold rounded-full">Final</span>
                        </template>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 mb-1">Tanggal Daftar</h4>
                        <p class="text-gray-900" 
                           x-text="new Date(detailData.created_at).toLocaleDateString('id-ID')"></p>
                    </div>
                </div>

                {{-- Keterangan --}}
                <div x-show="detailData.keterangan">
                    <h4 class="text-sm font-semibold text-gray-500 mb-2">Keterangan</h4>
                    <p class="text-gray-700 bg-yellow-50 p-3 rounded-lg" x-text="detailData.keterangan"></p>
                </div>

            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 border-t bg-gray-50 flex justify-end gap-4">

                {{-- Secondary --}}
                <button 
                    @click="closeDetailModal()"
                    class="flex items-center gap-2 px-6 py-3 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300 transition-all">
                    Tutup
                </button>

                {{-- Primary --}}
                <button 
                    @click="openEditModal(detailData)"
                    class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white rounded-lg font-semibold hover:shadow-lg transition-all">
                    Edit Data
                </button>

            </div>
        </div>
    </div>
</div>