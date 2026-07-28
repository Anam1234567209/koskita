<nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between items-center h-18 py-3">

            <!-- LEFT -->
            <div class="flex items-center gap-10">

                <!-- LOGO -->
                <a href="/" class="flex items-center gap-3">

                    <img src="{{ asset('assets/logo.png') }}" alt="KosKita" class="w-11 h-11 object-contain">

                    <div>

                        <h1 class="text-2xl font-bold text-green-700 leading-none">
                            KosKita
                        </h1>

                        <p class="text-xs text-gray-400 mt-1">
                            Temukan Kost Impianmu
                        </p>

                    </div>

                </a>

                <!-- DESKTOP MENU -->
                <div class="hidden md:flex items-center gap-4">

                    <a href="/"
                        class="px-5 py-2.5 rounded-xl text-gray-600 hover:bg-green-100 hover:text-green-900 transition">
                        Beranda
                    </a>

                    <a href="/cari-kost"
                        class="px-5 py-2.5 rounded-xl text-gray-600 hover:bg-green-100 hover:text-green-900 transition">
                        Cari Kost
                    </a>

                    <a href="/cara-kerja"
                        class="px-5 py-2.5 rounded-xl text-gray-600 hover:bg-green-100 hover:text-green-900 transition">
                        Cara Kerja
                    </a>

                    <a href="/tentang"
                        class="px-5 py-2.5 rounded-xl text-gray-600 hover:bg-green-100 hover:text-green-900 transition">
                        Tentang
                    </a>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="hidden md:flex items-center gap-5">

                @auth

                    <div class="relative">

                        <!-- PROFILE BUTTON -->
                        <button id="profile-btn"
                            class="w-11 h-11 rounded-xl bg-green-100 hover:bg-green-200 transition flex items-center justify-center">

                            <!-- SVG USER -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-700" fill="currentColor"
                                viewBox="0 0 24 24">

                                <path d="M12 12c2.761 0 5-2.239
                                                                            5-5s-2.239-5-5-5-5 2.239-5
                                                                            5 2.239 5 5 5zm0 2c-3.866
                                                                            0-7 3.134-7 7h14c0-3.866-3.134-7-7-7z" />

                            </svg>

                        </button>

                        <!-- DROPDOWN -->
                        <div id="profile-dropdown"
                            class="hidden absolute right-0 mt-3 w-64 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden z-50">

                            <!-- USER INFO -->
                            <div class="px-5 py-4 border-b bg-gray-50">

                                <p class="font-semibold text-gray-800">
                                    {{ Auth::user()->name }}
                                </p>

                                <p class="text-sm text-gray-500 truncate mt-1">
                                    {{ Auth::user()->email }}
                                </p>

                            </div>

                            <!-- MENU -->
                            <a href="{{ route('profile.edit') }}"
                                class="block px-5 py-3 text-gray-700 hover:bg-gray-100 transition">

                                Profile Saya

                            </a>

                            <a href="/favorit" class="block px-5 py-3 text-gray-700 hover:bg-gray-100 transition">

                                Favorit

                            </a>

                            @if (auth()->user()->role === 'admin')
                                <a href="/admin" class="block px-5 py-3 text-gray-700 hover:bg-gray-100 transition">

                                    Dashboard Admin

                                </a>
                            @endif

                            <!-- LOGOUT -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit"
                                    class="w-full text-left px-5 py-3 text-red-500 hover:bg-red-50 transition">

                                    Logout

                                </button>

                            </form>

                        </div>

                    </div>
                @else
                    <!-- LOGIN -->
                    <a href="{{ route('login') }}"
                        class="px-6 py-3 rounded-xl bg-green-700 hover:bg-green-800 text-white font-semibold transition shadow-sm">

                        Login

                    </a>

                @endauth

            </div>

            <!-- MOBILE BUTTON -->
            <div class="md:hidden">

                <button id="mobile-menu-btn"
                    class="w-11 h-11 rounded-xl hover:bg-gray-100 transition flex items-center justify-center">

                    <svg class="w-6 h-6 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />

                    </svg>

                </button>

            </div>

        </div>

        <!-- MOBILE MENU -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 py-3">

            <a href="/" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">
                Beranda
            </a>

            <a href="/cari-kost" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">
                Cari Kost
            </a>

            <a href="/cara-kerja" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">
                Cara Kerja
            </a>

            <a href="/tentang" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">
                Tentang
            </a>

            <a href="/favorit" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">
                Favorit
            </a>

            <!-- MOBILE PROFILE -->
            <div class="px-4 py-4 border-t mt-3">

                @auth

                    <div class="mb-4">

                        <p class="font-semibold text-gray-800">
                            {{ Auth::user()->name }}
                        </p>

                        <p class="text-sm text-gray-500">
                            {{ Auth::user()->email }}
                        </p>

                    </div>

                    @if (auth()->user()->role === 'admin')
                        <a href="/admin"
                            class="block mb-3 bg-green-700 hover:bg-green-800 text-white py-3 rounded-xl text-center transition font-medium">

                            Dashboard Admin

                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                            class="w-full bg-red-500 hover:bg-red-600 text-white py-3 rounded-xl transition font-medium">

                            Logout

                        </button>

                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="block bg-green-700 hover:bg-green-800 text-white py-3 rounded-xl text-center transition font-medium">

                        Login

                    </a>

                @endauth

            </div>

        </div>

    </div>

    <script>
        // MOBILE MENU
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuBtn) {

            mobileMenuBtn.addEventListener('click', () => {

                mobileMenu.classList.toggle('hidden');

            });

        }

        // PROFILE DROPDOWN
        const profileBtn = document.getElementById('profile-btn');
        const profileDropdown = document.getElementById('profile-dropdown');

        if (profileBtn) {

            profileBtn.addEventListener('click', function(e) {

                e.stopPropagation();

                profileDropdown.classList.toggle('hidden');

            });

            window.addEventListener('click', function(e) {

                if (
                    !profileBtn.contains(e.target) &&
                    !profileDropdown.contains(e.target)
                ) {

                    profileDropdown.classList.add('hidden');

                }

            });

        }
    </script>

</nav>
