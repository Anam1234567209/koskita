@extends('layouts.app')

@section('title', 'Home')

@section('content')

    <!-- HERO SECTION -->
    <section class="mb-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12 items-center">
            <!-- LEFT CONTENT -->
            <div class="space-y-6">
                <div>
                    <span class="inline-block bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                        ✨ Platform Terpercaya
                    </span>
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight mb-4">
                        Temukan Kost <span class="text-green-600">Impianmu</span> dengan Mudah
                    </h1>
                </div>

                <p class="text-lg text-gray-600">
                    Cari kost sesuai lokasi, budget, dan fasilitas favoritmu. Cepat, mudah, dan terpercaya.
                </p>

                <!-- SEARCH BOX -->
                <div class="bg-white shadow-lg rounded-xl p-4 md:p-6 space-y-4">
                    <div class="space-y-4 md:space-y-0 md:grid md:grid-cols-3 md:gap-3">
                        <input type="text" placeholder="Cari lokasi..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">

                        <select
                            class="w-full px-4  py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option>Harga maks</option>
                            <option>Rp 500.000</option>
                            <option>Rp 1.000.000</option>
                            <option>Rp 2.000.000</option>
                            <option>Rp 3.000.000+</option>
                        </select>

                        <button
                            class="w-full bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition duration-200 font-semibold">
                            Cari Kost
                        </button>
                    </div>
                </div>

                <!-- STATS -->
                <div class="grid grid-cols-3 gap-4 pt-4">
                    <div class="text-center">
                        <p class="text-2xl font-bold text-green-600">500+</p>
                        <p class="text-sm text-gray-600">Kost Aktif</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-bold text-green-600">10K+</p>
                        <p class="text-sm text-gray-600">Pengguna</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-bold text-green-600">98%</p>
                        <p class="text-sm text-gray-600">Puas</p>
                    </div>
                </div>
            </div>

            <!-- RIGHT IMAGE -->
            <div class="hidden md:block">
                <img src="https://cdn.pixabay.com/photo/2013/07/13/11/54/house-158939_960_720.png"
                    class="w-full rounded-xl">
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section class="mb-20">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Mengapa Pilih KostKita?</h2>
            <p class="text-lg text-gray-600">Kami menyediakan solusi terbaik untuk mencari kost</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- FEATURE 1 -->
            <div class="bg-white rounded-xl p-8 shadow-md hover:shadow-lg transition duration-300 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-6">
                    <span class="text-3xl">📍</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Lokasi Strategis</h3>
                <p class="text-gray-600">Kost dekat kampus, pusat kota, dan fasilitas umum yang lengkap</p>
            </div>

            <!-- FEATURE 2 -->
            <div class="bg-white rounded-xl p-8 shadow-md hover:shadow-lg transition duration-300 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-6">
                    <span class="text-3xl">💰</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Harga Transparan</h3>
                <p class="text-gray-600">Informasi harga jelas tanpa biaya tersembunyi atau kejutan</p>
            </div>

            <!-- FEATURE 3 -->
            <div class="bg-white rounded-xl p-8 shadow-md hover:shadow-lg transition duration-300 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-6">
                    <span class="text-3xl">✅</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Aman & Terpercaya</h3>
                <p class="text-gray-600">Data kost diverifikasi untuk kenyamanan dan keamananmu</p>
            </div>
        </div>
    </section>


    <section class="mb-20">

        <div class="flex items-center justify-between mb-3">
            <p class="text-xl font-bold text-gray-900">
                Rekomendasi
            </p>
            <p class="font-semibold text-green-600"><a href="/cari-kost">Lihat Semua</a></p>
        </div>

        <div
            class="flex gap-4 overflow-x-auto pb-4 snap-x snap-mandatory md:grid md:grid-cols-2 lg:grid-cols-4 md:overflow-visible">
            <!-- CARD 1 -->
            <div class="min-w-[280px] md:min-w-0 bg-white rounded-xl shadow-md overflow-hidden snap-start">

                <div class="relative h-52 overflow-hidden">
                    <img src="https://events.rumah123.com/news-content/img/2022/01/20115617/Kos-kosan-Minimalis-yang-Asri.jpg"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300">

                    <button
                        class="absolute top-2 left-4 text-white rounded-full text-xl flex items-center justify-center shadow-md hover:scale-105 transition duration-200">
                        <h2>♡</h2>
                    </button>
                    <span
                        class="absolute top-3 right-3 bg-green-600 text-white px-3 py-1 rounded-full text-xs font-semibold">
                        Populer
                    </span>
                </div>

                <div class="p-5">

                    <div class="flex items-start text-gray-600 mb-2">
                        <p
                            class="text-gray-600 border border-gray-300 px-3 py-1 rounded-full text-xs font-semibold inline-block">
                            Putri
                        </p>
                        <p class="text-red-800 px-3 py-1 text-xs italic">Penuh</p>
                    </div>

                    <h3 class="text-xl font-bold text-gray-900 mb-2">
                        Kost Putri Melati
                    </h3>

                    <div class="flex items-start text-gray-600 mb-4">
                        <span class="mr-2">📍</span>
                        <p class="text-sm">Jl. Kaliurang, Sleman</p>
                    </div>

                    <div class="flex flex-wrap gap-2 mb-5">
                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">WiFi</span>
                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">AC</span>
                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">KM Dalam</span>
                    </div>

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-gray-500">Mulai dari</p>
                            <h4 class="text-2xl font-bold text-green-600">
                                Rp 550K
                            </h4>
                        </div>

                        <a href="/detail-kost"
                            class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700 transition duration-200 font-semibold">
                            Detail
                        </a>

                    </div>

                </div>

            </div>

            <!-- CARD 2 -->
            <div class="min-w-[280px] md:min-w-0 bg-white rounded-xl shadow-md overflow-hidden snap-start">

                <div class="relative h-52 overflow-hidden">
                    <img src="https://www.simplyhomy.com/wp-content/uploads/2017/01/bisnis-kos-kosan.jpg"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300">

                    <button
                        class="absolute top-2 left-4 text-white rounded-full text-xl flex items-center justify-center shadow-md hover:scale-105 transition duration-200">
                        <h2>♡</h2>
                    </button>
                    <span
                        class="absolute top-3 right-3 bg-yellow-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                        Premium
                    </span>
                </div>

                <div class="p-5">

                    <div class="flex items-start text-gray-600 mb-2">
                        <p
                            class="text-gray-600 border border-gray-300 px-3 py-1 rounded-full text-xs font-semibold inline-block">
                            Campur
                        </p>
                        <p class="text-red-800 px-3 py-1 text-xs italic">Sisa 1 kamar</p>
                    </div>

                    <h3 class="text-xl font-bold text-gray-900 mb-2">
                        Kost Bahagia
                    </h3>

                    <div class="flex items-start text-gray-600 mb-4">
                        <span class="mr-2">📍</span>
                        <p class="text-sm">Jl. Gejayan</p>
                    </div>

                    <div class="flex flex-wrap gap-2 mb-5">
                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">WiFi</span>
                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">Parkir</span>
                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">Laundry</span>
                    </div>

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-gray-500">Mulai dari</p>
                            <h4 class="text-2xl font-bold text-green-600">
                                Rp 600K
                            </h4>
                        </div>

                        <a href="/detail-kost"
                            class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700 transition duration-200 font-semibold">
                            Detail
                        </a>

                    </div>

                </div>

            </div>

            <div class="min-w-[280px] md:min-w-0 bg-white rounded-xl shadow-md overflow-hidden snap-start">

                <div class="relative h-52 overflow-hidden">
                    <img src="https://th.bing.com/th/id/OIP.2ATGpdKm_tLSWkEdhof8JAHaE8?w=265&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300">

                    <button
                        class="absolute top-2 left-4 text-white rounded-full text-xl flex items-center justify-center shadow-md hover:scale-105 transition duration-200">
                        <h2>♡</h2>
                    </button>
                    <span
                        class="absolute top-3 right-3 bg-yellow-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                        Premium
                    </span>
                </div>

                <div class="p-5">

                    <div class="flex items-start text-gray-600 mb-2">
                        <p
                            class="text-gray-600 border border-gray-300 px-3 py-1 rounded-full text-xs font-semibold inline-block">
                            Putra
                        </p>
                        <p class="text-red-800 px-3 py-1 text-xs italic">Sisa 3 kamar</p>
                    </div>

                    <h3 class="text-xl font-bold text-gray-900 mb-2">
                        Kost Bahagia
                    </h3>

                    <div class="flex items-start text-gray-600 mb-4">
                        <span class="mr-2">📍</span>
                        <p class="text-sm">Jl. Gejayan</p>
                    </div>

                    <div class="flex flex-wrap gap-2 mb-5">
                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">WiFi</span>
                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">Parkir</span>
                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">Laundry</span>
                    </div>

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-gray-500">Mulai dari</p>
                            <h4 class="text-2xl font-bold text-green-600">
                                Rp 850K
                            </h4>
                        </div>

                        <button
                            class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700 transition duration-200 font-semibold">
                            Detail
                        </button>

                    </div>

                </div>

            </div>

        </div>

        <p class="text-center text-gray-500 mt-8">
            Tidak menemukan kost yang sesuai? <a href="#" class="text-green-600 hover:underline">Hubungi kami</a>
        </p>

    </section>

@endsection
