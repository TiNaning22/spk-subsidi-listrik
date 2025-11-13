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

    <!-- Backdrop -->
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
         @click="closeEditModal()"></div>

    <!-- Modal Container -->
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-white rounded-lg shadow-xl max-w-2xl w-full z-10"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             @click.stop>

            <!-- Header -->
            <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue px-6 py-4 rounded-t-lg flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center w-10 h-10 bg-white bg-opacity-20 rounded-full">
                        <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Edit Pengguna</h3>
                </div>

                <button @click="closeEditModal()"
                        type="button"
                        class="text-white hover:text-gray-200 transition">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Body -->
            <div class="p-6 space-y-6">
                <div class="space-y-6">

                    <!-- Informasi Dasar -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Nama Lengkap</label>
                            <input 
                                type="text"
                                x-model="editData.name"
                                class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg 
                                       focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent"
                                placeholder="Masukkan nama lengkap"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Email</label>
                            <input 
                                type="email"
                                x-model="editData.email"
                                class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg 
                                       focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent"
                                placeholder="Masukkan email"
                            />
                        </div>
                    </div>

                    <!-- Role dan Status -->
                    <div class="border-t pt-4 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Role</label>
                            <select 
                                x-model="editData.role"
                                class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg 
                                       focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent"
                            >
                                <option value="admin">Admin</option>
                                <option value="surveyor">Surveyor</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Status Akun</label>
                            <div class="mt-2 flex items-center space-x-2">
                                <input type="checkbox"
                                       x-model="editData.is_active"
                                       class="rounded border-gray-300 text-pln-lightblue focus:ring-pln-lightblue">
                                <span class="text-sm font-medium text-gray-900" 
                                      x-text="editData.is_active ? 'Aktif' : 'Nonaktif'"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3 rounded-b-lg">
                <button 
                    @click="updateUser"
                    type="button"
                    class="flex items-center gap-2 px-6 py-2 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white rounded-lg font-semibold hover:shadow-md transition-all"
                >
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Perubahan
                </button>

                <button 
                    @click="closeEditModal"
                    type="button"
                    class="flex items-center gap-2 px-6 py-2 border border-gray-300 rounded-lg font-semibold text-gray-700 bg-white hover:bg-gray-100 transition-all"
                >
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Batal
                </button>
            </div>
        </div>
    </div>
</div>
