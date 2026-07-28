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
                <form action="{{ route('cari-kost') }}" method="GET"
                    class="bg-white shadow-lg rounded-xl p-4 md:p-6 space-y-4">
                    <div class="space-y-4 md:space-y-0 md:grid md:grid-cols-4 md:gap-3">
                        <input type="text" name="query" value="{{ request('query') }}" placeholder="Cari lokasi..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">

                        <select name="price"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">Harga maks</option>
                            <option value="500000" {{ request('price') === '500000' ? 'selected' : '' }}>Rp 500.000</option>
                            <option value="1000000" {{ request('price') === '1000000' ? 'selected' : '' }}>Rp 1.000.000
                            </option>
                            <option value="2000000" {{ request('price') === '2000000' ? 'selected' : '' }}>Rp 2.000.000
                            </option>
                            <option value="3000000" {{ request('price') === '3000000' ? 'selected' : '' }}>Rp 3.000.000+
                            </option>
                        </select>

                        <select name="facility"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">Fasilitas</option>
                            @foreach ($facilities as $facility)
                                <option value="{{ $facility->name }}"
                                    {{ request('facility') === $facility->name ? 'selected' : '' }}>{{ $facility->name }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit"
                            class="w-full bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition duration-200 font-semibold">
                            Cari Kost
                        </button>
                    </div>
                </form>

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
                <img src="{{ asset('assets/logo.png') }}" class="w-full rounded-xl">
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

        <div class="overflow-x-auto pb-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($recommendedKosts as $kost)
                    @php
                        $remaining = max(0, $kost->total_kamar - $kost->kamar_terisi);
                    @endphp
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <a href="{{ route('detail-kost', $kost->id) }}" class="block group">
                            <div class="relative h-52 overflow-hidden">
                                @if ($kost->thumbnail)
                                    <img src="{{ asset('storage/' . $kost->thumbnail) }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @else
                                    <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-500">
                                        Tidak ada gambar
                                    </div>
                                @endif

                                <span
                                    class="absolute top-2 left-4 text-white rounded-full text-xl flex items-center justify-center shadow-md transition duration-200">
                                    ♡
                                </span>
                                <span
                                    class="absolute top-3 right-3 bg-green-600 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    {{ $kost->status === 'aktif' ? 'Populer' : 'Nonaktif' }}
                                </span>
                            </div>

                            <div class="p-5">
                                <div class="flex items-start text-gray-600 mb-2">
                                    <p
                                        class="text-gray-600 border border-gray-300 px-3 py-1 rounded-full text-xs font-semibold inline-block">
                                        {{ ucfirst($kost->jenis_kost) }}
                                    </p>
                                    <p class="text-red-800 px-3 py-1 text-xs italic">
                                        {{ $remaining > 0 ? "Sisa $remaining kamar" : 'Penuh' }}
                                    </p>
                                </div>

                                <h3 class="text-xl font-bold text-gray-900 mb-2">
                                    {{ $kost->nama_kost }}
                                </h3>

                                <div class="flex items-start text-gray-600 mb-4">
                                    <span class="mr-2">📍</span>
                                    <p class="text-sm">{{ $kost->alamat }}</p>
                                </div>

                                <div class="flex flex-wrap gap-2 mb-5">
                                    @foreach ($kost->fasilitas->take(3) as $facility)
                                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">{{ $facility->name }}</span>
                                    @endforeach

                                    @if ($kost->fasilitas->count() > 3)
                                        <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm">
                                            +{{ $kost->fasilitas->count() - 3 }} lainnya
                                        </span>
                                    @endif
                                </div>

                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-500">Mulai dari</p>
                                        <h4 class="text-2xl font-bold text-green-600">
                                            Rp {{ number_format($kost->harga, 0, ',', '.') }}
                                        </h4>
                                    </div>

                                    <span
                                        class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700 transition duration-200 font-semibold">
                                        Detail
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="bg-white rounded-xl shadow-md p-8 text-center col-span-4">
                        <p class="text-gray-600">Belum ada kost yang tersedia saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </section>

@endsection
