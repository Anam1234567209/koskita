@extends('layouts.app')

@section('title', 'Dashboard Pemilik Kost')

@section('content')
    <div class="min-h-screen bg-gray-100 py-8">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- HEADER -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">

                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        Dashboard Pemilik Kost
                    </h1>

                    <p class="text-gray-500 mt-1">
                        Kelola data kost Anda dengan mudah.
                    </p>
                </div>

                <a href="/admin/kost/create"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-medium transition duration-200 shadow-md text-center">
                    + Tambah Kost
                </a>

            </div>

            <!-- STATS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

                <!-- TOTAL KOST -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Total Kost</p>
                            <h2 class="text-3xl font-bold text-gray-800 mt-2">
                                12
                            </h2>
                        </div>

                        <div class="bg-green-100 p-4 rounded-xl text-2xl">
                            🏠
                        </div>
                    </div>
                </div>

                <!-- TERSEDIA -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Kamar Tersedia</p>
                            <h2 class="text-3xl font-bold text-blue-600 mt-2">
                                24
                            </h2>
                        </div>

                        <div class="bg-blue-100 p-4 rounded-xl text-2xl">
                            🛏️
                        </div>
                    </div>
                </div>

                <!-- PENUH -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Kamar Terisi</p>
                            <h2 class="text-3xl font-bold text-red-500 mt-2">
                                18
                            </h2>
                        </div>

                        <div class="bg-red-100 p-4 rounded-xl text-2xl">
                            👥
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

@endsection
