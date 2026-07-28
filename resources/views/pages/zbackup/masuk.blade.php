@extends('layouts.app')

@section('title', 'Login')

@section('content')

    <section class="min-h-[85vh] flex items-center justify-center py-10">

        <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 bg-white rounded-3xl shadow-xl overflow-hidden">

            <!-- LEFT SIDE -->
            <div
                class="hidden lg:flex flex-col justify-between bg-linear-to-br from-green-600 to-green-700 p-12 text-white relative overflow-hidden">

                <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -translate-y-20 translate-x-20">
                </div>

                <div class="absolute bottom-0 left-0 w-60 h-60 bg-white/10 rounded-full translate-y-20 -translate-x-20">
                </div>

                <div class="relative z-10">

                    <span class="bg-white/20 px-4 py-2 rounded-full text-sm font-semibold">
                        🏠 Selamat Datang
                    </span>

                    <h1 class="text-5xl font-bold leading-tight mt-8 mb-6">
                        Temukan Kost
                        Impianmu
                    </h1>

                    <p class="text-green-100 text-lg leading-relaxed max-w-md">
                        Cari kost nyaman, aman, dan sesuai budget dengan lebih mudah
                        bersama KosKita.
                    </p>

                </div>

                <!-- STATS -->
                <div class="grid grid-cols-3 gap-4 relative z-10">

                    <div class="bg-white/10 backdrop-blur rounded-2xl p-4 text-center">
                        <h3 class="text-2xl font-bold">500+</h3>
                        <p class="text-sm text-green-100 mt-1">Kost Aktif</p>
                    </div>

                    <div class="bg-white/10 backdrop-blur rounded-2xl p-4 text-center">
                        <h3 class="text-2xl font-bold">10K+</h3>
                        <p class="text-sm text-green-100 mt-1">Pengguna</p>
                    </div>

                    <div class="bg-white/10 backdrop-blur rounded-2xl p-4 text-center">
                        <h3 class="text-2xl font-bold">98%</h3>
                        <p class="text-sm text-green-100 mt-1">Puas</p>
                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE -->
            <div class="p-6 md:p-10 lg:p-14 flex flex-col justify-center">

                <!-- MOBILE HEADER -->
                <div class="lg:hidden text-center mb-8">

                    <div class="w-20 h-20 mx-auto rounded-3xl bg-green-100 flex items-center justify-center text-4xl mb-4">
                        🏠
                    </div>

                    <h1 class="text-3xl font-bold text-gray-900 mb-2">
                        Login
                    </h1>

                    <p class="text-gray-600">
                        Masuk ke akun KosKita
                    </p>

                </div>

                <!-- DESKTOP HEADER -->
                <div class="hidden lg:block mb-10">

                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                        🔐 Login Akun
                    </span>

                    <h2 class="text-4xl font-bold text-gray-900 mt-6 mb-3">
                        Selamat Datang Kembali
                    </h2>

                    <p class="text-gray-600 text-lg">
                        Login untuk melanjutkan pencarian kostmu.
                    </p>

                </div>

                <!-- FORM -->
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- SESSION STATUS -->
                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl">
                            <p class="font-semibold mb-2">Login Gagal</p>
                            @foreach ($errors->all() as $error)
                                <p class="text-sm">• {{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <!-- EMAIL -->
                    <div>

                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email
                        </label>

                        <input type="email" id="email" name="email" placeholder="Masukkan email"
                            value="{{ old('email') }}"
                            class="w-full px-5 py-4 rounded-2xl border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300' }} focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                            required autofocus>

                        @error('email')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- PASSWORD -->
                    <div>

                        <div class="flex items-center justify-between mb-2">

                            <label for="password" class="text-sm font-semibold text-gray-700">
                                Password
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                    class="text-sm text-green-600 hover:text-green-700">
                                    Lupa Password?
                                </a>
                            @endif

                        </div>

                        <input type="password" id="password" name="password" placeholder="Masukkan password"
                            class="w-full px-5 py-4 rounded-2xl border focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent {{ $errors->has('password') ? 'border-red-500' : 'border-gray-300' }}"
                            required>

                        @error('password')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- REMEMBER -->
                    <div class="flex items-center justify-between">

                        <label for="remember" class="flex items-center gap-3 cursor-pointer">

                            <input type="checkbox" id="remember" name="remember"
                                class="w-4 h-4 text-green-600 rounded border-gray-300 focus:ring-green-500">

                            <span class="text-sm text-gray-600">
                                Ingat saya
                            </span>

                        </label>

                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                        class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-2xl transition duration-200 shadow-lg hover:shadow-xl">

                        Login

                    </button>

                </form>

                <!-- DIVIDER -->
                <div class="flex items-center my-8">

                    <div class="flex-1 border-t border-gray-200"></div>

                    <span class="px-4 text-sm text-gray-500">
                        atau
                    </span>

                    <div class="flex-1 border-t border-gray-200"></div>

                </div>

                <!-- GOOGLE BUTTON -->
                <button
                    class="w-full border border-gray-300 hover:border-gray-400 py-4 rounded-2xl flex items-center justify-center gap-3 transition duration-200">

                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5">

                    <span class="font-semibold text-gray-700">
                        Login dengan Google
                    </span>

                </button>

                <!-- REGISTER -->
                <p class="text-center text-gray-600 mt-8">

                    Belum punya akun?

                    <a href="{{ route('register') }}" class="text-green-600 font-semibold hover:text-green-700">
                        Daftar sekarang
                    </a>

                </p>

            </div>

        </div>

    </section>

@endsection
