@extends('layouts.app')

@section('title', 'Favorit')

@section('content')

    <!-- HEADER -->
    <section class="mb-10">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <h1 class="text-4xl font-bold text-gray-900 mb-2">
                    Kost Favorit
                </h1>

                <p class="text-gray-600">
                    Daftar kost yang telah kamu simpan
                </p>
            </div>

            <div>
                <a href="/cari-kost"
                    class="inline-block bg-green-600 text-white px-6 py-3 rounded-xl hover:bg-green-700 transition duration-200 font-semibold">
                    Cari Kost Lagi
                </a>
            </div>

        </div>

    </section>

    <!-- FAVORITE LIST -->
    <section class="mb-16">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <!-- CARD 1 -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition duration-300">

                <div class="relative h-56 overflow-hidden">

                    <img src="https://events.rumah123.com/news-content/img/2022/01/20115617/Kos-kosan-Minimalis-yang-Asri.jpg"
                        class="w-full h-full object-cover">

                    <button
                        class="absolute top-4 right-4 bg-white w-10 h-10 rounded-full flex items-center justify-center shadow-md hover:scale-105 transition duration-200">
                        ❤️
                    </button>

                </div>

                <div class="p-5">

                    <div class="flex items-center gap-2 mb-3">

                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                            Putri
                        </span>

                        <span class="text-red-500 text-xs italic">
                            Sisa 1 kamar
                        </span>

                    </div>

                    <h2 class="text-2xl font-bold text-gray-900 mb-2">
                        Kost Putri Melati
                    </h2>

                    <div class="flex items-start text-gray-600 mb-4">
                        <span class="mr-2">📍</span>
                        <p class="text-sm">
                            Jl. Kaliurang, Sleman
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2 mb-5">

                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">
                            WiFi
                        </span>

                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">
                            AC
                        </span>

                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">
                            KM Dalam
                        </span>

                    </div>

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-gray-500">
                                Mulai dari
                            </p>

                            <h3 class="text-2xl font-bold text-green-600">
                                Rp 550K
                            </h3>
                        </div>

                        <a href="/detail-kost"
                            class="inline-block bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700 transition duration-200 font-semibold">
                            Detail
                        </a>

                    </div>

                </div>

            </div>

            <!-- CARD 2 -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition duration-300">

                <div class="relative h-56 overflow-hidden">

                    <img src="https://www.simplyhomy.com/wp-content/uploads/2017/01/bisnis-kos-kosan.jpg"
                        class="w-full h-full object-cover">

                    <button
                        class="absolute top-4 right-4 bg-white w-10 h-10 rounded-full flex items-center justify-center shadow-md hover:scale-105 transition duration-200">
                        ❤️
                    </button>

                </div>

                <div class="p-5">

                    <div class="flex items-center gap-2 mb-3">

                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">
                            Campur
                        </span>

                        <span class="text-orange-500 text-xs italic">
                            Tersedia
                        </span>

                    </div>

                    <h2 class="text-2xl font-bold text-gray-900 mb-2">
                        Kost Bahagia
                    </h2>

                    <div class="flex items-start text-gray-600 mb-4">
                        <span class="mr-2">📍</span>
                        <p class="text-sm">
                            Jl. Gejayan, Yogyakarta
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2 mb-5">

                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">
                            WiFi
                        </span>

                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">
                            Parkir
                        </span>

                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">
                            Laundry
                        </span>

                    </div>

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-gray-500">
                                Mulai dari
                            </p>

                            <h3 class="text-2xl font-bold text-green-600">
                                Rp 700K
                            </h3>
                        </div>

                        <a href="/detail-kost"
                            class="inline-block bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700 transition duration-200 font-semibold">
                            Detail
                        </a>

                    </div>

                </div>

            </div>

            <!-- CARD 3 -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition duration-300">

                <div class="relative h-56 overflow-hidden">

                    <img src="https://th.bing.com/th/id/OIP.2ATGpdKm_tLSWkEdhof8JAHaE8?w=265&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3"
                        class="w-full h-full object-cover">

                    <button
                        class="absolute top-4 right-4 bg-white w-10 h-10 rounded-full flex items-center justify-center shadow-md hover:scale-105 transition duration-200">
                        ❤️
                    </button>

                </div>

                <div class="p-5">

                    <div class="flex items-center gap-2 mb-3">

                        <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-semibold">
                            Putra
                        </span>

                        <span class="text-green-600 text-xs italic">
                            Tersedia
                        </span>

                    </div>

                    <h2 class="text-2xl font-bold text-gray-900 mb-2">
                        Kost Amanah
                    </h2>

                    <div class="flex items-start text-gray-600 mb-4">
                        <span class="mr-2">📍</span>
                        <p class="text-sm">
                            Jl. Seturan, Sleman
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2 mb-5">

                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">
                            AC
                        </span>

                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">
                            CCTV
                        </span>

                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">
                            Dapur
                        </span>

                    </div>

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-gray-500">
                                Mulai dari
                            </p>

                            <h3 class="text-2xl font-bold text-green-600">
                                Rp 850K
                            </h3>
                        </div>

                        <a href="/detail-kost"
                            class="inline-block bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700 transition duration-200 font-semibold">
                            Detail
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>

@endsection
