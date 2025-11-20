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

    {{-- Modal Container --}}
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-white rounded-lg shadow-xl max-w-2xl w-full z-10"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            @click.stop>

            {{-- Header --}}
            <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue px-6 py-4 rounded-t-lg">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold text-white">Edit Parameter Nilai</h3>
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

            {{-- Body --}}
            <form @submit.prevent="updateParameter()" class="p-6 space-y-6">

                {{-- Sub Kriteria --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Sub Kriteria <span class="text-red-500">*</span>
                    </label>
                    <select 
                        x-model="editData.sub_kriteria_id"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                        required
                    >
                        <option value="">-- Pilih Sub Kriteria --</option>
                        @foreach($subKriteriaList->groupBy('kriteriaUtama.kode_kriteria') as $kriteriaKode => $subKriteriaGroup)
                            @php
                                $kriteria = $subKriteriaGroup->first()->kriteriaUtama;
                            @endphp
                            <optgroup label="{{ $kriteria->kode_kriteria }} - {{ $kriteria->nama_kriteria }}">
                                @foreach($subKriteriaGroup as $subKriteria)
                                    <option value="{{ $subKriteria->id }}">
                                        {{ $subKriteria->kode_sub_kriteria }} - {{ $subKriteria->nama_sub_kriteria }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Deskripsi <span class="text-red-500">*</span>
                    </label>
                    <textarea 
                        x-model="editData.deskripsi"
                        rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                        placeholder="Masukkan deskripsi parameter..."
                        required
                    ></textarea>
                </div>

                {{-- Nilai Mentah & Urutan --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nilai Mentah <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="number"
                            x-model="editData.nilai_mentah"
                            min="0"
                            max="5"
                            step="0.01"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                            required
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Urutan <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="number"
                            x-model="editData.urutan"
                            min="0"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent transition-all"
                            required
                        />
                    </div>
                </div>

                {{-- Status --}}
                <div>
                    <label class="flex items-center gap-3">
                        <input 
                            type="checkbox" 
                            x-model="editData.is_active"
                            class="w-4 h-4 text-pln-lightblue rounded focus:ring-2 focus:ring-pln-lightblue cursor-pointer"
                        />
                        <span class="text-sm font-medium text-gray-700">Parameter Aktif</span>
                    </label>
                    <p class="text-xs text-gray-500 mt-1 ml-7">Centang jika parameter ini digunakan dalam penilaian</p>
                </div>

                {{-- Tombol Aksi --}}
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
                        Simpan Perubahan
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
