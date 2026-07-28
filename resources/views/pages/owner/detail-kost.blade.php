@extends('layouts.owner')

@section('title', $kost->nama_kost)

@section('content')

    <div class="min-h-screen bg-gray-100 py-10">

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- HEADER -->
            <div class="mb-8">
                <a href="{{ route('owner.home') }}"
                    class="text-green-600 hover:text-green-700 font-semibold mb-4 inline-block">
                    ← Kembali ke Dashboard
                </a>
            </div>

            <!-- DETAIL KOST -->
            <div class="bg-white rounded-3xl shadow-lg overflow-hidden">

                <!-- FOTO -->
                <div class="h-96 overflow-hidden">
                    <img src="{{ asset('storage/' . $kost->thumbnail) }}" alt="Foto Kost {{ $kost->nama_kost }}"
                        class="w-full h-full object-cover">
                </div>

                <!-- CONTENT -->
                <div class="p-8 md:p-10">

                    <!-- JUDUL DAN STATUS -->
                    <div class="flex items-start justify-between mb-6">
                        <div>
                            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-2">
                                {{ $kost->nama_kost }}
                            </h1>
                            <p class="text-xl text-green-600 font-semibold">
                                Rp {{ number_format($kost->harga, 0, ',', '.') }} / Bulan
                            </p>
                        </div>
                        <span class="bg-green-600 text-white px-4 py-2 rounded-full font-semibold">
                            {{ ucfirst($kost->status) }}
                        </span>
                    </div>

                    <!-- LOKASI -->
                    <div class="mb-8">
                        <p class="text-gray-600 flex items-start gap-2">
                            <span class="text-2xl">📍</span>
                            <span class="leading-relaxed">{{ $kost->alamat }}</span>
                        </p>
                    </div>

                    <!-- JENIS KOST -->
                    <div class="mb-8 pb-8 border-b">
                        <p class="text-sm text-gray-500 mb-2">JENIS KOST</p>
                        <p class="text-lg font-semibold text-gray-900 capitalize">
                            {{ $kost->jenis_kost }}
                        </p>
                    </div>

                    <!-- KAMAR STATS -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 pb-8 border-b">

                        <div class="bg-blue-50 rounded-2xl p-6">
                            <p class="text-sm text-blue-600 font-semibold mb-2">Total Kamar</p>
                            <h3 class="text-4xl font-bold text-blue-700">{{ $kost->total_kamar }}</h3>
                        </div>

                        <div class="bg-green-50 rounded-2xl p-6">
                            <p class="text-sm text-green-600 font-semibold mb-2">Kamar Terisi</p>
                            <h3 class="text-4xl font-bold text-green-700">{{ $kost->kamar_terisi }}</h3>
                        </div>

                        <div class="bg-yellow-50 rounded-2xl p-6">
                            <p class="text-sm text-yellow-600 font-semibold mb-2">Kamar Kosong</p>
                            <h3 class="text-4xl font-bold text-yellow-700">
                                {{ $kost->total_kamar - $kost->kamar_terisi }}
                            </h3>
                        </div>

                    </div>

                    <!-- FASILITAS -->
                    <div class="mb-8 pb-8 border-b">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">
                            Fasilitas
                        </h2>

                        @if ($kost->fasilitas->count() > 0)
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                                @foreach ($kost->fasilitas as $fasilitas)
                                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-lg font-medium text-center">
                                        {{ $fasilitas->name }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-400 italic">Belum ada fasilitas yang dipilih</p>
                        @endif
                    </div>

                    <!-- DESKRIPSI -->
                    <div class="mb-8 pb-8 border-b">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">
                            Deskripsi
                        </h2>

                        <p class="text-gray-600 leading-relaxed">
                            {{ $kost->deskripsi }}
                        </p>
                    </div>

                    <!-- INFO -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">

                        <div class="bg-gray-50 rounded-2xl p-4">
                            <p class="text-sm text-gray-600 mb-1">Dibuat Tanggal</p>
                            <p class="font-semibold text-gray-900">
                                {{ $kost->created_at->format('d M Y H:i') }}
                            </p>
                        </div>

                        <div class="bg-gray-50 rounded-2xl p-4">
                            <p class="text-sm text-gray-600 mb-1">Terakhir Diubah</p>
                            <p class="font-semibold text-gray-900">
                                {{ $kost->updated_at->format('d M Y H:i') }}
                            </p>
                        </div>

                    </div>

                    <!-- ACTION BUTTONS -->
                    <div class="flex flex-col md:flex-row gap-4">

                        <a href="{{ route('kost.rooms', $kost->id) }}"
                            class="flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl font-semibold transition duration-200">
                            🛏️ Kelola Kamar
                        </a>

                        <a href="{{ route('kost.edit', $kost->id) }}"
                            class="flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-2xl font-semibold transition duration-200">
                            ✏️ Edit Kost
                        </a>

                        <form action="{{ route('kost.destroy', $kost->id) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus kost ini? Data tidak bisa dikembalikan.')"
                            class="flex-1">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="w-full bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-2xl font-semibold transition duration-200">
                                🗑️ Hapus Kost
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
