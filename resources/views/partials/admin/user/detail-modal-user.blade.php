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
            <div class="bg-gradient-to-r from-pln-darkblue to-pln-lightblue px-6 py-4 rounded-t-lg flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center w-10 h-10 bg-white bg-opacity-20 rounded-full">
                        <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white" x-text="'Detail Pengguna - ' + detailData.name"></h3>
                </div>

                <button @click="closeDetailModal()"
                        type="button"
                        class="text-white hover:text-gray-200 transition">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="p-6 space-y-6">
                <template x-if="detailData.id">
                    <div class="space-y-6">

                        {{-- Informasi Dasar --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">ID Pengguna</label>
                                <p class="mt-1 text-sm text-gray-900" x-text="detailData.id"></p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Role</label>
                                <p class="mt-1">
                                    <span x-show="detailData.role === 'admin'"
                                          class="px-3 py-1 bg-purple-100 text-purple-700 text-xs font-semibold rounded-full">Admin</span>
                                    <span x-show="detailData.role === 'surveyor'"
                                          class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">Surveyor</span>
                                </p>
                            </div>
                        </div>

                        {{-- Identitas --}}
                        <div class="border-t pt-4 grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Nama Lengkap</label>
                                <p class="mt-1 text-sm text-gray-900 font-medium" x-text="detailData.name"></p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Email</label>
                                <p class="mt-1 text-sm text-gray-900" x-text="detailData.email"></p>
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="border-t pt-4 grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Status Akun</label>
                                <p class="mt-1">
                                    <span x-show="detailData.is_active"
                                          class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Aktif</span>
                                    <span x-show="!detailData.is_active"
                                          class="px-3 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded-full">Nonaktif</span>
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Verifikasi Email</label>
                                <p class="mt-1">
                                    <span x-show="detailData.email_verified_at"
                                          class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Terverifikasi</span>
                                    <span x-show="!detailData.email_verified_at"
                                          class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-semibold rounded-full">Belum Verifikasi</span>
                                </p>
                            </div>
                        </div>

                        {{-- Waktu --}}
                        <div class="border-t pt-4 grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Bergabung Pada</label>
                                <p class="mt-1 text-sm text-gray-900"
                                   x-text="new Date(detailData.created_at).toLocaleString('id-ID')"></p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Login Terakhir</label>
                                <p class="mt-1 text-sm text-gray-900"
                                   x-text="detailData.last_login_at ? new Date(detailData.last_login_at).toLocaleString('id-ID') : 'Belum login'"></p>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 bg-gray-50 flex justify-end rounded-b-lg">
                <button @click="closeDetailModal()"
                        type="button"
                        class="flex items-center gap-2 px-6 py-2 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white rounded-lg font-semibold hover:shadow-md transition-all">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
