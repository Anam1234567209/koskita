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

            <form action="{{ route('cari-kost') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" name="query" value="{{ request('query') }}" placeholder="Cari lokasi..."
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500">

                <select name="price"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option value="">Harga Maks</option>
                    <option value="500000" {{ request('price') === '500000' ? 'selected' : '' }}>Rp 500.000</option>
                    <option value="1000000" {{ request('price') === '1000000' ? 'selected' : '' }}>Rp 1.000.000</option>
                    <option value="2000000" {{ request('price') === '2000000' ? 'selected' : '' }}>Rp 2.000.000</option>
                    <option value="3000000" {{ request('price') === '3000000' ? 'selected' : '' }}>Rp 3.000.000+</option>
                </select>

                <select name="facility"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option value="">Fasilitas</option>
                    @foreach ($facilities as $facility)
                        <option value="{{ $facility->name }}"
                            {{ request('facility') === $facility->name ? 'selected' : '' }}>{{ $facility->name }}</option>
                    @endforeach
                </select>

                <button type="submit"
                    class="bg-green-600 text-white rounded-xl py-3 hover:bg-green-700 transition duration-200 font-semibold">
                    Cari Kost
                </button>
            </form>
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

            <form action="{{ route('cari-kost') }}" method="GET" class="w-full md:w-auto">
                <div class="flex items-center gap-3">
                    <input type="hidden" name="query" value="{{ request('query') }}">
                    <input type="hidden" name="price" value="{{ request('price') }}">
                    <input type="hidden" name="facility" value="{{ request('facility') }}">
                    <select name="sort"
                        class="w-full md:w-auto px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 bg-white">
                        <option value="">Urutkan</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga Terendah
                        </option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi
                        </option>
                        <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Paling Populer
                        </option>
                    </select>
                    <button type="submit"
                        class="bg-green-600 text-white px-5 py-3 rounded-xl hover:bg-green-700 transition duration-200 font-semibold">
                        Terapkan
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- CARD GRID -->
    <section class="mb-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @forelse($kosts as $kost)
                @php
                    $remaining = max(0, $kost->total_kamar - $kost->kamar_terisi);
                @endphp
                <a href="{{ route('detail-kost', $kost->id) }}"
                    class="bg-white rounded-2xl shadow-md overflow-hidden block hover:shadow-lg transition duration-200">
                    <div class="relative h-52 overflow-hidden">
                        @if ($kost->thumbnail)
                            <img src="{{ asset('storage/' . $kost->thumbnail) }}"
                                class="w-full h-full object-cover transition duration-300 hover:scale-105">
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
            @empty
                <div class="bg-white rounded-2xl shadow-md p-10 text-center col-span-1">
                    <p class="text-gray-600">Belum ada kost yang tersedia atau tidak ada hasil pencarian.</p>
                </div>
            @endforelse
        </div>
    </section>

@endsection
