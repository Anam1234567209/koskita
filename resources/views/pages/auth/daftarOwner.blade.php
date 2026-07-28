@extends('layouts.app')

@section('title', 'Daftar Kost')

@section('content')

    <div class="min-h-screen bg-gray-100 py-10">

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- HEADER -->
            <div class="text-center mb-8">

                <h1 class="text-4xl font-bold text-gray-800">
                    Daftarkan Kost Anda
                </h1>

                <p class="text-gray-500 mt-3">
                    Ajukan pendaftaran sebagai pemilik kost untuk mulai mengelola dan mempublikasikan kost Anda.
                </p>

            </div>

            <!-- CARD -->
            <div class="bg-white rounded-3xl shadow-lg p-8">

                <form action="{{ route('owner.request.store') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6">

                    @csrf

                    <!-- NAMA KOST -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Kost
                        </label>

                        <input type="text" name="nama_kost" placeholder="Contoh: Kost Putra Sejahtera"
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500"
                            required>

                    </div>

                    <!-- ALAMAT -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Alamat Lengkap
                        </label>

                        <textarea name="alamat" rows="4" placeholder="Masukkan alamat lengkap kost..."
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500"
                            required></textarea>

                    </div>

                    <!-- NOMOR WA -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nomor WhatsApp
                        </label>

                        <input type="text" name="nomor_wa" placeholder="08xxxxxxxxxx"
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500"
                            required>

                    </div>

                    <!-- FOTO KOST -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Foto Kost
                        </label>

                        <input type="file" name="foto_kost"
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-green-500"
                            required>

                        <p class="text-sm text-gray-400 mt-2">
                            Upload minimal 1 foto tampak depan kost.
                        </p>

                    </div>

                    <!-- INFORMASI -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-5">

                        <h3 class="font-semibold text-yellow-700 mb-2">
                            Informasi Verifikasi
                        </h3>

                        <p class="text-sm text-yellow-600 leading-relaxed">
                            Pengajuan Anda akan ditinjau oleh admin terlebih dahulu.
                            Setelah disetujui, akun Anda akan mendapatkan akses dashboard pemilik kost.
                        </p>

                    </div>

                    <!-- BUTTON -->
                    <div class="pt-2">

                        <button type="submit"
                            class="w-full bg-green-600 hover:bg-green-700 text-white py-4 rounded-xl font-semibold transition duration-200 shadow-md">

                            Ajukan Menjadi Pemilik Kost

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
