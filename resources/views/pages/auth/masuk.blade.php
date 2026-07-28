@extends('layouts.app')

@section('title', 'Login')

@section('content')

    <section class="min-h-screen flex items-center justify-center bg-gray-50 py-10 px-4">

        <div class="w-full max-w-6xl bg-white rounded-[32px] shadow-2xl overflow-hidden grid lg:grid-cols-2">

            <!-- LEFT SIDE -->
            <div class="hidden lg:flex flex-col justify-between bg-green-700 p-14 relative overflow-hidden">

                <!-- ORNAMENT -->
                <div class="absolute top-0 right-0 w-72 h-72 bg-white/5 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-72 h-72 bg-black/10 rounded-full blur-3xl"></div>

                <!-- CONTENT -->
                <div class="relative z-10">

                    <span
                        class="inline-flex items-center gap-2 bg-white/10 border border-white/10 px-4 py-2 rounded-full text-sm font-medium text-white">
                        🏠 Selamat Datang
                    </span>

                    <h1 class="text-5xl font-bold text-white leading-tight mt-8">
                        Temukan Kost
                        <br>
                        Impianmu
                    </h1>

                    <p class="text-green-100 text-lg leading-relaxed mt-6 max-w-md">
                        Cari kost nyaman, aman, dan sesuai budget dengan lebih mudah
                        bersama KosKita.
                    </p>

                </div>

                <!-- STATS -->
                <div class="grid grid-cols-3 gap-4 relative z-10">

                    <div class="bg-white/10 backdrop-blur-md border border-white/10 rounded-2xl p-5 text-center">

                        <h3 class="text-2xl font-bold text-white">
                            500+
                        </h3>

                        <p class="text-sm text-green-100 mt-1">
                            Kost Aktif
                        </p>

                    </div>

                    <div class="bg-white/10 backdrop-blur-md border border-white/10 rounded-2xl p-5 text-center">

                        <h3 class="text-2xl font-bold text-white">
                            10K+
                        </h3>

                        <p class="text-sm text-green-100 mt-1">
                            Pengguna
                        </p>

                    </div>

                    <div class="bg-white/10 backdrop-blur-md border border-white/10 rounded-2xl p-5 text-center">

                        <h3 class="text-2xl font-bold text-white">
                            98%
                        </h3>

                        <p class="text-sm text-green-100 mt-1">
                            Puas
                        </p>

                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE -->
            <div class="p-8 md:p-12 lg:p-14 flex flex-col justify-center">

                <!-- MOBILE HEADER -->
                <div class="lg:hidden text-center mb-10">

                    <div class="w-20 h-20 mx-auto rounded-3xl bg-green-100 flex items-center justify-center text-4xl mb-5">
                        🏠
                    </div>

                    <h1 class="text-3xl font-bold text-gray-900">
                        Login
                    </h1>

                    <p class="text-gray-500 mt-2">
                        Masuk ke akun KosKita
                    </p>

                </div>

                <!-- DESKTOP HEADER -->
                <div class="hidden lg:block mb-10">

                    <span
                        class="inline-flex items-center gap-2 bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                        🔐 Login Akun
                    </span>

                    <h2 class="text-4xl font-bold text-gray-900 mt-6">
                        Selamat Datang Kembali
                    </h2>

                    <p class="text-gray-500 text-lg mt-3">
                        Login untuk melanjutkan pencarian kostmu.
                    </p>

                </div>

                <!-- FORM -->
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- ERROR -->
                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl">

                            <p class="font-semibold mb-2">
                                Login Gagal
                            </p>

                            @foreach ($errors->all() as $error)
                                <p class="text-sm">
                                    • {{ $error }}
                                </p>
                            @endforeach

                        </div>
                    @endif

                    <!-- EMAIL -->
                    <div>

                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email
                        </label>

                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            placeholder="Masukkan email"
                            class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-500 focus:ring-4 focus:ring-green-100 outline-none transition"
                            required autofocus>

                    </div>

                    <!-- PASSWORD -->
                    <div>

                        <div class="flex items-center justify-between mb-2">

                            <label for="password" class="text-sm font-semibold text-gray-700">
                                Password
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm text-green-700 hover:underline">
                                    Lupa Password?
                                </a>
                            @endif

                        </div>

                        <input type="password" id="password" name="password" placeholder="Masukkan password"
                            class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-500 focus:ring-4 focus:ring-green-100 outline-none transition"
                            required>

                    </div>

                    <!-- REMEMBER -->
                    <div class="flex items-center">

                        <label for="remember" class="flex items-center gap-3 cursor-pointer">

                            <input type="checkbox" id="remember" name="remember"
                                class="rounded border-gray-300 text-green-600 focus:ring-green-500">

                            <span class="text-sm text-gray-600">
                                Ingat saya
                            </span>

                        </label>

                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                        class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold py-4 rounded-2xl transition duration-200 shadow-lg hover:shadow-xl">
                        Login
                    </button>

                </form>

                <!-- DIVIDER -->
                <div class="flex items-center gap-4 my-8">

                    <div class="flex-1 h-px bg-gray-200"></div>

                    <span class="text-sm text-gray-400">
                        atau
                    </span>

                    <div class="flex-1 h-px bg-gray-200"></div>

                </div>

                <!-- GOOGLE -->
                <button
                    class="w-full border border-gray-200 hover:border-gray-300 bg-white hover:bg-gray-50 py-4 rounded-2xl flex items-center justify-center gap-3 transition">

                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5">

                    <span class="font-semibold text-gray-700">
                        Login dengan Google
                    </span>

                </button>

                <!-- REGISTER -->
                <p class="text-center text-gray-500 mt-8">

                    Belum punya akun?

                    <a href="{{ route('register') }}" class="text-green-700 font-semibold hover:underline">
                        Daftar sekarang
                    </a>

                </p>

            </div>

        </div>

    </section>

@endsection
