@extends('layouts.app')
@section('page_title', 'Kelola Pengguna')
@section('content')

@php
    // Data Dummy Pengguna
    $users = collect([
        (object)[
            'id' => 1,
            'name' => 'Admin Utama',
            'email' => 'admin@pln.co.id',
            'role' => 'admin',
            'email_verified_at' => '2024-01-15 10:30:00',
            'created_at' => '2024-01-15 10:30:00',
            'last_login_at' => '2024-03-20 14:25:00',
            'is_active' => true
        ],
        (object)[
            'id' => 2,
            'name' => 'Surveyor Jakarta',
            'email' => 'surveyor.jakarta@pln.co.id',
            'role' => 'surveyor',
            'email_verified_at' => '2024-01-20 09:15:00',
            'created_at' => '2024-01-20 09:15:00',
            'last_login_at' => '2024-03-19 11:30:00',
            'is_active' => true
        ],
        (object)[
            'id' => 3,
            'name' => 'Surveyor Bandung',
            'email' => 'surveyor.bandung@pln.co.id',
            'role' => 'surveyor',
            'email_verified_at' => '2024-02-05 14:20:00',
            'created_at' => '2024-02-05 14:20:00',
            'last_login_at' => '2024-03-18 16:45:00',
            'is_active' => true
        ],
        (object)[
            'id' => 4,
            'name' => 'Manager Area',
            'email' => 'manager.area@pln.co.id',
            'role' => 'admin',
            'email_verified_at' => '2024-02-10 11:00:00',
            'created_at' => '2024-02-10 11:00:00',
            'last_login_at' => '2024-03-17 10:15:00',
            'is_active' => false
        ],
        (object)[
            'id' => 5,
            'name' => 'Surveyor Surabaya',
            'email' => 'surveyor.surabaya@pln.co.id',
            'role' => 'surveyor',
            'email_verified_at' => null,
            'created_at' => '2024-03-01 08:30:00',
            'last_login_at' => null,
            'is_active' => true
        ],
    ]);
@endphp

<div class="space-y-6" x-data="userManager()">
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Kelola Pengguna</h1>
            <p class="text-gray-500 mt-2">Kelola akses admin dan surveyor sistem</p>
        </div>
        <a href="{{ route('admin.tambah-user') }}" class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-pln-darkblue to-pln-lightblue text-white rounded-lg hover:shadow-lg transition-all duration-200">
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Tambah Pengguna
        </a>
    </div>

    {{-- Alert Section --}}
    <div x-data="{ showAlert: true }">
        <x-alert 
            type="info" 
            title="Informasi Manajemen Pengguna" 
            dismissible="true"
            @close="showAlert = false"
            x-show="showAlert">
            Kelola akses pengguna sistem. Admin memiliki akses penuh, sedangkan surveyor hanya dapat menginput data survey.
        </x-alert>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <x-stats-card 
            title="Total Pengguna" 
            :value="$users->count()"
            subtitle="Semua pengguna sistem"
            bgColor="bg-pln-softblue"
            borderColor="border-pln-lightblue">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-pln-lightblue" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </x-slot>
        </x-stats-card>

        <x-stats-card 
            title="Admin" 
            :value="$users->where('role', 'admin')->count()"
            subtitle="Pengguna dengan akses penuh"
            trendType="success"
            bgColor="bg-green-100"
            borderColor="border-green-500">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-green-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 0 0 8 11a4 4 0 1 1 8 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0 0 15.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 0 0 8 4.07"></path>
                </svg>
            </x-slot>
        </x-stats-card>

        <x-stats-card 
            title="Surveyor" 
            :value="$users->where('role', 'surveyor')->count()"
            subtitle="Pengguna input data survey"
            trendType="info"
            bgColor="bg-blue-100"
            borderColor="border-blue-500">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </x-slot>
        </x-stats-card>

        <x-stats-card 
            title="Aktif" 
            :value="$users->where('is_active', true)->count()"
            :subtitle="round(($users->where('is_active', true)->count() / $users->count()) * 100) . '% dari total'"
            trendType="warning"
            bgColor="bg-amber-100"
            borderColor="border-amber-500">
            <x-slot name="icon">
                <svg class="w-8 h-8 text-amber-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </x-slot>
        </x-stats-card>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Daftar Pengguna</h2>
                <div class="flex items-center gap-4">
                    {{-- Filter by Role --}}
                    <select 
                        x-model="filterRole"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent"
                    >
                        <option value="">Semua Role</option>
                        <option value="admin">Admin</option>
                        <option value="surveyor">Surveyor</option>
                    </select>

                    {{-- Search --}}
                    <div class="relative">
                        <input 
                            type="text" 
                            placeholder="Cari pengguna..." 
                            class="w-64 px-4 py-2 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-transparent"
                            x-model="searchQuery"
                        />
                        <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Login Terakhir</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Verifikasi Email</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($users as $index => $user)
                    <tr class="hover:bg-gray-50 transition-colors" 
                        x-show="filterData('{{ $user->name }}', '{{ $user->email }}', '{{ $user->role }}')"
                        x-transition>
                        <td class="px-6 py-4 text-sm text-gray-800">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">
                            <div class="space-y-1">
                                <p class="font-medium text-gray-900">{{ $user->name }}</p>
                                <p class="text-sm text-gray-500">{{ $user->email }}</p>
                                <p class="text-xs text-gray-400">
                                    Bergabung: {{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}
                                </p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($user->role === 'admin')
                            <span class="px-3 py-1 bg-purple-100 text-purple-700 text-xs font-semibold rounded-full flex items-center gap-1 w-fit">
                                <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 0 0 8 11a4 4 0 1 1 8 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0 0 15.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 0 0 8 4.07"></path>
                                </svg>
                                Admin
                            </span>
                            @else
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full flex items-center gap-1 w-fit">
                                <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                </svg>
                                Surveyor
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($user->is_active)
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full flex items-center gap-1 w-fit">
                                <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                Aktif
                            </span>
                            @else
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded-full">
                                Nonaktif
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            @if($user->last_login_at)
                            <div class="space-y-1">
                                <p>{{ \Carbon\Carbon::parse($user->last_login_at)->format('d M Y') }}</p>
                                <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($user->last_login_at)->format('H:i') }}</p>
                            </div>
                            @else
                            <span class="text-gray-400">Belum login</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($user->email_verified_at)
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                                Terverifikasi
                            </span>
                            @else
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-semibold rounded-full">
                                Belum Verifikasi
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                {{-- Detail Button --}}
                                <button 
                                    @click="openDetailModal({{ json_encode($user) }})"
                                    class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors"
                                    title="Detail">
                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="16" x2="12" y2="12"></line>
                                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                    </svg>
                                </button>

                                {{-- Edit Button --}}
                                <button 
                                    @click="openEditModal({{ json_encode($user) }})"
                                    class="p-2 bg-yellow-50 text-yellow-600 rounded-lg hover:bg-yellow-100 transition-colors"
                                    title="Edit">
                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>

                                {{-- Reset Password Button --}}
                                <button 
                                    @click="resetPassword({{ $user->id }})"
                                    class="p-2 bg-green-50 text-green-600 rounded-lg hover:bg-green-100 transition-colors"
                                    title="Reset Password">
                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"></path>
                                    </svg>
                                </button>

                                {{-- Delete Button --}}
                                <button 
                                    @click="deleteUser({{ $user->id }})"
                                    class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-colors"
                                    title="Hapus">
                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-16 h-16 text-gray-300 mb-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <p class="text-gray-500 text-lg font-medium">Belum ada pengguna</p>
                                <p class="text-gray-400 text-sm mt-1">Klik tombol "Tambah Pengguna" untuk memulai</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-600">
                    Menampilkan <span class="font-semibold">1</span> sampai <span class="font-semibold">{{ $users->count() }}</span> dari <span class="font-semibold">{{ $users->count() }}</span> data
                </p>
                <div class="flex gap-2">
                    <button class="px-3 py-1 border border-gray-300 rounded-lg text-sm hover:bg-gray-100 disabled:opacity-50" disabled>
                        Sebelumnya
                    </button>
                    <button class="px-3 py-1 bg-pln-lightblue text-white rounded-lg text-sm">1</button>
                    <button class="px-3 py-1 border border-gray-300 rounded-lg text-sm hover:bg-gray-100">
                        Selanjutnya
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Detail Modal --}}
    @include('partials.admin.user.detail-modal-user')

    {{-- Edit Modal --}}
    @include('partials.admin.user.edit-modal-user')

    {{-- Reset Password Modal --}}
    @include('partials.admin.user.reset-password-modal')

    {{-- Delete Confirmation Modal --}}
    @include('partials.admin.user.confirm-delete-modal')
