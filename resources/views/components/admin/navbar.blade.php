<nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between items-center h-18 py-3">

            <!-- LEFT -->
            <div class="flex items-center gap-10">

                <!-- LOGO -->
                <a href="/admin" class="flex items-center gap-3">

                    <img src="{{ asset('assets/logo.png') }}" alt="KosKita" class="w-11 h-11 object-contain">

                    <div>

                        <h1 class="text-2xl font-bold text-green-700 leading-none">
                            KosKita
                        </h1>

                        <p class="text-xs text-gray-400 mt-1">
                            Admin Panel
                        </p>

                    </div>

                </a>

                <!-- DESKTOP MENU -->
                <div class="hidden md:flex items-center gap-2">

                    <a href="/admin/dashboard"
                        class="px-5 py-2.5 rounded-xl text-gray-600 hover:bg-green-100 hover:text-green-900 transition">
                        Dashboard
                    </a>

                    <a href="/admin/approval-owner"
                        class="px-5 py-2.5 rounded-xl text-gray-600 hover:bg-green-100 hover:text-green-900 transition">
                        Approval Owner
                    </a>

                    <a href="/admin/data-kost"
                        class="px-5 py-2.5 rounded-xl text-gray-600 hover:bg-green-100 hover:text-green-900 transition">
                        Data Kost
                    </a>

                    <a href="/admin/users"
                        class="px-5 py-2.5 rounded-xl text-gray-600 hover:bg-green-100 hover:text-green-900 transition">
                        Users
                    </a>

                    {{-- <a href="/admin/laporan"
                        class="px-5 py-2.5 rounded-xl text-gray-600 hover:bg-green-100 hover:text-green-900 transition">
                        Laporan
                    </a> --}}

                </div>

            </div>

            <!-- RIGHT -->
            <div class="hidden md:flex items-center gap-5">

                <!-- NOTIFICATION -->
                <button
                    class="relative w-11 h-11 rounded-xl hover:bg-gray-100 transition flex items-center justify-center">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-700" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032
                            2.032 0 0118 14.158V11a6.002
                            6.002 0 00-4-5.659V5a2
                            2 0 10-4 0v.341C7.67
                            6.165 6 8.388 6 11v3.159c0
                            .538-.214 1.055-.595
                            1.436L4 17h5m6 0v1a3
                            3 0 11-6 0v-1m6 0H9" />

                    </svg>

                    <span class="absolute top-2 right-2 w-2.5 h-2.5 bg-red-500 rounded-full">
                    </span>

                </button>

                @auth

                    <div class="relative">

                        <!-- PROFILE BUTTON -->
                        <button id="profile-btn"
                            class="w-11 h-11 rounded-xl bg-green-100 hover:bg-green-200 transition flex items-center justify-center">

                            <!-- GREEN SVG USER -->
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

                            <a href="/admin/settings" class="block px-5 py-3 text-gray-700 hover:bg-gray-100 transition">

                                Pengaturan

                            </a>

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

            <a href="/admin/dashboard" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">
                Dashboard
            </a>

            <a href="/admin/approval-owner" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">
                Approval Owner
            </a>

            <a href="/admin/data-kost" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">
                Data Kost
            </a>

            <a href="/admin/users" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">
                Users
            </a>

            <a href="/admin/laporan" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">
                Laporan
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

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                            class="w-full bg-red-500 hover:bg-red-600 text-white py-3 rounded-xl transition font-medium">

                            Logout

                        </button>

                    </form>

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
