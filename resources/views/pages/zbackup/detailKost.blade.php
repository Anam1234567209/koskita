@extends('layouts.app')

@section('title', 'Detail Kost')

@section('content')

    <!-- DETAIL KOST -->
    <section class="mb-16">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- LEFT CONTENT -->
            <div class="lg:col-span-2">

                <!-- IMAGE -->
                <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-6">
                    <img src="https://events.rumah123.com/news-content/img/2022/01/20115617/Kos-kosan-Minimalis-yang-Asri.jpg"
                        class="w-full h-[400px] object-cover">
                </div>

                <!-- INFO -->
                <div class="bg-white rounded-2xl shadow-md p-6 mb-6">

                    <div class="flex flex-wrap items-center gap-3 mb-4">

                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                            Putri
                        </span>

                        <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-semibold">
                            Premium
                        </span>

                        <span class="text-red-600 text-sm italic">
                            Sisa 1 kamar
                        </span>

                    </div>

                    <h1 class="text-3xl font-bold text-gray-900 mb-4">
                        Kost Putri Melati
                    </h1>

                    <div class="flex items-start text-gray-600 mb-6">
                        <span class="mr-2 text-lg">📍</span>
                        <p>Jl. Kaliurang No. 12, Sleman, Yogyakarta</p>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">

                        <div class="bg-gray-100 rounded-xl p-4 text-center">
                            <p class="text-sm text-gray-500 mb-1">Kamar</p>
                            <h3 class="font-bold text-gray-900">3x4 m</h3>
                        </div>

                        <div class="bg-gray-100 rounded-xl p-4 text-center">
                            <p class="text-sm text-gray-500 mb-1">Kamar Mandi</p>
                            <h3 class="font-bold text-gray-900">Dalam</h3>
                        </div>

                        <div class="bg-gray-100 rounded-xl p-4 text-center">
                            <p class="text-sm text-gray-500 mb-1">Listrik</p>
                            <h3 class="font-bold text-gray-900">Termasuk</h3>
                        </div>

                        <div class="bg-gray-100 rounded-xl p-4 text-center">
                            <p class="text-sm text-gray-500 mb-1">Parkir</p>
                            <h3 class="font-bold text-gray-900">Motor</h3>
                        </div>

                    </div>

                    <!-- DESCRIPTION -->
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">
                            Deskripsi
                        </h2>

                        <p class="text-gray-600 leading-relaxed">
                            Kost nyaman dan aman untuk mahasiswa maupun pekerja.
                            Lokasi strategis dekat kampus, minimarket, dan tempat makan.
                            Tersedia fasilitas lengkap seperti WiFi, kasur, lemari, meja belajar,
                            serta kamar mandi dalam.
                        </p>
                    </div>

                    <!-- FACILITIES -->
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">
                            Fasilitas
                        </h2>

                        <div class="flex flex-wrap gap-3">

                            <span class="bg-gray-100 px-4 py-2 rounded-lg">
                                WiFi
                            </span>

                            <span class="bg-gray-100 px-4 py-2 rounded-lg">
                                AC
                            </span>

                            <span class="bg-gray-100 px-4 py-2 rounded-lg">
                                Lemari
                            </span>

                            <span class="bg-gray-100 px-4 py-2 rounded-lg">
                                Kasur
                            </span>

                            <span class="bg-gray-100 px-4 py-2 rounded-lg">
                                Meja Belajar
                            </span>

                            <span class="bg-gray-100 px-4 py-2 rounded-lg">
                                Dapur Bersama
                            </span>

                            <span class="bg-gray-100 px-4 py-2 rounded-lg">
                                Laundry
                            </span>

                        </div>
                    </div>

                </div>

            </div>

            <!-- RIGHT SIDEBAR -->
            <div>

                <div class="bg-white rounded-2xl shadow-md p-6 sticky top-24">

                    <p class="text-gray-500 mb-1">
                        Harga mulai dari
                    </p>

                    <h2 class="text-4xl font-bold text-green-600 mb-6">
                        Rp 550K
                        <span class="text-lg text-gray-500 font-medium">
                            /bulan
                        </span>
                    </h2>

                    <div class="space-y-4 mb-6">

                        <button
                            class="w-full bg-green-600 text-white py-3 rounded-xl hover:bg-green-700 transition duration-200 font-semibold">
                            Booking Sekarang
                        </button>

                        <button
                            class="w-full border border-green-600 text-green-600 py-3 rounded-xl hover:bg-green-50 transition duration-200 font-semibold">
                            Chat Pemilik
                        </button>

                    </div>

                    <div class="border-t pt-6">

                        <h3 class="font-bold text-gray-900 mb-4">
                            Informasi Pemilik
                        </h3>

                        <div class="flex items-center gap-4">

                            <div
                                class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center text-xl font-bold text-green-700">
                                A
                            </div>

                            <div>
                                <h4 class="font-semibold text-gray-900">
                                    Andi Saputra
                                </h4>

                                <p class="text-sm text-gray-500">
                                    Pemilik Kost
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

@endsection
