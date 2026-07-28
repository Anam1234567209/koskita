@extends('layouts.admin')

@section('title', 'Users Management')

@section('content')

    <section class="p-6 md:p-8 bg-gray-50 min-h-screen">

        <!-- HEADER -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8">

            <div>

                <h1 class="text-4xl font-bold text-gray-900">
                    Users Management
                </h1>

                <p class="text-gray-500 mt-2">
                    Kelola seluruh akun pengguna, owner, dan admin di platform KosKita.
                </p>

            </div>

            <!-- BUTTON -->
            <button
                class="bg-green-700 hover:bg-green-800 text-white px-6 py-4 rounded-2xl font-semibold transition shadow-sm">

                + Tambah User

            </button>

        </div>

        <!-- FILTER -->
        <form action="{{ route('admin.users') }}" method="GET"
            class="bg-white rounded-3xl border border-gray-100 shadow-sm p-5 mb-8">

            <div class="grid lg:grid-cols-4 gap-4">

                <!-- SEARCH -->
                <div class="lg:col-span-2">
                    <input type="text" name="search" placeholder="Cari nama user..." value="{{ request('search') }}"
                        class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-500 focus:ring-4 focus:ring-green-100 outline-none transition">
                </div>

                <!-- ROLE -->
                <div>

                    <select name="role"
                        class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-500 focus:ring-4 focus:ring-green-100 outline-none transition">

                        <option value="semua" {{ request('role', 'semua') === 'semua' ? 'selected' : '' }}>
                            Semua Role
                        </option>

                        <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>
                            User
                        </option>

                        <option value="owner" {{ request('role') === 'owner' ? 'selected' : '' }}>
                            Owner
                        </option>

                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                    </select>

                </div>

                <!-- STATUS -->
                <div>

                    <select name="status"
                        class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-500 focus:ring-4 focus:ring-green-100 outline-none transition">

                        <option value="semua" {{ request('status', 'semua') === 'semua' ? 'selected' : '' }}>
                            Semua Status
                        </option>

                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>
                            Suspended
                        </option>

                    </select>

                </div>

                <button type="submit"
                    class="bg-green-700 hover:bg-green-800 text-white px-6 py-4 rounded-2xl font-semibold transition">
                    🔍 Cari
                </button>

            </div>

        </form>

        <!-- TABLE -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">

            <!-- TOP -->
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">

                <div>

                    <h2 class="text-2xl font-bold text-gray-900">
                        Daftar Users
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Total {{ $totalUsers }} akun terdaftar.
                    </p>

                </div>

            </div>

            <!-- TABLE -->
            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="text-left px-6 py-5 text-sm font-semibold text-gray-500">
                                User
                            </th>

                            <th class="text-left px-6 py-5 text-sm font-semibold text-gray-500">
                                Email
                            </th>

                            <th class="text-left px-6 py-5 text-sm font-semibold text-gray-500">
                                Role
                            </th>

                            <th class="text-left px-6 py-5 text-sm font-semibold text-gray-500">
                                Bergabung
                            </th>

                            <th class="text-left px-6 py-5 text-sm font-semibold text-gray-500">
                                Status
                            </th>

                            <th class="text-left px-6 py-5 text-sm font-semibold text-gray-500">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>
                        @forelse($users as $user)
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="w-14 h-14 rounded-2xl {{ $user->role === 'admin' ? 'bg-blue-100 text-blue-700' : ($user->role === 'owner' ? 'bg-green-100 text-green-700' : 'bg-purple-100 text-purple-700') }} flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="currentColor"
                                                viewBox="0 0 24 24">
                                                <path d="M12 12c2.761 0 5-2.239
                                                                5-5s-2.239-5-5-5-5
                                                                2.239-5 5 2.239 5 5
                                                                5zm0 2c-3.866 0-7
                                                                3.134-7 7h14c0-3.866-3.134-7-7-7z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-gray-900">
                                                {{ $user->name }}
                                            </h3>
                                            <p class="text-sm text-gray-500 mt-1">
                                                ID: #USR{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-gray-600">
                                    {{ $user->email }}
                                </td>
                                <td class="px-6 py-5">
                                    <span
                                        class="px-4 py-2 rounded-full {{ $user->role === 'admin' ? 'bg-blue-100 text-blue-700' : ($user->role === 'owner' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700') }} text-sm font-semibold">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-gray-600">
                                    {{ $user->created_at ? $user->created_at->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="px-6 py-5">
                                    <span
                                        class="px-4 py-2 rounded-full {{ $user->email_verified_at ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }} text-sm font-semibold">
                                        {{ $user->email_verified_at ? 'Active' : 'Pending' }}
                                    </span>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">
                                        <button type="button"
                                            class="px-4 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-600 font-medium transition">
                                            Detail
                                        </button>
                                        <button type="button"
                                            class="px-4 py-2 rounded-xl bg-yellow-50 hover:bg-yellow-100 text-yellow-700 font-medium transition">
                                            Edit
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                    Tidak ada pengguna yang cocok dengan filter saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="p-6 border-t border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <p class="text-sm text-gray-500">
                    Menampilkan {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} dari {{ $users->total() }}
                    data
                </p>

                <div class="flex items-center gap-2">
                    {{ $users->links('pagination::tailwind') }}
                </div>

            </div>

        </div>

    </section>

@endsection
