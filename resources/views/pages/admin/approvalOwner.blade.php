@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

    <!-- SUCCESS MESSAGE -->
    @if (session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl" role="alert">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                        fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="font-medium">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- HERO SECTION -->
    <section class="mb-12">

        <div
            class="bg-gradient-to-r from-green-600 to-green-700 rounded-3xl p-8 md:p-10 overflow-hidden relative text-white">

            <!-- DECOR -->
            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -translate-y-20 translate-x-20">
            </div>

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">

                <!-- LEFT -->
                <div>

                    <span
                        class="inline-block bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full text-sm font-semibold mb-5">
                        ✨ Dashboard Admin
                    </span>

                    <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-5">
                        Approval Owner Kost
                    </h1>

                    <p class="text-lg text-green-100">
                        Kelola pengajuan owner kost dan lakukan verifikasi akun dengan cepat dan mudah.
                    </p>

                </div>

                <!-- RIGHT STATS -->
                <div class="grid grid-cols-2 gap-4">

                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5">
                        <p class="text-sm text-green-100 mb-2">
                            Total Pengajuan
                        </p>

                        <h2 class="text-3xl font-bold">
                            {{ $totalPengajuan }}
                        </h2>
                    </div>

                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5">
                        <p class="text-sm text-green-100 mb-2">
                            Pending
                        </p>

                        <h2 class="text-3xl font-bold">
                            {{ $totalPending }}
                        </h2>
                    </div>

                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5">
                        <p class="text-sm text-green-100 mb-2">
                            Approved
                        </p>

                        <h2 class="text-3xl font-bold">
                            {{ $totalApproved }}
                        </h2>
                    </div>

                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5">
                        <p class="text-sm text-green-100 mb-2">
                            Rejected
                        </p>

                        <h2 class="text-3xl font-bold">
                            {{ $totalRejected }}
                        </h2>
                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- FILTER SECTION -->
    <section class="mb-8">

        <form method="GET" action="{{ route('admin.dashboard') }}"
            class="flex flex-col lg:flex-row gap-4 lg:items-end lg:justify-between">

            <!-- TITLE -->
            <div>

                <h2 class="text-2xl font-bold text-gray-900">
                    Daftar Pengajuan Owner Kost
                </h2>

                <p class="text-gray-500 mt-1">
                    Approve atau reject pengajuan owner kost yang masuk.
                </p>

            </div>

            <!-- FILTER -->
            <div class="flex flex-col sm:flex-row gap-3">

                <input type="text" name="search" placeholder="Cari owner atau nama kost..."
                    value="{{ request('search') }}"
                    class="px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 w-full sm:w-72">

                <select name="status"
                    class="px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500">

                    <option value="semua">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>

                </select>

                <button type="submit"
                    class="px-5 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-semibold transition duration-200">
                    Cari
                </button>

                <a href="{{ route('admin.dashboard') }}"
                    class="px-5 py-3 bg-gray-400 hover:bg-gray-500 text-white rounded-xl font-semibold transition duration-200 text-center">
                    Reset
                </a>

            </div>

        </form>

    </section>


    <!-- TABLE / CARD SECTION -->
    <section class="mb-12">

        <div class="bg-white rounded-3xl shadow-md border border-gray-100 overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full min-w-[1100px]">

                    <!-- HEAD -->
                    <thead class="bg-gray-50 border-b border-gray-200">

                        <tr>

                            <th class="px-6 py-5 text-left text-sm font-semibold text-gray-600">
                                Foto
                            </th>

                            <th class="px-6 py-5 text-left text-sm font-semibold text-gray-600">
                                Owner
                            </th>

                            <th class="px-6 py-5 text-left text-sm font-semibold text-gray-600">
                                Nama Kost
                            </th>

                            <th class="px-6 py-5 text-left text-sm font-semibold text-gray-600">
                                Alamat
                            </th>

                            <th class="px-6 py-5 text-left text-sm font-semibold text-gray-600">
                                Nomor WA
                            </th>

                            <th class="px-6 py-5 text-left text-sm font-semibold text-gray-600">
                                Status
                            </th>

                            <th class="px-6 py-5 text-center text-sm font-semibold text-gray-600">
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <!-- BODY -->
                    <tbody>

                        @forelse ($requests as $request)
                            <!-- ITEM -->
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition duration-200">

                                <!-- FOTO -->
                                <td class="px-6 py-5">

                                    @if ($request->foto_kost)
                                        <img src="{{ Storage::url($request->foto_kost) }}" alt="{{ $request->nama_kost }}"
                                            class="w-24 h-24 object-cover rounded-2xl">
                                    @else
                                        <div class="w-24 h-24 bg-gray-300 rounded-2xl flex items-center justify-center">
                                            <span class="text-gray-500 text-sm">No Image</span>
                                        </div>
                                    @endif

                                </td>

                                <!-- OWNER -->
                                <td class="px-6 py-5">

                                    <div>

                                        <h3 class="font-bold text-gray-900">
                                            {{ $request->user->name ?? 'N/A' }}
                                        </h3>

                                        <p class="text-sm text-gray-500 mt-1">
                                            {{ $request->user->email ?? 'N/A' }}
                                        </p>

                                    </div>

                                </td>

                                <!-- NAMA KOST -->
                                <td class="px-6 py-5">

                                    <div>

                                        <h3 class="font-semibold text-gray-800">
                                            {{ $request->nama_kost }}
                                        </h3>

                                    </div>

                                </td>

                                <!-- ALAMAT -->
                                <td class="px-6 py-5 text-sm text-gray-600 max-w-xs">
                                    {{ $request->alamat }}
                                </td>

                                <!-- WA -->
                                <td class="px-6 py-5 text-gray-700">
                                    <a href="https://wa.me/{{ str_replace([' ', '-', '+'], '', $request->nomor_wa) }}"
                                        target="_blank" class="text-green-600 hover:text-green-700 font-semibold">
                                        {{ $request->nomor_wa }}
                                    </a>
                                </td>

                                <!-- STATUS -->
                                <td class="px-6 py-5">

                                    @if ($request->status == 'pending')
                                        <span
                                            class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-semibold">
                                            Pending
                                        </span>
                                    @elseif ($request->status == 'approved')
                                        <span
                                            class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                                            Approved
                                        </span>
                                    @else
                                        <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-semibold">
                                            Rejected
                                        </span>
                                    @endif

                                </td>

                                <!-- ACTION -->
                                <td class="px-6 py-5">

                                    @if ($request->status == 'pending')
                                        <div class="flex items-center justify-center gap-2">

                                            <form method="POST" action="{{ route('admin.approve', $request->id) }}"
                                                class="inline">
                                                @csrf
                                                <button type="submit"
                                                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl font-semibold transition duration-200"
                                                    onclick="return confirm('Yakin ingin approve pengajuan ini?')">

                                                    Approve

                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.reject', $request->id) }}"
                                                class="inline">
                                                @csrf
                                                <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-xl font-semibold transition duration-200"
                                                    onclick="return confirm('Yakin ingin reject pengajuan ini?')">

                                                    Reject

                                                </button>
                                            </form>

                                        </div>
                                    @else
                                        <span class="text-sm text-gray-400 italic">
                                            Sudah Diproses
                                        </span>
                                    @endif

                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center">
                                    <p class="text-gray-500 font-semibold">Tidak ada data pengajuan</p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </section>

@endsection
