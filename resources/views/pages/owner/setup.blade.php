@extends('layouts.owner')

@section('title', 'Setup Kost')

@section('content')

    <div class="min-h-screen bg-gray-100 py-10">

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- HEADER -->
            <div class="text-center mb-10">

                <div class="inline-flex items-center justify-center w-20 h-20 rounded-3xl bg-green-100 text-4xl mb-5">
                    🏠
                </div>

                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                    Lengkapi Data Kost Anda
                </h1>

                <p class="text-lg text-gray-500 max-w-2xl mx-auto leading-relaxed">
                    Sebelum mulai menggunakan dashboard owner, silakan lengkapi informasi kost terlebih dahulu.
                </p>

            </div>


            <!-- FORM CARD -->
            <div class="bg-white rounded-3xl shadow-lg p-8 md:p-10">

                <form action="{{ route('owner.setup.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">

                    @csrf

                    <!-- INFORMASI DASAR -->
                    <div>

                        <div class="mb-6">

                            <h2 class="text-2xl font-bold text-gray-900">
                                Informasi Dasar
                            </h2>

                            <p class="text-gray-500 mt-1">
                                Informasi utama mengenai kost Anda.
                            </p>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- NAMA KOST -->
                            <div class="md:col-span-2">

                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nama Kost
                                </label>

                                <input type="text" name="nama_kost" placeholder="Contoh: Kost Putri Melati"
                                    value="{{ $ownerRequest->nama_kost ?? '' }}"
                                    class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-green-500"
                                    required>

                            </div>

                            <!-- JENIS KOST -->
                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Jenis Kost
                                </label>

                                <select name="jenis_kost"
                                    class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-green-500"
                                    required>

                                    <option value="">Pilih Jenis Kost</option>
                                    <option value="putra">Putra</option>
                                    <option value="putri">Putri</option>
                                    <option value="campur">Campur</option>

                                </select>

                            </div>

                            <!-- HARGA -->
                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Harga per Bulan, Mulai dari..
                                </label>

                                <input type="number" name="harga" placeholder="Contoh: 750000"
                                    class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-green-500"
                                    required>

                            </div>

                        </div>

                    </div>


                    <!-- ALAMAT -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Alamat Lengkap
                        </label>

                        <textarea name="alamat" rows="4" placeholder="Masukkan alamat lengkap kost..."
                            class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-green-500"
                            required>{{ $ownerRequest->alamat }}</textarea>

                    </div>


                    <!-- DESKRIPSI -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Deskripsi Kost
                        </label>

                        <textarea name="deskripsi" rows="5" placeholder="Ceritakan fasilitas, suasana, dan keunggulan kost Anda..."
                            class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-green-500"
                            required>{{ $ownerRequest->deskripsi }}</textarea>

                    </div>


                    <!-- DATA KAMAR -->
                    <div>

                        <div class="mb-6">

                            <h2 class="text-2xl font-bold text-gray-900">
                                Data Kamar
                            </h2>

                            <p class="text-gray-500 mt-1">
                                Informasi jumlah kamar kost.
                            </p>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- TOTAL KAMAR -->
                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Total Kamar
                                </label>

                                <input type="number" name="total_kamar" placeholder="Contoh: 20"
                                    class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-green-500"
                                    required>

                            </div>

                            <!-- KAMAR TERISI -->
                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Kamar Terisi
                                </label>

                                <input type="number" name="kamar_terisi" placeholder="Contoh: 12"
                                    class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-green-500"
                                    required>

                            </div>

                            <div class="md:col-span-2">

                                <label class="block text-sm font-semibold text-gray-700 mb-4">
                                    Fasilitas Kost
                                </label>

                                @php
                                    $grouped = $fasilitas->groupBy('category');
                                @endphp

                                <div class="space-y-6">
                                    @forelse ($grouped as $category => $facilities)
                                        <div>
                                            <h3 class="text-lg font-bold text-gray-900 mb-3">{{ $category }}</h3>
                                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                                                @foreach ($facilities as $facility)
                                                    <label
                                                        class="flex items-center gap-3 border border-gray-200 rounded-xl px-3 py-2 hover:border-green-500 hover:bg-green-50 cursor-pointer transition">

                                                        <input type="checkbox" name="facilities[]"
                                                            value="{{ $facility->id }}"
                                                            class="w-4 h-4 text-green-600 rounded focus:ring-2 focus:ring-green-500"
                                                            {{ in_array($facility->id, old('facilities', [])) ? 'checked' : '' }}>

                                                        <span class="text-gray-700 font-medium text-sm">
                                                            {{ $facility->name }}
                                                        </span>

                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-gray-400 italic">
                                            Belum ada fasilitas yang tersedia
                                        </p>
                                    @endforelse
                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- FOTO -->
                    <div>

                        <div class="mb-6">

                            <h2 class="text-2xl font-bold text-gray-900">
                                Foto Kost
                            </h2>

                            <p class="text-gray-500 mt-1">
                                Upload foto utama kost Anda.
                            </p>

                        </div>

                        <div
                            class="border-2 border-dashed border-gray-300 rounded-3xl p-8 text-center hover:border-green-500 transition duration-200">

                            <div class="text-5xl mb-4">
                                📷
                            </div>

                            <p class="text-gray-600 mb-4">
                                Upload foto tampak depan atau interior kost
                            </p>

                            <input type="file" name="thumbnail"
                                class="block w-full text-sm text-gray-500
                                file:mr-4 file:py-3 file:px-5
                                file:rounded-xl file:border-0
                                file:text-sm file:font-semibold
                                file:bg-green-100 file:text-green-700
                                hover:file:bg-green-200"
                                required>

                        </div>

                    </div>


                    <!-- INFO -->
                    <div class="bg-green-50 border border-green-200 rounded-3xl p-6">

                        <div class="flex items-start gap-4">

                            <div class="text-3xl">
                                ✨
                            </div>

                            <div>

                                <h3 class="font-bold text-green-700 mb-2">
                                    Hampir Selesai
                                </h3>

                                <p class="text-green-600 leading-relaxed">
                                    Setelah data kost disimpan, Anda akan langsung mendapatkan akses penuh ke dashboard
                                    owner KostKita.
                                </p>

                            </div>

                        </div>

                    </div>


                    <!-- BUTTON -->
                    <div class="pt-4">

                        <button type="submit"
                            class="w-full bg-green-600 hover:bg-green-700 text-white py-5 rounded-2xl font-bold text-lg transition duration-200 shadow-lg">

                            Simpan & Masuk Dashboard Owner

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
