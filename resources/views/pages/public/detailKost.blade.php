@extends('layouts.app')

@section('title', $kost->nama_kost)

@section('content')

    <!-- DETAIL KOST -->
    <section class="mb-16">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- LEFT CONTENT -->
            <div class="lg:col-span-2">

                <!-- IMAGE -->
                <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-6">
                    @if ($kost->thumbnail)
                        <img src="{{ asset('storage/' . $kost->thumbnail) }}" class="w-full h-[400px] object-cover">
                    @else
                        <div class="w-full h-[400px] bg-gray-200 flex items-center justify-center text-gray-500">
                            Tidak ada gambar
                        </div>
                    @endif
                </div>

                <!-- INFO -->
                <div class="bg-white rounded-2xl shadow-md p-6 mb-6">

                    <div class="flex flex-wrap items-center gap-3 mb-4">
                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                            {{ ucfirst($kost->jenis_kost) }}
                        </span>

                        <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-semibold">
                            {{ $kost->status === 'aktif' ? 'Tersedia' : 'Nonaktif' }}
                        </span>

                        <span class="text-red-600 text-sm italic">
                            {{ $kost->total_kamar - $kost->kamar_terisi > 0 ? 'Sisa ' . ($kost->total_kamar - $kost->kamar_terisi) . ' kamar' : 'Penuh' }}
                        </span>
                    </div>

                    <h1 class="text-3xl font-bold text-gray-900 mb-4">
                        {{ $kost->nama_kost }}
                    </h1>

                    <div class="flex items-start text-gray-600 mb-6">
                        <span class="mr-2 text-lg">📍</span>
                        <p>{{ $kost->alamat }}</p>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                        <div class="bg-gray-100 rounded-xl p-4 text-center">
                            <p class="text-sm text-gray-500 mb-1">Total Kamar</p>
                            <h3 class="font-bold text-gray-900">{{ $kost->total_kamar }}</h3>
                        </div>

                        <div class="bg-gray-100 rounded-xl p-4 text-center">
                            <p class="text-sm text-gray-500 mb-1">Kamar Terisi</p>
                            <h3 class="font-bold text-gray-900">{{ $kost->kamar_terisi }}</h3>
                        </div>

                        <div class="bg-gray-100 rounded-xl p-4 text-center">
                            <p class="text-sm text-gray-500 mb-1">Sisa Kamar</p>
                            <h3 class="font-bold text-gray-900">{{ max(0, $kost->total_kamar - $kost->kamar_terisi) }}</h3>
                        </div>

                        <div class="bg-gray-100 rounded-xl p-4 text-center">
                            <p class="text-sm text-gray-500 mb-1">Harga</p>
                            <h3 class="font-bold text-gray-900">Rp {{ number_format($kost->harga, 0, ',', '.') }}</h3>
                        </div>
                    </div>

                    <!-- DESCRIPTION -->
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">
                            Deskripsi
                        </h2>

                        <p class="text-gray-600 leading-relaxed">
                            {{ $kost->deskripsi ?? 'Deskripsi belum tersedia.' }}
                        </p>
                    </div>

                    <!-- FACILITIES -->
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">
                            Fasilitas
                        </h2>

                        <div class="flex flex-wrap gap-3">
                            @forelse($kost->fasilitas as $facility)
                                <span class="bg-gray-100 px-4 py-2 rounded-lg">{{ $facility->name }}</span>
                            @empty
                                <p class="text-gray-500">Belum ada fasilitas yang ditambahkan.</p>
                            @endforelse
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
                        Rp {{ number_format($kost->harga, 0, ',', '.') }}
                        <span class="text-lg text-gray-500 font-medium">
                            /bulan
                        </span>
                    </h2>

                    <div class="space-y-4 mb-6">
                        <a href="{{ route('login') }}"
                            class="w-full block text-center bg-green-600 text-white py-3 rounded-xl hover:bg-green-700 transition duration-200 font-semibold">
                            Booking Sekarang
                        </a>

                        <a href="{{ route('login') }}"
                            class="w-full block text-center border border-green-600 text-green-600 py-3 rounded-xl hover:bg-green-50 transition duration-200 font-semibold">
                            Chat Pemilik
                        </a>
                    </div>

                    <div class="border-t pt-6">
                        <h3 class="font-bold text-gray-900 mb-4">
                            Informasi Pemilik
                        </h3>

                        <div class="flex items-center gap-4">
                            <div
                                class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center text-xl font-bold text-green-700">
                                {{ strtoupper(substr($kost->user->name ?? 'P', 0, 1)) }}
                            </div>

                            <div>
                                <h4 class="font-semibold text-gray-900">
                                    {{ $kost->user->name ?? 'Pemilik' }}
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
