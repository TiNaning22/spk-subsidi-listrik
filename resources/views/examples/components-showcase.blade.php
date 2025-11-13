@extends('layouts.app')
@section('page_title', 'Contoh Implementasi Komponen')
@section('content')

<div class="space-y-8">
    {{-- Section 1: Statistics Cards --}}
    <section>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Contoh: Statistics Cards</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Menggunakan komponen stats-card --}}
            <x-stats-card 
                title="Total Users" 
                value="1,234" 
                trend="↑ 12% from last month"
                trendType="success"
                borderColor="border-blue-500"
                bgColor="bg-blue-100"
                icon='<svg class="w-8 h-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>'
            />

            <x-stats-card 
                title="Revenue" 
                value="$45,231" 
                trend="↓ 5% from last week"
                trendType="danger"
                borderColor="border-red-500"
                bgColor="bg-red-100"
                icon='<svg class="w-8 h-8 text-red-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="1"></circle><path d="M12 1v6m0 6v6"></path></svg>'
            />

            <x-stats-card 
                title="Completed" 
                value="892" 
                trend="↑ 23% achievement"
                trendType="success"
                borderColor="border-green-500"
                bgColor="bg-green-100"
                icon='<svg class="w-8 h-8 text-green-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>'
            />

            <x-stats-card 
                title="Pending" 
                value="156" 
                trend="Needs attention"
                trendType="warning"
                borderColor="border-amber-500"
                bgColor="bg-amber-100"
                icon='<svg class="w-8 h-8 text-amber-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>'
            />
        </div>
    </section>

    {{-- Section 2: Alerts --}}
    <section>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Contoh: Alert Components</h2>
        <div class="space-y-4">
            <x-alert type="success" title="Success!" dismissible>
                Data telah berhasil disimpan ke database. Anda dapat melanjutkan ke langkah berikutnya.
            </x-alert>

            <x-alert type="info" title="Information" dismissible>
                Sistem sedang melakukan maintenance. Beberapa fitur mungkin tidak tersedia sementara.
            </x-alert>

            <x-alert type="warning" title="Attention Required" dismissible>
                Ada 150 data yang belum diverifikasi. Harap segera melakukan review.
            </x-alert>

            <x-alert type="danger" title="Error!" dismissible>
                Terjadi kesalahan saat mengupload file. Pastikan format file sudah benar.
            </x-alert>
        </div>
    </section>

    {{-- Section 3: Quick Actions --}}
    <section>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Contoh: Quick Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-3">
                <h3 class="text-lg font-semibold text-gray-700">Tanpa Badge</h3>
                <x-quick-action 
                    href="#"
                    title="Setup Configuration"
                    subtitle="Configure system settings"
                    iconBg="bg-purple-100"
                    icon='<svg class="w-5 h-5 text-purple-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M12 1v6m0 6v6M4.22 4.22l4.24 4.24m2.12 0l4.24-4.24M1 12h6m6 0h6m-9.78 9.78l4.24-4.24m2.12 0l4.24 4.24"></path></svg>'
                />

                <x-quick-action 
                    href="#"
                    title="Generate Report"
                    subtitle="Create comprehensive report"
                    iconBg="bg-green-100"
                    icon='<svg class="w-5 h-5 text-green-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20m0-20a10 10 0 1 1 0 20 10 10 0 0 1 0-20z"></path></svg>'
                />
            </div>

            <div class="space-y-3">
                <h3 class="text-lg font-semibold text-gray-700">Dengan Badge</h3>
                <x-quick-action 
                    href="#"
                    title="Review Tasks"
                    subtitle="Check pending approvals"
                    badge="42"
                    badgeBg="bg-red-600"
                    iconBg="bg-orange-100"
                    icon='<svg class="w-5 h-5 text-orange-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>'
                />

                <x-quick-action 
                    href="#"
                    title="Verify Data"
                    subtitle="Process validation queue"
                    badge="156"
                    badgeBg="bg-amber-600"
                    iconBg="bg-blue-100"
                    icon='<svg class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>'
                />
            </div>
        </div>
    </section>

    {{-- Section 4: Bar Chart Component --}}
    <section>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Contoh: Bar Chart</h2>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Monthly Performance</h3>
                <p class="text-sm text-gray-500 mt-1">Performance metrics for this quarter</p>
            </div>

            {{-- Manual Bar Chart (Alternative) --}}
            <div x-data="barChartData()" class="space-y-4">
                <div class="flex items-end justify-around h-64 bg-gray-50 rounded-lg p-4">
                    <template x-for="(item, index) in data" :key="index">
                        <div class="flex flex-col items-center gap-2">
                            <div 
                                :style="`height: ${item.percentage}%`"
                                class="w-12 rounded-t-lg shadow-md transition-all duration-300 hover:shadow-lg"
                                :class="item.class"
                                @mouseenter="item.hovered = true"
                                @mouseleave="item.hovered = false">
                                <div x-show="item.hovered" class="text-center text-white text-xs font-bold mt-1">
                                    <span x-text="item.percentage + '%'"></span>
                                </div>
                            </div>
                            <span class="text-xs font-medium text-gray-600 text-center" x-text="item.label"></span>
                        </div>
                    </template>
                </div>

                {{-- Legend --}}
                <div class="grid grid-cols-5 gap-4 pt-4 border-t">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full"></div>
                        <span class="text-sm text-gray-600">Jan</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-gradient-to-r from-green-500 to-green-600 rounded-full"></div>
                        <span class="text-sm text-gray-600">Feb</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-gradient-to-r from-purple-500 to-purple-600 rounded-full"></div>
                        <span class="text-sm text-gray-600">Mar</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-gradient-to-r from-orange-500 to-orange-600 rounded-full"></div>
                        <span class="text-sm text-gray-600">Apr</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-gradient-to-r from-red-500 to-red-600 rounded-full"></div>
                        <span class="text-sm text-gray-600">May</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 5: Responsive Grid --}}
    <section>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Responsive Layouts</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg p-6 text-white shadow-md">
                <h3 class="text-lg font-semibold mb-2">Mobile First</h3>
                <p class="text-blue-100 text-sm">Responsive design yang optimal di semua ukuran layar</p>
            </div>
            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg p-6 text-white shadow-md">
                <h3 class="text-lg font-semibold mb-2">Alpine.js</h3>
                <p class="text-green-100 text-sm">Lightweight interactivity tanpa jQuery</p>
            </div>
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg p-6 text-white shadow-md">
                <h3 class="text-lg font-semibold mb-2">Tailwind CSS</h3>
                <p class="text-purple-100 text-sm">Utility-first CSS framework yang powerful</p>
            </div>
        </div>
    </section>

    {{-- Section 6: Tables --}}
    <section>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Contoh: Data Table</h2>
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Progress</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm font-medium text-gray-800">#001</td>
                        <td class="px-6 py-4 text-sm text-gray-700">John Doe</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                Active
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: 85%"></div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <a href="#" class="text-pln-lightblue hover:text-pln-darkblue font-medium">Edit</a>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm font-medium text-gray-800">#002</td>
                        <td class="px-6 py-4 text-sm text-gray-700">Jane Smith</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                Pending
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-amber-500 h-2 rounded-full" style="width: 50%"></div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <a href="#" class="text-pln-lightblue hover:text-pln-darkblue font-medium">Edit</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
    function barChartData() {
        return {
            data: [
                { label: 'Jan', percentage: 45, hovered: false, class: 'bg-gradient-to-t from-blue-500 to-blue-600' },
                { label: 'Feb', percentage: 62, hovered: false, class: 'bg-gradient-to-t from-green-500 to-green-600' },
                { label: 'Mar', percentage: 78, hovered: false, class: 'bg-gradient-to-t from-purple-500 to-purple-600' },
                { label: 'Apr', percentage: 55, hovered: false, class: 'bg-gradient-to-t from-orange-500 to-orange-600' },
                { label: 'May', percentage: 88, hovered: false, class: 'bg-gradient-to-t from-red-500 to-red-600' }
            ]
        }
    }
</script>

@endsection
