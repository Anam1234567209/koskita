@extends('layouts.owner')

@section('title', 'Edit Kost')

@section('content')

    <div class="min-h-screen bg-gray-100 py-10">

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- HEADER -->
            <div class="mb-8">
                <a href="{{ route('owner.home') }}"
                    class="text-green-600 hover:text-green-700 font-semibold mb-4 inline-block">
                    ← Kembali ke Dashboard
                </a>

                <div class="mt-4">
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-2">
                        Edit Kost
                    </h1>
                    <p class="text-lg text-gray-500">
                        {{ $kost->nama_kost }}
                    </p>
                </div>
            </div>

            <!-- FORM CARD -->
            <div class="bg-white rounded-3xl shadow-lg p-8 md:p-10">

                <form action="{{ route('kost.update', $kost->id) }}" method="POST" enctype="multipart/form-data"
                    class="space-y-8">

                    @csrf
                    @method('PUT')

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
                                    Nama Kost <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="nama_kost" placeholder="Contoh: Kost Putri Melati"
                                    value="{{ old('nama_kost', $kost->nama_kost) }}"
                                    class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-green-500 @error('nama_kost') border-red-500 @enderror"
                                    required>
                                @error('nama_kost')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- JENIS KOST -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Jenis Kost <span class="text-red-500">*</span>
                                </label>
                                <select name="jenis_kost"
                                    class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-green-500 @error('jenis_kost') border-red-500 @enderror"
                                    required>
                                    <option value="">Pilih Jenis Kost</option>
                                    <option value="putra"
                                        {{ old('jenis_kost', $kost->jenis_kost) == 'putra' ? 'selected' : '' }}>Putra
                                    </option>
                                    <option value="putri"
                                        {{ old('jenis_kost', $kost->jenis_kost) == 'putri' ? 'selected' : '' }}>Putri
                                    </option>
                                    <option value="campur"
                                        {{ old('jenis_kost', $kost->jenis_kost) == 'campur' ? 'selected' : '' }}>Campur
                                    </option>
                                </select>
                                @error('jenis_kost')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- HARGA -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Harga per Bulan, Mulai dari.. <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="harga" placeholder="Contoh: 750000"
                                    value="{{ old('harga', $kost->harga) }}"
                                    class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-green-500 @error('harga') border-red-500 @enderror"
                                    required>
                                @error('harga')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    <!-- ALAMAT -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Alamat Lengkap <span class="text-red-500">*</span>
                        </label>
                        <textarea name="alamat" rows="4" placeholder="Masukkan alamat lengkap kost..."
                            class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-green-500 @error('alamat') border-red-500 @enderror"
                            required>{{ old('alamat', $kost->alamat) }}</textarea>
                        @error('alamat')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- DESKRIPSI -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Deskripsi Kost <span class="text-red-500">*</span>
                        </label>
                        <textarea name="deskripsi" rows="5" placeholder="Ceritakan fasilitas, suasana, dan keunggulan kost Anda..."
                            class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-green-500 @error('deskripsi') border-red-500 @enderror"
                            required>{{ old('deskripsi', $kost->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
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
                                    Total Kamar <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="total_kamar" placeholder="Contoh: 20"
                                    value="{{ old('total_kamar', $kost->total_kamar) }}"
                                    class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-green-500 @error('total_kamar') border-red-500 @enderror"
                                    required>
                                @error('total_kamar')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- KAMAR TERISI -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Kamar Terisi <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="kamar_terisi" placeholder="Contoh: 12"
                                    value="{{ old('kamar_terisi', $kost->kamar_terisi) }}"
                                    class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-green-500 @error('kamar_terisi') border-red-500 @enderror"
                                    required>
                                @error('kamar_terisi')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- FASILITAS KOST -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-4">
                                    Pilih Fasilitas Kost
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
                                                            {{ in_array($facility->id, $selected_fasilitas) ? 'checked' : '' }}>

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
                                Upload foto utama kost Anda (opsional, biarkan kosong untuk tetap menggunakan foto lama).
                            </p>
                        </div>

                        @if ($kost->thumbnail)
                            <div class="mb-6">
                                <p class="text-sm font-semibold text-gray-700 mb-2">Foto Saat Ini:</p>
                                <img src="{{ asset('storage/' . $kost->thumbnail) }}" alt="Foto Kost"
                                    class="w-full max-w-md h-auto rounded-2xl object-cover">
                            </div>
                        @endif

                        <div
                            class="border-2 border-dashed border-gray-300 rounded-3xl p-8 text-center hover:border-green-500 transition duration-200 @error('thumbnail') border-red-500 @enderror">

                            <div class="text-5xl mb-4">
                                📷
                            </div>

                            <p class="text-gray-600 mb-4">
                                Upload foto tampak depan atau interior kost
                            </p>

                            <input type="file" name="thumbnail" accept="image/*"
                                class="block w-full text-sm text-gray-500
                                file:mr-4 file:py-3 file:px-5
                                file:rounded-xl file:border-0
                                file:text-sm file:font-semibold
                                file:bg-green-100 file:text-green-700
                                hover:file:bg-green-200">

                            @error('thumbnail')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <!-- BUTTON -->
                    <div class="pt-4 flex gap-4">

                        <button type="submit"
                            class="flex-1 bg-green-600 hover:bg-green-700 text-white py-5 rounded-2xl font-bold text-lg transition duration-200 shadow-lg">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('owner.home') }}"
                            class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-5 rounded-2xl font-bold text-lg transition duration-200 shadow-lg text-center">
                            Batal
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
