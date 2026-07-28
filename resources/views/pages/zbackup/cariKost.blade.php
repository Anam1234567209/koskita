@extends('layouts.app')

@section('title', 'Cari Kost')

@section('content')

    <!-- HEADER -->
    <section class="mb-5">
        <div class="bg-white rounded-2xl shadow-md p-6">
            <h1 class="text-4xl md:text-5xl font-bold mb-4 text-gray-900">
                Cari Kost <span class="text-green-600">Terbaik</span>
            </h1>

            <p class="mb-4 text-gray-600 text-lg max-w-2xl">
                Temukan kost sesuai lokasi, harga, dan fasilitas yang kamu inginkan.
            </p>


            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <!-- SEARCH -->
                <input type="text" placeholder="Cari lokasi..."
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500">

                <!-- HARGA -->
                <select
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option>Harga Maks</option>
                    <option>Rp 500.000</option>
                    <option>Rp 1.000.000</option>
                    <option>Rp 2.000.000</option>
                    <option>Rp 3.000.000+</option>
                </select>

                <!-- FASILITAS -->
                <select
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option>Fasilitas</option>
                    <option>WiFi</option>
                    <option>AC</option>
                    <option>Kamar Mandi Dalam</option>
                    <option>Parkir</option>
                </select>

                <!-- BUTTON -->
                <button
                    class="bg-green-600 text-white rounded-xl py-2 hover:bg-green-700 transition duration-200 font-semibold">
                    Cari Kost
                </button>

            </div>

        </div>
    </section>

    <!-- RESULT HEADER -->
    <section class="mb-8">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

            <div>
                <h2 class="text-3xl font-bold text-gray-900">
                    Hasil Pencarian
                </h2>

                <p class="text-gray-600 mt-1">
                    Menampilkan kost terbaik untukmu
                </p>
            </div>

            <select
                class="px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 bg-white">
                <option>Urutkan</option>
                <option>Harga Terendah</option>
                <option>Harga Tertinggi</option>
                <option>Paling Populer</option>
            </select>

        </div>
    </section>

    <!-- CARD GRID -->
    <section class="mb-20">
        <!-- MOBILE = LIST -->
        <div class="flex flex-col gap-5 lg:hidden">

            <!-- MOBILE CARD -->
            <a href="#"
                class="bg-white rounded-2xl shadow-md overflow-hidden block active:scale-[0.98] transition duration-200">

                <div class="flex">

                    <!-- IMAGE -->
                    <div class="relative w-32 h-47 shrink-0">
                        <img src="https://events.rumah123.com/news-content/img/2022/01/20115617/Kos-kosan-Minimalis-yang-Asri.jpg"
                            class="w-full h-full object-cover">

                        <button>
                            <h2
                                class="absolute top-2 left-4 text-white rounded-full text-xl flex items-center justify-center shadow-md hover:scale-105 transition duration-200">
                                ♡
                            </h2>
                        </button>
                    </div>

                    <!-- CONTENT -->
                    <div class="flex-1 p-4 flex flex-col justify-between">

                        <div>
                            <div class="flex items-start text-gray-600 mb-1">
                                <p
                                    class="text-gray-600 border border-gray-300 px-3 py-1 rounded-full text-xs font-semibold inline-block">
                                    Putri
                                </p>
                                <p class="text-red-800 px-3 py-1 text-xs italic">Penuh</p>
                            </div>
                            <h3 class="font-bold text-lg text-gray-900">
                                Kost Putri Melati
                            </h3>

                            <div class="flex items-center text-gray-500 text-sm mt-1">
                                <span class="mr-1">📍</span>
                                Sleman
                            </div>

                            <!-- FACILITIES -->
                            <div class="flex flex-wrap gap-1 mt-3">
                                <span class="bg-gray-100 px-2 py-1 rounded text-xs">
                                    WiFi
                                </span>

                                <span class="bg-gray-100 px-2 py-1 rounded text-xs">
                                    AC
                                </span>

                                <span class="bg-gray-100 px-2 py-1 rounded text-xs">
                                    KM Dalam
                                </span>
                            </div>
                        </div>

                        <!-- PRICE -->
                        <div class="mt-2">
                            <p class="text-xs text-gray-500">
                                <span class="text-green-600 font-bold text-lg">Rp 550K</span> / bulan
                            </p>
                        </div>

                    </div>

                </div>

            </a>

            <!-- MOBILE CARD -->
            <a href="#"
                class="bg-white rounded-2xl shadow-md overflow-hidden block active:scale-[0.98] transition duration-200">

                <div class="flex">

                    <!-- IMAGE -->
                    <div class="relative w-32 h-47 shrink-0">
                        <img src="https://www.simplyhomy.com/wp-content/uploads/2017/01/bisnis-kos-kosan.jpg"
                            class="w-full h-full object-cover">

                        <button>
                            <h2
                                class="absolute top-2 left-4 text-white rounded-full text-xl flex items-center justify-center shadow-md hover:scale-105 transition duration-200">
                                ♡
                            </h2>
                        </button>
                    </div>

                    <!-- CONTENT -->
                    <div class="flex-1 p-4 flex flex-col justify-between">

                        <div>
                            <div class="flex items-start text-gray-600 mb-1">
                                <p
                                    class="text-gray-600 border border-gray-300 px-3 py-1 rounded-full text-xs font-semibold inline-block">
                                    Campur
                                </p>
                                <p class="text-red-800 px-3 py-1 text-xs italic">Sisa 1 kamar</p>
                            </div>
                            <h3 class="font-bold text-lg text-gray-900">
                                Kost Bahagia
                            </h3>

                            <div class="flex items-center text-gray-500 text-sm mt-1">
                                <span class="mr-1">📍</span>
                                Gejayan
                            </div>

                            <!-- FACILITIES -->
                            <div class="flex flex-wrap gap-1 mt-3">
                                <span class="bg-gray-100 px-2 py-1 rounded text-xs">
                                    WiFi
                                </span>

                                <span class="bg-gray-100 px-2 py-1 rounded text-xs">
                                    Laundry
                                </span>

                                <span class="bg-gray-100 px-2 py-1 rounded text-xs">
                                    CCTV
                                </span>
                            </div>
                        </div>

                        <!-- PRICE -->
                        <div class="mt-2">
                            <p class="text-xs text-gray-500">
                                <span class="text-green-600 font-bold text-lg">Rp 1JT</span> / bulan
                            </p>
                        </div>

                    </div>

                </div>

            </a>

        </div>


        <!-- DESKTOP = GRID -->
        <div class="hidden lg:grid lg:grid-cols-3 gap-6">

            <!-- CARD -->
            <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition duration-300 overflow-hidden group">

                <div class="relative h-52 overflow-hidden">
                    <img src="https://events.rumah123.com/news-content/img/2022/01/20115617/Kos-kosan-Minimalis-yang-Asri.jpg"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300">

                    <button>
                        <h2
                            class="absolute top-2 left-4 text-white rounded-full text-xl flex items-center justify-center shadow-md hover:scale-105 transition duration-200">
                            ♡
                        </h2>
                    </button>

                    <span
                        class="absolute top-3 right-3 bg-green-600 text-white px-3 py-1 rounded-full text-xs font-semibold">
                        Populer
                    </span>
                </div>

                <div class="p-5">

                    <h3 class="font-bold text-xl text-gray-900 mb-2">
                        Kost Putri Melati
                    </h3>

                    <div class="flex items-start text-gray-600 mb-1">
                        <p
                            class="text-gray-600 border border-gray-300 px-3 py-1 rounded-full text-xs font-semibold inline-block">
                            Putri
                        </p>
                        <p class="text-red-800 px-3 py-1 text-xs italic">Sisa 1 kamar</p>
                    </div>

                    <div class="flex items-center text-gray-600 mb-4">
                        <span class="mr-2">📍</span>
                        <p>Jl. Kaliurang, Sleman</p>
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

                            <h4 class="text-2xl font-bold text-green-600">
                                Rp 550K
                            </h4>
                        </div>

                        <button
                            class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700 transition duration-200">
                            Detail
                        </button>

                    </div>

                </div>

            </div>

            <!-- CARD -->
            <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition duration-300 overflow-hidden group">

                <div class="relative h-52 overflow-hidden">
                    <img src="https://www.simplyhomy.com/wp-content/uploads/2017/01/bisnis-kos-kosan.jpg"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300">

                    <button>
                        <h2
                            class="absolute top-2 left-4 text-white rounded-full text-xl flex items-center justify-center shadow-md hover:scale-105 transition duration-200">
                            ♡
                        </h2>
                    </button>

                    <span
                        class="absolute top-3 right-3 bg-yellow-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                        Premium
                    </span>
                </div>

                <div class="p-5">

                    <h3 class="font-bold text-xl text-gray-900 mb-2">
                        Kost Bahagia
                    </h3>

                    <div class="flex items-start text-gray-600 mb-1">
                        <p
                            class="text-gray-600 border border-gray-300 px-3 py-1 rounded-full text-xs font-semibold inline-block">
                            Putri
                        </p>
                        <p class="text-red-800 px-3 py-1 text-xs italic">Sisa 1 kamar</p>
                    </div>

                    <div class="flex items-center text-gray-600 mb-4">
                        <span class="mr-2">📍</span>
                        <p>Jl. Gejayan, Yogyakarta</p>
                    </div>

                    <div class="flex flex-wrap gap-2 mb-5">
                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">
                            WiFi
                        </span>

                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">
                            Laundry
                        </span>

                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">
                            CCTV
                        </span>
                    </div>

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-gray-500">
                                Mulai dari
                            </p>

                            <h4 class="text-2xl font-bold text-green-600">
                                Rp 1JT
                            </h4>
                        </div>

                        <button
                            class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700 transition duration-200">
                            Detail
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </section>




@endsection
