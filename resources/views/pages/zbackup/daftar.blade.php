@extends('layouts.app')

@section('title', 'Registrasi')

@section('content')

    <section class="min-h-[85vh] flex items-center justify-center py-10">

        <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 bg-white rounded-3xl shadow-xl overflow-hidden">

            <!-- LEFT SIDE -->
            <div
                class="hidden lg:flex flex-col justify-between bg-linear-to-br from-green-600 to-green-700 p-12 text-white relative overflow-hidden">

                <!-- DECOR -->
                <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -translate-y-20 translate-x-20">
                </div>

                <div class="absolute bottom-0 left-0 w-60 h-60 bg-white/10 rounded-full translate-y-20 -translate-x-20">
                </div>

                <!-- CONTENT -->
                <div class="relative z-10">

                    <span class="bg-white/20 px-4 py-2 rounded-full text-sm font-semibold">
                        🚀 Mulai Sekarang
                    </span>

                    <h1 class="text-5xl font-bold leading-tight mt-8 mb-6">
                        Bergabung
                        Bersama KosKita
                    </h1>

                    <p class="text-green-100 text-lg leading-relaxed max-w-md">
                        Buat akun dan mulai temukan kost terbaik sesuai kebutuhanmu
                        dengan lebih cepat dan praktis.
                    </p>

                </div>

                <!-- BENEFIT -->
                <div class="space-y-4 relative z-10">

                    <div class="flex items-center gap-4 bg-white/10 rounded-2xl p-4">
                        <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-2xl">
                            🔍
                        </div>

                        <div>
                            <h3 class="font-semibold text-lg">
                                Pencarian Mudah
                            </h3>

                            <p class="text-sm text-green-100">
                                Cari kost berdasarkan lokasi & budget
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 bg-white/10 rounded-2xl p-4">
                        <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-2xl">
                            🏠
                        </div>

                        <div>
                            <h3 class="font-semibold text-lg">
                                Banyak Pilihan
                            </h3>

                            <p class="text-sm text-green-100">
                                Temukan berbagai kost terbaik di kotamu
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 bg-white/10 rounded-2xl p-4">
                        <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-2xl">
                            ✅
                        </div>

                        <div>
                            <h3 class="font-semibold text-lg">
                                Aman & Terpercaya
                            </h3>

                            <p class="text-sm text-green-100">
                                Informasi kost diverifikasi dengan baik
                            </p>
                        </div>
                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE -->
            <div class="p-6 md:p-10 lg:p-14 flex flex-col justify-center">

                <!-- MOBILE HEADER -->
                <div class="lg:hidden text-center mb-8">

                    <div class="w-20 h-20 mx-auto rounded-3xl bg-green-100 flex items-center justify-center text-4xl mb-4">
                        📝
                    </div>

                    <h1 class="text-3xl font-bold text-gray-900 mb-2">
                        Registrasi
                    </h1>

                    <p class="text-gray-600">
                        Buat akun baru KosKita
                    </p>

                </div>

                <!-- DESKTOP HEADER -->
                <div class="hidden lg:block mb-10">

                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                        👋 Buat Akun
                    </span>

                    <h2 class="text-4xl font-bold text-gray-900 mt-6 mb-3">
                        Daftar Sekarang
                    </h2>

                    <p class="text-gray-600 text-lg">
                        Isi data di bawah untuk membuat akun baru.
                    </p>

                </div>

                <!-- FORM -->
                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <!-- ERROR MESSAGES -->
                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl">
                            <p class="font-semibold mb-2">Registrasi Gagal</p>
                            @foreach ($errors->all() as $error)
                                <p class="text-sm">• {{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <!-- NAME -->
                    <div>

                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Lengkap
                        </label>

                        <input type="text" id="name" name="name" placeholder="Masukkan nama lengkap"
                            value="{{ old('name') }}"
                            class="w-full px-5 py-4 rounded-2xl border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }} focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                            required>

                        @error('name')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- EMAIL -->
                    <div>

                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email
                        </label>

                        <input type="email" id="email" name="email" placeholder="Masukkan email"
                            value="{{ old('email') }}"
                            class="w-full px-5 py-4 rounded-2xl border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300' }} focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                            required>

                        @error('email')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- PASSWORD -->
                    <div>

                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                            Password
                        </label>

                        <input type="password" id="password" name="password" placeholder="Masukkan password"
                            class="w-full px-5 py-4 rounded-2xl border {{ $errors->has('password') ? 'border-red-500' : 'border-gray-300' }}  focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                            required>

                        @error('password')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- CONFIRM PASSWORD -->
                    <div>

                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                            Konfirmasi Password
                        </label>

                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Ulangi password"
                            class="w-full px-5 py-4 rounded-2xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                            required>

                    </div>

                    <!-- TERMS -->
                    <label class="flex items-start gap-3 cursor-pointer">

                        <input type="checkbox" id="terms" name="terms"
                            class="mt-1 w-4 h-4 text-green-600 rounded border-gray-300 focus:ring-green-500" required>

                        <span class="text-sm text-gray-600 leading-relaxed">
                            Saya setuju dengan
                            <a href="#" class="text-green-600 font-semibold hover:text-green-700">
                                syarat & ketentuan
                            </a>
                            yang berlaku.
                        </span>

                    </label>

                    <!-- BUTTON -->
                    <button type="submit"
                        class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-2xl transition duration-200 shadow-lg hover:shadow-xl">

                        Daftar Sekarang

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

                <!-- GOOGLE -->
                <button
                    class="w-full border border-gray-300 hover:border-gray-400 py-4 rounded-2xl flex items-center justify-center gap-3 transition duration-200">

                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5">

                    <span class="font-semibold text-gray-700">
                        Daftar dengan Google
                    </span>

                </button>

                <!-- masuk -->
                <p class="text-center text-gray-600 mt-8">

                    Sudah punya akun?

                    <a href="{{ route('login') }}" class="text-green-600 font-semibold hover:text-green-700">
                        masuk sekarang
                    </a>

                </p>

            </div>

        </div>

    </section>

@endsection
