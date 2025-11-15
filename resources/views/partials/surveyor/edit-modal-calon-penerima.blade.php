<div x-show="showEditModal" 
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
            @click="closeEditModal()"></div>

        {{-- Modal Content --}}
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="relative bg-white rounded-lg shadow-xl max-w-4xl w-full z-10"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                @click.stop>
                
                {{-- Modal Header --}}
                <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue px-6 py-4 rounded-t-lg">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-bold text-white">Edit Calon Penerima</h3>
                        <button @click="closeEditModal()" 
                                type="button"
                                class="text-white hover:text-gray-200">
                            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Modal Body --}}
                <form @submit.prevent="updateCalonPenerima()" class="p-6 space-y-6">
                    {{-- Form Row 1: Nama Kepala Keluarga dan No KK --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Nama Kepala Keluarga --}}
                        <div>
                            <label for="edit_nama_kepala_keluarga" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nama Kepala Keluarga <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="edit_nama_kepala_keluarga" 
                                x-model="editData.nama_kepala_keluarga"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                                required
                            />
                        </div>

                        {{-- No KK --}}
                        <div>
                            <label for="edit_no_kk" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nomor Kartu Keluarga <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="edit_no_kk" 
                                x-model="editData.no_kk"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                                required
                            />
                        </div>
                    </div>

                    {{-- Form Row 2: ID Pelanggan PLN dan No HP --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- ID Pelanggan PLN --}}
                        <div>
                            <label for="edit_id_pelanggan_pln" class="block text-sm font-semibold text-gray-700 mb-2">
                                ID Pelanggan PLN
                            </label>
                            <input 
                                type="text" 
                                id="edit_id_pelanggan_pln" 
                                x-model="editData.id_pelanggan_pln"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                                placeholder="Opsional"
                            />
                        </div>

                        {{-- No HP --}}
                        <div>
                            <label for="edit_no_hp" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nomor HP
                            </label>
                            <input 
                                type="tel" 
                                id="edit_no_hp" 
                                x-model="editData.no_hp"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                                placeholder="Opsional"
                            />
                        </div>
                    </div>

                    {{-- Alamat Lengkap --}}
                    <div>
                        <label for="edit_alamat" class="block text-sm font-semibold text-gray-700 mb-2">
                            Alamat Lengkap <span class="text-red-500">*</span>
                        </label>
                        <textarea 
                            id="edit_alamat" 
                            x-model="editData.alamat"
                            rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                            required
                        ></textarea>
                    </div>

                    {{-- Form Row 3: RT, RW, Kelurahan, Kecamatan --}}
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        {{-- RT --}}
                        <div>
                            <label for="edit_rt" class="block text-sm font-semibold text-gray-700 mb-2">
                                RT
                            </label>
                            <input 
                                type="text" 
                                id="edit_rt" 
                                x-model="editData.rt"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                                placeholder="001"
                                maxlength="3"
                            />
                        </div>

                        {{-- RW --}}
                        <div>
                            <label for="edit_rw" class="block text-sm font-semibold text-gray-700 mb-2">
                                RW
                            </label>
                            <input 
                                type="text" 
                                id="edit_rw" 
                                x-model="editData.rw"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                                placeholder="002"
                                maxlength="3"
                            />
                        </div>

                        {{-- Kelurahan --}}
                        <div>
                            <label for="edit_kelurahan" class="block text-sm font-semibold text-gray-700 mb-2">
                                Kelurahan
                            </label>
                            <input 
                                type="text" 
                                id="edit_kelurahan" 
                                x-model="editData.kelurahan"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                                placeholder="Nama Kelurahan"
                            />
                        </div>

                        {{-- Kecamatan --}}
                        <div>
                            <label for="edit_kecamatan" class="block text-sm font-semibold text-gray-700 mb-2">
                                Kecamatan
                            </label>
                            <input 
                                type="text" 
                                id="edit_kecamatan" 
                                x-model="editData.kecamatan"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                                placeholder="Nama Kecamatan"
                            />
                        </div>
                    </div>

                    {{-- Form Row 4: Surveyor dan Status --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Surveyor --}}
                        <div>
                            <label for="edit_user_id" class="block text-sm font-semibold text-gray-700 mb-2">
                                Surveyor <span class="text-red-500">*</span>
                            </label>
                            <select 
                                id="edit_user_id" 
                                x-model="editData.user_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                                required
                            >
                                <option value="">-- Pilih Surveyor --</option>
                                <option value="2">surveyor_ahmad (surveyor.ahmad@pln.co.id)</option>
                                <option value="3">surveyor_siti (surveyor.siti@pln.co.id)</option>
                                <option value="4">surveyor_maya (surveyor.maya@pln.co.id)</option>
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Pilih surveyor yang bertugas</p>
                        </div>

                        {{-- Status --}}
                        <div>
                            <label for="edit_status" class="block text-sm font-semibold text-gray-700 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select 
                                id="edit_status" 
                                x-model="editData.status"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                                required
                            >
                                <option value="pending">Pending (Menunggu Penilaian)</option>
                                <option value="dinilai">Sedang Dinilai (Proses Penilaian)</option>
                                <option value="final">Final (Selesai Dinilai)</option>
                            </select>
                        </div>
                    </div>

                    {{-- Keterangan --}}
                    <div>
                        <label for="edit_keterangan" class="block text-sm font-semibold text-gray-700 mb-2">
                            Keterangan Tambahan
                        </label>
                        <textarea 
                            id="edit_keterangan" 
                            x-model="editData.keterangan"
                            rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                            placeholder="Keterangan tambahan tentang calon penerima..."
                        ></textarea>
                        <p class="text-xs text-gray-500 mt-1">Opsional: informasi tambahan tentang kondisi keluarga, dll.</p>
                    </div>

                    {{-- Form Actions --}}
                    <div class="flex gap-4 pt-4 border-t">
                        <button 
                            type="submit" 
                            class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white rounded-lg font-semibold hover:shadow-lg transition-all duration-200"
                        >
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                <polyline points="7 3 7 8 15 8"></polyline>
                            </svg>
                            Update Data
                        </button>
                        <button 
                            type="button"
                            @click="closeEditModal()"
                            class="flex items-center gap-2 px-6 py-3 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300 transition-all duration-200"
                        >
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>