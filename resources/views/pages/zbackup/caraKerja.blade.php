@extends('layouts.app')

@section('title', 'Cara Kerja')

@section('content')

    <!-- HERO -->
    <section class="mb-12">
        <div
            class="bg-gradient-to-r from-green-600 to-green-700 rounded-3xl px-6 py-10 md:px-12 md:py-20 text-white text-center">

            <span class="bg-white/20 px-4 py-2 rounded-full text-sm font-semibold">
                🚀 Mudah & Cepat
            </span>

            <h1 class="text-4xl md:text-5xl font-bold mt-6 mb-4">
                Cara Kerja KostFinder
            </h1>

            <p class="text-green-100 text-lg max-w-2xl mx-auto leading-relaxed">
                Temukan kost impianmu hanya dalam beberapa langkah sederhana.
            </p>

        </div>
    </section>

    <!-- STEP SECTION -->
    <section class="mb-10">

        <div class="text-center mb-14">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Hanya 3 Langkah
            </h2>

            <p class="text-gray-600 text-lg">
                Praktis, cepat, dan tanpa ribet.
            </p>
        </div>

        <!-- MOBILE -->
        <div class="flex flex-col gap-6 lg:hidden">

            <!-- STEP -->
            <div class="bg-white rounded-2xl shadow-md p-6">

                <div class="flex items-start gap-4">

                    <div class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center text-2xl shrink-0">
                        🔍
                    </div>

                    <div>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                            Langkah 1
                        </span>

                        <h3 class="text-xl font-bold text-gray-900 mt-3 mb-2">
                            Cari Kost
                        </h3>

                        <p class="text-gray-600 leading-relaxed">
                            Gunakan fitur pencarian berdasarkan lokasi, harga, dan fasilitas.
                        </p>
                    </div>

                </div>

            </div>

            <!-- STEP -->
            <div class="bg-white rounded-2xl shadow-md p-6">

                <div class="flex items-start gap-4">

                    <div class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center text-2xl shrink-0">
                        🏠
                    </div>

                    <div>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                            Langkah 2
                        </span>

                        <h3 class="text-xl font-bold text-gray-900 mt-3 mb-2">
                            Lihat Detail
                        </h3>

                        <p class="text-gray-600 leading-relaxed">
                            Bandingkan fasilitas, harga, dan lokasi kost sesuai kebutuhanmu.
                        </p>
                    </div>

                </div>

            </div>

            <!-- STEP -->
            <div class="bg-white rounded-2xl shadow-md p-6">

                <div class="flex items-start gap-4">

                    <div class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center text-2xl shrink-0">
                        📞
                    </div>

                    <div>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                            Langkah 3
                        </span>

                        <h3 class="text-xl font-bold text-gray-900 mt-3 mb-2">
                            Hubungi Pemilik
                        </h3>

                        <p class="text-gray-600 leading-relaxed">
                            Hubungi pemilik kost secara langsung untuk booking atau survei lokasi.
                        </p>
                    </div>

                </div>

            </div>

        </div>

        <!-- DESKTOP -->
        <div class="hidden lg:grid lg:grid-cols-3 gap-8">

            <!-- CARD -->
            <div class="bg-white rounded-3xl shadow-md hover:shadow-xl transition duration-300 p-8 text-center">

                <div class="w-20 h-20 mx-auto rounded-3xl bg-green-100 flex items-center justify-center text-4xl mb-6">
                    🔍
                </div>

                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                    Langkah 1
                </span>

                <h3 class="text-2xl font-bold text-gray-900 mt-6 mb-4">
                    Cari Kost
                </h3>

                <p class="text-gray-600 leading-relaxed">
                    Cari kost berdasarkan lokasi, harga, dan fasilitas favoritmu.
                </p>

            </div>

            <!-- CARD -->
            <div class="bg-white rounded-3xl shadow-md hover:shadow-xl transition duration-300 p-8 text-center">

                <div class="w-20 h-20 mx-auto rounded-3xl bg-green-100 flex items-center justify-center text-4xl mb-6">
                    🏠
                </div>

                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                    Langkah 2
                </span>

                <h3 class="text-2xl font-bold text-gray-900 mt-6 mb-4">
                    Lihat Detail
                </h3>

                <p class="text-gray-600 leading-relaxed">
                    Lihat foto, fasilitas, harga, dan informasi lengkap kost.
                </p>

            </div>

            <!-- CARD -->
            <div class="bg-white rounded-3xl shadow-md hover:shadow-xl transition duration-300 p-8 text-center">

                <div class="w-20 h-20 mx-auto rounded-3xl bg-green-100 flex items-center justify-center text-4xl mb-6">
                    📞
                </div>

                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                    Langkah 3
                </span>

                <h3 class="text-2xl font-bold text-gray-900 mt-6 mb-4">
                    Hubungi Pemilik
                </h3>

                <p class="text-gray-600 leading-relaxed">
                    Langsung hubungi pemilik kost untuk booking atau survei.
                </p>

            </div>

        </div>

    </section>

    <!-- CTA -->
    <section class="mb-2">

        <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-3xl px-6 py-12 md:px-12 text-center text-white">

            <h2 class="text-3xl md:text-4xl font-bold mb-4">
                Siap Menemukan Kost?
            </h2>

            <p class="text-green-100 text-lg mb-8">
                Mulai cari kost terbaikmu sekarang juga.
            </p>

            <a href="#"
                class="inline-flex items-center justify-center bg-white text-green-600 px-8 py-4 rounded-2xl font-bold hover:bg-gray-100 transition duration-200">
                Cari Kost Sekarang
            </a>

        </div>

    </section>

@endsection