</div>

<script>
function userManager() {
    return {
        searchQuery: '',
        filterRole: '',
        showDetailModal: false,
        showEditModal: false,
        showResetModal: false,
        showDeleteModal: false,
        detailData: {},
        editData: {
            id: null,
            name: '',
            email: '',
            role: '',
            is_active: false
        },
        resetUserId: null,
        deleteId: null,

        filterData(name, email, role) {
            if (this.searchQuery === '' && this.filterRole === '') return true;
            
            const query = this.searchQuery.toLowerCase();
            const filterMatch = this.filterRole === '' || this.filterRole === role;
            const searchMatch = query === '' || 
                               name.toLowerCase().includes(query) || 
                               email.toLowerCase().includes(query);
            
            return filterMatch && searchMatch;
        },

        openDetailModal(user) {
            this.detailData = { ...user };
            this.showDetailModal = true;
            document.body.style.overflow = 'hidden';
        },

        closeDetailModal() {
            this.showDetailModal = false;
            document.body.style.overflow = 'auto';
        },

        openEditModal(user) {
            this.editData = {
                id: user.id,
                name: user.name,
                email: user.email,
                role: user.role,
                is_active: user.is_active
            };
            this.showEditModal = true;
            document.body.style.overflow = 'hidden';
        },

        closeEditModal() {
            this.showEditModal = false;
            document.body.style.overflow = 'auto';
        },

        updateUser() {
            console.log('Update User:', this.editData);
            alert('Pengguna berhasil diupdate!\n\nID: ' + this.editData.id);
            this.closeEditModal();
            window.location.reload();
        },

        resetPassword(userId) {
            this.resetUserId = userId;
            this.showResetModal = true;
            document.body.style.overflow = 'hidden';
        },

        closeResetModal() {
            this.showResetModal = false;
            this.resetUserId = null;
            document.body.style.overflow = 'auto';
        },

        confirmResetPassword() {
            console.log('Reset Password User ID:', this.resetUserId);
            alert('Password untuk user ID ' + this.resetUserId + ' berhasil direset!');
            this.closeResetModal();
        },

        deleteUser(id) {
            this.deleteId = id;
            this.showDeleteModal = true;
            document.body.style.overflow = 'hidden';
        },

        closeDeleteModal() {
            this.showDeleteModal = false;
            this.deleteId = null;
            document.body.style.overflow = 'auto';
        },

        confirmDelete() {
            console.log('Delete User ID:', this.deleteId);
            alert('Pengguna dengan ID ' + this.deleteId + ' berhasil dihapus!');
            this.closeDeleteModal();
            window.location.reload();
        }
    }
}
</script>

<style>
[x-cloak] { 
    display: none !important; 
}
</style>

@endsection