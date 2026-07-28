@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')

    <!-- HERO -->
    <section class="mb-16">

        <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-3xl px-6 py-14 md:px-12 md:py-20 text-white">

            <div class="max-w-3xl">

                <span class="bg-white/20 px-4 py-2 rounded-full text-sm font-semibold">
                    🏠 Tentang KosKita
                </span>

                <h1 class="text-4xl md:text-5xl font-bold leading-tight mt-6 mb-6">
                    Membantu Menemukan Kost
                    dengan Cara yang Lebih Mudah
                </h1>

                <p class="text-lg text-green-100 leading-relaxed">
                    KosKita adalah platform pencari kost yang membantu mahasiswa,
                    pekerja, dan perantau menemukan tempat tinggal yang nyaman,
                    aman, dan sesuai kebutuhan secara cepat dan praktis.
                </p>

            </div>

        </div>

    </section>

    <!-- ABOUT -->
    <section class="mb-20">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">

            <!-- IMAGE -->
            <div>
                <img src="https://events.rumah123.com/news-content/img/2022/01/20115617/Kos-kosan-Minimalis-yang-Asri.jpg"
                    class="w-full rounded-3xl shadow-xl object-cover">
            </div>

            <!-- CONTENT -->
            <div>

                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                    ✨ Siapa Kami
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-6 mb-6">
                    Solusi Pencarian Kost Modern
                </h2>

                <p class="text-gray-600 leading-relaxed mb-5">
                    KosKita hadir sebagai solusi digital untuk mempermudah proses
                    pencarian kost yang sering kali memakan waktu dan membingungkan.
                </p>

                <p class="text-gray-600 leading-relaxed mb-5">
                    Dengan fitur pencarian yang sederhana, informasi yang transparan,
                    serta tampilan yang mudah digunakan, pengguna dapat menemukan
                    kost sesuai lokasi, harga, dan fasilitas dengan lebih efisien.
                </p>

                <p class="text-gray-600 leading-relaxed">
                    Kami juga membantu pemilik kost memasarkan properti mereka
                    kepada lebih banyak calon penyewa melalui platform digital.
                </p>

            </div>

        </div>

    </section>

    <!-- VISI MISI -->
    <section class="mb-20">

        <div class="text-center mb-12">

            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Visi & Misi
            </h2>

            <p class="text-lg text-gray-600">
                Tujuan utama yang menjadi dasar pengembangan KosKita
            </p>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <!-- VISI -->
            <div class="bg-white rounded-3xl shadow-md p-8">

                <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center text-3xl mb-6">
                    🌍
                </div>

                <h3 class="text-2xl font-bold text-gray-900 mb-4">
                    Visi
                </h3>

                <p class="text-gray-600 leading-relaxed">
                    Menjadi platform pencarian kost terpercaya yang membantu
                    pengguna menemukan hunian dengan mudah, cepat, aman,
                    dan transparan di berbagai kota di Indonesia.
                </p>

            </div>

            <!-- MISI -->
            <div class="bg-white rounded-3xl shadow-md p-8">

                <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center text-3xl mb-6">
                    🚀
                </div>

                <h3 class="text-2xl font-bold text-gray-900 mb-4">
                    Misi
                </h3>

                <ul class="space-y-4 text-gray-600">

                    <li class="flex items-start gap-3">
                        <span class="text-green-600 mt-1">✔</span>
                        Menyediakan informasi kost yang lengkap dan akurat
                    </li>

                    <li class="flex items-start gap-3">
                        <span class="text-green-600 mt-1">✔</span>
                        Mempermudah proses pencarian dan pemesanan kost
                    </li>

                    <li class="flex items-start gap-3">
                        <span class="text-green-600 mt-1">✔</span>
                        Memberikan pengalaman pengguna yang nyaman dan sederhana
                    </li>

                    <li class="flex items-start gap-3">
                        <span class="text-green-600 mt-1">✔</span>
                        Membantu pemilik kost menjangkau lebih banyak penyewa
                    </li>

                </ul>

            </div>

        </div>

    </section>

    <!-- KEUNGGULAN -->
    <section class="mb-20">

        <div class="text-center mb-12">

            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Kenapa Memilih KosKita?
            </h2>

            <p class="text-lg text-gray-600">
                Keunggulan yang membuat pencarian kost jadi lebih mudah
            </p>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- ITEM -->
            <div class="bg-white rounded-3xl shadow-md p-6 text-center">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-green-100 flex items-center justify-center text-3xl mb-5">
                    🔍
                </div>

                <h3 class="font-bold text-xl text-gray-900 mb-3">
                    Smart Search
                </h3>

                <p class="text-gray-600 text-sm leading-relaxed">
                    Cari kost berdasarkan lokasi, harga, dan fasilitas.
                </p>

            </div>

            <!-- ITEM -->
            <div class="bg-white rounded-3xl shadow-md p-6 text-center">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-green-100 flex items-center justify-center text-3xl mb-5">
                    💰
                </div>

                <h3 class="font-bold text-xl text-gray-900 mb-3">
                    Harga Transparan
                </h3>

                <p class="text-gray-600 text-sm leading-relaxed">
                    Informasi harga jelas tanpa biaya tersembunyi.
                </p>

            </div>

            <!-- ITEM -->
            <div class="bg-white rounded-3xl shadow-md p-6 text-center">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-green-100 flex items-center justify-center text-3xl mb-5">
                    ✅
                </div>

                <h3 class="font-bold text-xl text-gray-900 mb-3">
                    Terpercaya
                </h3>

                <p class="text-gray-600 text-sm leading-relaxed">
                    Data kost diverifikasi untuk meningkatkan keamanan pengguna.
                </p>

            </div>

            <!-- ITEM -->
            <div class="bg-white rounded-3xl shadow-md p-6 text-center">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-green-100 flex items-center justify-center text-3xl mb-5">
                    📱
                </div>

                <h3 class="font-bold text-xl text-gray-900 mb-3">
                    User Friendly
                </h3>

                <p class="text-gray-600 text-sm leading-relaxed">
                    Tampilan sederhana dan nyaman digunakan di berbagai device.
                </p>

            </div>

        </div>

    </section>

    <!-- TARGET USER -->
    <section class="mb-20">

        <div class="bg-white rounded-3xl shadow-md p-8 md:p-12">

            <div class="text-center mb-12">

                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Siapa Pengguna KosKita?
                </h2>

                <p class="text-lg text-gray-600">
                    KosKita dirancang untuk berbagai kebutuhan hunian
                </p>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-gray-50 rounded-2xl p-6">
                    <div class="text-4xl mb-4">🎓</div>

                    <h3 class="font-bold text-lg text-gray-900 mb-3">
                        Mahasiswa
                    </h3>

                    <p class="text-gray-600 text-sm">
                        Mencari kost dekat kampus dengan harga terjangkau.
                    </p>
                </div>

                <div class="bg-gray-50 rounded-2xl p-6">
                    <div class="text-4xl mb-4">💼</div>

                    <h3 class="font-bold text-lg text-gray-900 mb-3">
                        Pekerja
                    </h3>

                    <p class="text-gray-600 text-sm">
                        Membutuhkan hunian nyaman dan strategis dekat tempat kerja.
                    </p>
                </div>

                <div class="bg-gray-50 rounded-2xl p-6">
                    <div class="text-4xl mb-4">🏠</div>

                    <h3 class="font-bold text-lg text-gray-900 mb-3">
                        Pemilik Kost
                    </h3>

                    <p class="text-gray-600 text-sm">
                        Memasarkan kost secara digital kepada lebih banyak penyewa.
                    </p>
                </div>

                <div class="bg-gray-50 rounded-2xl p-6">
                    <div class="text-4xl mb-4">🧳</div>

                    <h3 class="font-bold text-lg text-gray-900 mb-3">
                        Perantau
                    </h3>

                    <p class="text-gray-600 text-sm">
                        Mencari tempat tinggal sementara dengan cepat dan praktis.
                    </p>
                </div>

            </div>

        </div>

    </section>

@endsection
