@extends('layouts.owner')

@section('title', 'Dashboard Owner')

@section('content')

    <!-- HERO SECTION -->
    <section class="mb-12">

        <div
            class="bg-gradient-to-r from-green-600 to-green-700 rounded-3xl p-8 md:p-10 overflow-hidden relative text-white">

            <!-- DECOR -->
            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -translate-y-20 translate-x-20">
            </div>

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">

                <!-- LEFT -->
                <div>

                    <span
                        class="inline-block bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full text-sm font-semibold mb-5">
                        🏠 Dashboard Owner
                    </span>

                    <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-5">
                        Selamat Datang,
                        {{ Auth::user()->name }}
                    </h1>

                    <p class="text-lg text-green-100">
                        Kelola kost, lihat data penyewa, dan pantau performa kostmu dengan mudah.
                    </p>

                </div>

                <!-- STATS -->
                <div class="grid grid-cols-2 gap-4">

                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5">
                        <p class="text-sm text-green-100 mb-2">
                            Total Kamar
                        </p>

                        <h2 class="text-3xl font-bold">
                            {{ $kosts->sum('total_kamar') }}
                        </h2>
                    </div>

                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5">
                        <p class="text-sm text-green-100 mb-2">
                            Kamar Terisi
                        </p>

                        <h2 class="text-3xl font-bold">
                            {{ $kosts->sum('kamar_terisi') }}
                        </h2>
                    </div>

                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5">
                        <p class="text-sm text-green-100 mb-2">
                            Kamar Kosong
                        </p>

                        <h2 class="text-3xl font-bold">
                            {{ $kosts->sum('total_kamar') - $kosts->sum('kamar_terisi') }}
                        </h2>
                    </div>

                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5">
                        <p class="text-sm text-green-100 mb-2">
                            Total Pengunjung
                        </p>

                        <h2 class="text-3xl font-bold">
                            245
                        </h2>
                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- MENU SECTION -->
    <section class="mb-12">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- CARD: KELOLA KOST -->
            <a href="{{ route('kost.create') }}"
                class="bg-white rounded-3xl p-6 shadow-md hover:shadow-lg transition duration-300 border border-gray-100 group">

                <div
                    class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center text-2xl mb-5 group-hover:scale-105 transition duration-200">
                    🏠
                </div>

                <h3 class="text-xl font-bold text-gray-900 mb-2">
                    Tambah Kost
                </h3>

                <p class="text-gray-500 text-sm">
                    Tambahkan kost baru untuk dikelola.
                </p>

            </a>

            <!-- CARD -->
            <a href="#"
                class="bg-white rounded-3xl p-6 shadow-md hover:shadow-lg transition duration-300 border border-gray-100 group">

                <div
                    class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-2xl mb-5 group-hover:scale-105 transition duration-200">
                    🛏️
                </div>

                <h3 class="text-xl font-bold text-gray-900 mb-2">
                    Data Kamar
                </h3>

                <p class="text-gray-500 text-sm">
                    Atur jumlah kamar dan status ketersediaan kamar.
                </p>

            </a>

            <!-- CARD -->
            <a href="#"
                class="bg-white rounded-3xl p-6 shadow-md hover:shadow-lg transition duration-300 border border-gray-100 group">

                <div
                    class="w-14 h-14 rounded-2xl bg-yellow-100 flex items-center justify-center text-2xl mb-5 group-hover:scale-105 transition duration-200">
                    📅
                </div>

                <h3 class="text-xl font-bold text-gray-900 mb-2">
                    Booking Masuk
                </h3>

                <p class="text-gray-500 text-sm">
                    Lihat dan kelola permintaan booking dari penyewa.
                </p>

            </a>

            <!-- CARD -->
            <a href="#"
                class="bg-white rounded-3xl p-6 shadow-md hover:shadow-lg transition duration-300 border border-gray-100 group">

                <div
                    class="w-14 h-14 rounded-2xl bg-red-100 flex items-center justify-center text-2xl mb-5 group-hover:scale-105 transition duration-200">
                    📊
                </div>

                <h3 class="text-xl font-bold text-gray-900 mb-2">
                    Statistik
                </h3>

                <p class="text-gray-500 text-sm">
                    Pantau performa dan jumlah pengunjung kostmu.
                </p>

            </a>

        </div>

    </section>


    <!-- KOST LIST -->
    <section class="mb-12">

        <div class="flex items-center justify-between mb-6">

            <div>

                <h2 class="text-2xl font-bold text-gray-900">
                    Kost Saya
                </h2>

                <p class="text-gray-500 mt-1">
                    Daftar kost yang kamu kelola.
                </p>

            </div>

            <a href="{{ route('kost.create') }}"
                class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl font-semibold transition duration-200">
                + Tambah Kost
            </a>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <!-- CARD -->
            @foreach ($kosts as $kost)
                <div
                    class="bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-lg transition duration-300 border border-gray-100">

                    <!-- IMAGE -->
                    <div class="relative h-56 overflow-hidden">

                        <img src="{{ asset('storage/' . $kost->thumbnail) }}" alt="Foto Kost {{ $kost->nama_kost }}"
                            class="w-full h-full object-cover">

                        <span
                            class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-xs font-semibold">
                            Aktif
                        </span>

                    </div>

                    <!-- CONTENT -->
                    <div class="p-6">

                        <h3 class="text-xl font-bold text-gray-900 mb-2">
                            {{ $kost->nama_kost }}
                        </h3>

                        <div class="flex items-start text-gray-600 mb-4">
                            <span class="mr-2">📍</span>
                            <p class="text-sm">
                                {{ $kost->alamat }}
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-2 mb-5">

                            @if ($kost->fasilitas->isEmpty())
                                <span class="text-gray-400 text-sm italic">
                                    Belum ada fasilitas dipilih
                                </span>
                            @else
                                @foreach ($kost->fasilitas->take(3) as $fasilitas)
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-lg text-sm font-medium">
                                        {{ $fasilitas->name }}
                                    </span>
                                @endforeach

                                @if ($kost->fasilitas->count() > 3)
                                    <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-lg text-sm font-medium">
                                        +{{ $kost->fasilitas->count() - 3 }} lainnya
                                    </span>
                                @endif
                            @endif

                        </div>

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-sm text-gray-500">
                                    Harga Mulai
                                </p>

                                <h4 class="text-2xl font-bold text-green-600">
                                    Rp {{ number_format($kost->harga, 0, ',', '.') }}
                                </h4>

                            </div>

                            <a href="{{ route('kost.show', $kost->id) }}"
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl transition duration-200 font-semibold">
                                Kelola
                            </a>

                        </div>

                    </div>

                </div>
            @endforeach

        </div>

    </section>

@endsection
