@extends('layouts.app')

@section('title', 'Registrasi')

@section('content')

    <section class="min-h-screen flex items-center justify-center bg-gray-50 py-10 px-4">

        <div class="w-full max-w-6xl bg-white rounded-[32px] shadow-2xl overflow-hidden grid lg:grid-cols-2">

            <!-- LEFT SIDE -->
            <div class="hidden lg:flex flex-col justify-between bg-green-700 p-14 relative">

                <!-- ornament -->
                <div class="absolute top-0 right-0 w-72 h-72 bg-white/5 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-72 h-72 bg-black/10 rounded-full blur-3xl"></div>

                <!-- content -->
                <div class="relative z-10">

                    <span
                        class="inline-flex items-center gap-2 bg-white/10 border border-white/20 px-4 py-2 rounded-full text-sm font-medium">
                        🚀 Mulai Sekarang
                    </span>

                    <h1 class="text-5xl font-bold text-white leading-tight mt-8">
                        Bergabung
                        <br>
                        Bersama KosKita
                    </h1>

                    <p class="text-green-100 text-lg leading-relaxed mt-6 max-w-md">
                        Temukan kost terbaik dengan proses pencarian yang lebih mudah,
                        cepat, dan nyaman.
                    </p>

                </div>

                <!-- benefit -->
                <div class="space-y-4 relative z-10">

                    <div class="flex items-start gap-4 bg-white/10 backdrop-blur-md border border-white/10 rounded-2xl p-5">

                        <div
                            class="w-12 h-12 rounded-xl bg-white text-green-700 flex items-center justify-center text-xl shrink-0">
                            🔍
                        </div>

                        <div>
                            <h3 class="text-white font-semibold text-lg">
                                Pencarian Mudah
                            </h3>

                            <p class="text-green-100 text-sm mt-1">
                                Cari kost berdasarkan lokasi, fasilitas, dan budget.
                            </p>
                        </div>

                    </div>

                    <div class="flex items-start gap-4 bg-white/10 backdrop-blur-md border border-white/10 rounded-2xl p-5">

                        <div
                            class="w-12 h-12 rounded-xl bg-white text-green-700 flex items-center justify-center text-xl shrink-0">
                            🏠
                        </div>

                        <div>
                            <h3 class="text-white font-semibold text-lg">
                                Banyak Pilihan
                            </h3>

                            <p class="text-green-100 text-sm mt-1">
                                Temukan berbagai kost terbaik di berbagai kota.
                            </p>
                        </div>

                    </div>

                    <div class="flex items-start gap-4 bg-white/10 backdrop-blur-md border border-white/10 rounded-2xl p-5">

                        <div
                            class="w-12 h-12 rounded-xl bg-white text-green-700 flex items-center justify-center text-xl shrink-0">
                            ✅
                        </div>

                        <div>
                            <h3 class="text-white font-semibold text-lg">
                                Aman & Terpercaya
                            </h3>

                            <p class="text-green-100 text-sm mt-1">
                                Informasi kost diverifikasi dengan baik.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE -->
            <div class="p-8 md:p-12 lg:p-14 flex flex-col justify-center">

                <!-- mobile -->
                <div class="lg:hidden text-center mb-10">

                    <div class="w-20 h-20 mx-auto rounded-3xl bg-green-100 flex items-center justify-center text-4xl mb-5">
                        📝
                    </div>

                    <h1 class="text-3xl font-bold text-gray-900">
                        Registrasi
                    </h1>

                    <p class="text-gray-500 mt-2">
                        Buat akun baru KosKita
                    </p>

                </div>

                <!-- desktop -->
                <div class="hidden lg:block mb-10">

                    <span
                        class="inline-flex items-center gap-2 bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                        👋 Buat Akun
                    </span>

                    <h2 class="text-4xl font-bold text-gray-900 mt-6">
                        Daftar Sekarang
                    </h2>

                    <p class="text-gray-500 text-lg mt-3">
                        Lengkapi data berikut untuk membuat akun baru.
                    </p>

                </div>

                <!-- form -->
                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <!-- name -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Lengkap
                        </label>

                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap"
                            class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-500 focus:ring-4 focus:ring-green-100 outline-none transition">

                    </div>

                    <!-- email -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Email
                        </label>

                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email"
                            class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-500 focus:ring-4 focus:ring-green-100 outline-none transition">

                    </div>

                    <!-- password -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Password
                        </label>

                        <input type="password" name="password" placeholder="Masukkan password"
                            class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-500 focus:ring-4 focus:ring-green-100 outline-none transition">

                    </div>

                    <!-- confirm -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Konfirmasi Password
                        </label>

                        <input type="password" name="password_confirmation" placeholder="Ulangi password"
                            class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-500 focus:ring-4 focus:ring-green-100 outline-none transition">

                    </div>

                    <!-- checkbox -->
                    <label class="flex items-start gap-3 cursor-pointer">

                        <input type="checkbox" class="mt-1 rounded border-gray-300 text-green-600 focus:ring-green-500">

                        <span class="text-sm text-gray-600 leading-relaxed">
                            Saya setuju dengan
                            <a href="#" class="text-green-700 font-semibold hover:underline">
                                syarat & ketentuan
                            </a>
                        </span>

                    </label>

                    <!-- button -->
                    <button type="submit"
                        class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold py-4 rounded-2xl transition duration-200 shadow-lg hover:shadow-xl">
                        Daftar Sekarang
                    </button>

                </form>

                <!-- divider -->
                <div class="flex items-center gap-4 my-8">

                    <div class="flex-1 h-px bg-gray-200"></div>

                    <span class="text-sm text-gray-400">
                        atau
                    </span>

                    <div class="flex-1 h-px bg-gray-200"></div>

                </div>

                <!-- google -->
                <button
                    class="w-full border border-gray-200 hover:border-gray-300 bg-white hover:bg-gray-50 py-4 rounded-2xl flex items-center justify-center gap-3 transition">

                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5">

                    <span class="font-semibold text-gray-700">
                        Daftar dengan Google
                    </span>

                </button>

                <!-- login -->
                <p class="text-center text-gray-500 mt-8">

                    Sudah punya akun?

                    <a href="{{ route('login') }}" class="text-green-700 font-semibold hover:underline">
                        Masuk sekarang
                    </a>

                </p>

            </div>

        </div>

    </section>

@endsection
