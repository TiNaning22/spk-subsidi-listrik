@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
    <h3 class="text-gray-700 text-3xl font-medium">Selamat Datang, {{ Auth::user()->name }}!</h3>

    <div class="mt-4">
        <div class="flex flex-wrap -mx-6">

            <div class="w-full px-6 sm:w-1/2 xl:w-1/3 mb-6">
                <div class="flex items-center px-5 py-6 bg-white rounded-md shadow-sm">
                    <div class="p-3 bg-pln-blue bg-opacity-75 rounded-full">
                        <span class="text-white text-2xl">👥</span>
                    </div>
                    <div class="mx-5">
                        <h4 class="text-2xl font-semibold text-gray-700">150</h4>
                        <div class="text-gray-500">Total Surveyor</div>
                    </div>
                </div>
            </div>

            <div class="w-full px-6 sm:w-1/2 xl:w-1/3 mb-6">
                <div class="flex items-center px-5 py-6 bg-white rounded-md shadow-sm">
                    <div class="p-3 bg-pln-red bg-opacity-75 rounded-full">
                         <span class="text-white text-2xl">📝</span>
                    </div>
                    <div class="mx-5">
                        <h4 class="text-2xl font-semibold text-gray-700">5,480</h4>
                        <div class="text-gray-500">Data Penilaian Masuk</div>
                    </div>
                </div>
            </div>

            <div class="w-full px-6 sm:w-1t/2 xl:w-1/3 mb-6">
                <div class="flex items-center px-5 py-6 bg-white rounded-md shadow-sm">
                    <div class="p-3 bg-gray-700 bg-opacity-75 rounded-full">
                         <span class="text-white text-2xl">📊</span>
                    </div>
                    <div class="mx-5">
                        <h4 class="text-2xl font-semibold text-gray-700">3,120</h4>
                        <div class="text-gray-500">Rekomendasi Layak</div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    
    {{-- Anda bisa tambahkan Chart.js atau tabel data di sini --}}

@endsection