@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

    <section class="p-6 md:p-8 bg-gray-50 min-h-screen">

        <!-- HEADER -->
        <div class="relative overflow-hidden rounded-[32px] bg-green-700 p-8 md:p-12 mb-10 text-white">

            <!-- ornament -->
            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 bg-black/10 rounded-full blur-3xl"></div>

            <div class="relative z-10 grid lg:grid-cols-2 gap-10 items-center">

                <!-- LEFT -->
                <div>

                    <span
                        class="inline-flex items-center gap-2 bg-white/10 border border-white/10 px-4 py-2 rounded-full text-sm font-medium">

                        ✨ Dashboard Admin

                    </span>

                    <h1 class="text-4xl md:text-5xl font-bold mt-6 leading-tight">
                        Selamat Datang,
                        <br>
                        Admin KosKita
                    </h1>

                    <p class="text-green-100 text-lg mt-5 leading-relaxed max-w-xl">
                        Kelola data kost, approval owner, dan pantau aktivitas
                        platform KosKita dengan lebih mudah.
                    </p>

                </div>

                <!-- RIGHT STATS -->
                <div class="grid grid-cols-2 gap-5">

                    <!-- card -->
                    <div class="bg-white/10 backdrop-blur-md border border-white/10 rounded-3xl p-6">

                        <div
                            class="w-14 h-14 rounded-2xl bg-white text-green-700 flex items-center justify-center text-2xl mb-5">
                            🏠
                        </div>

                        <h3 class="text-4xl font-bold">
                            {{ $totalKost }}
                        </h3>

                        <p class="text-green-100 mt-2">
                            Total Kost
                        </p>

                    </div>

                    <!-- card -->
                    <div class="bg-white/10 backdrop-blur-md border border-white/10 rounded-3xl p-6">

                        <div
                            class="w-14 h-14 rounded-2xl bg-white text-green-700 flex items-center justify-center text-2xl mb-5">
                            👤
                        </div>

                        <h3 class="text-4xl font-bold">
                            {{ $totalOwnerAktif }}
                        </h3>

                        <p class="text-green-100 mt-2">
                            Owner Aktif
                        </p>

                    </div>

                    <!-- card -->
                    <div class="bg-white/10 backdrop-blur-md border border-white/10 rounded-3xl p-6">

                        <div
                            class="w-14 h-14 rounded-2xl bg-white text-green-700 flex items-center justify-center text-2xl mb-5">
                            ⏳
                        </div>

                        <h3 class="text-4xl font-bold">
                            {{ $totalPending }}
                        </h3>

                        <p class="text-green-100 mt-2">
                            Pending Approval
                        </p>

                    </div>

                    <!-- card -->
                    <div class="bg-white/10 backdrop-blur-md border border-white/10 rounded-3xl p-6">

                        <div
                            class="w-14 h-14 rounded-2xl bg-white text-green-700 flex items-center justify-center text-2xl mb-5">
                            📈
                        </div>

                        <h3 class="text-4xl font-bold">
                            10K+
                        </h3>

                        <p class="text-green-100 mt-2">
                            Pengunjung
                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!-- CONTENT -->
        <div class="grid lg:grid-cols-3 gap-6">

            <!-- LEFT -->
            <div class="lg:col-span-2 space-y-6">

                <!-- aktivitas -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">

                    <div class="flex items-center justify-between mb-6">

                        <div>

                            <h2 class="text-2xl font-bold text-gray-900">
                                Aktivitas Terbaru
                            </h2>

                            <p class="text-gray-500 mt-1">
                                Aktivitas terbaru pada platform KosKita.
                            </p>

                        </div>

                        <a href="{{ route('admin.approvalOwner') }}"
                            class="px-4 py-2 rounded-xl bg-green-100 text-green-700 font-medium hover:bg-green-200 transition inline-block">
                            Lihat Semua
                        </a>

                    </div>

                    <!-- item -->
                    <div class="space-y-4">

                        <div class="flex items-center justify-between p-4 rounded-2xl bg-gray-50">

                            <div class="flex items-center gap-4">

                                <div class="w-12 h-12 rounded-2xl bg-green-100 flex items-center justify-center text-xl">
                                    ✅
                                </div>

                                <div>

                                    <h3 class="font-semibold text-gray-900">
                                        Approval Owner Baru
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        Owner "Kost Putri Amanah" berhasil disetujui.
                                    </p>

                                </div>

                            </div>

                            <span class="text-sm text-gray-400">
                                2 menit lalu
                            </span>

                        </div>

                        <div class="flex items-center justify-between p-4 rounded-2xl bg-gray-50">

                            <div class="flex items-center gap-4">

                                <div class="w-12 h-12 rounded-2xl bg-yellow-100 flex items-center justify-center text-xl">
                                    ⏳
                                </div>

                                <div>

                                    <h3 class="font-semibold text-gray-900">
                                        Pengajuan Owner Baru
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        Terdapat 3 pengajuan owner baru menunggu approval.
                                    </p>

                                </div>

                            </div>

                            <span class="text-sm text-gray-400">
                                10 menit lalu
                            </span>

                        </div>

                        <div class="flex items-center justify-between p-4 rounded-2xl bg-gray-50">

                            <div class="flex items-center gap-4">

                                <div class="w-12 h-12 rounded-2xl bg-red-100 flex items-center justify-center text-xl">
                                    🚫
                                </div>

                                <div>

                                    <h3 class="font-semibold text-gray-900">
                                        Owner Ditolak
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        Pengajuan owner ditolak karena data tidak lengkap.
                                    </p>

                                </div>

                            </div>

                            <span class="text-sm text-gray-400">
                                1 jam lalu
                            </span>

                        </div>

                    </div>

                </div>

                <!-- table -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">

                    <div class="flex items-center justify-between mb-6">

                        <div>

                            <h2 class="text-2xl font-bold text-gray-900">
                                Owner Pending
                            </h2>

                            <p class="text-gray-500 mt-1">
                                Daftar owner yang menunggu approval.
                            </p>

                        </div>

                        <a href="{{ route('admin.approvalOwner') }}"
                            class="px-4 py-2 rounded-xl bg-green-700 text-white font-medium hover:bg-green-800 transition">

                            Kelola

                        </a>

                    </div>

                    <div class="overflow-x-auto">

                        <table class="w-full">

                            <thead>

                                <tr class="border-b border-gray-100">

                                    <th class="text-left py-4 text-gray-500 font-medium">
                                        Owner
                                    </th>

                                    <th class="text-left py-4 text-gray-500 font-medium">
                                        Nama Kost
                                    </th>

                                    <th class="text-left py-4 text-gray-500 font-medium">
                                        Status
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($requests->where('status', 'pending')->take(5) as $request)
                                    <tr class="border-b border-gray-50">

                                        <td class="py-5 font-semibold text-gray-800">
                                            {{ $request->user->name }}
                                        </td>

                                        <td class="py-5 text-gray-600">
                                            {{ $request->nama_kost }}
                                        </td>

                                        <td class="py-5">

                                            <span
                                                class="px-4 py-2 rounded-full bg-yellow-100 text-yellow-700 text-sm font-medium">
                                                {{ ucfirst($request->status) }}
                                            </span>

                                        </td>

                                    </tr>
                                @empty
                                    <tr class="border-b border-gray-50">
                                        <td colspan="3" class="py-5 text-center text-gray-500">
                                            Tidak ada pengajuan pending
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="space-y-6">

                <!-- quick action -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">

                    <h2 class="text-2xl font-bold text-gray-900 mb-6">
                        Quick Action
                    </h2>

                    <div class="space-y-4">

                        <a href="{{ route('admin.approvalOwner') }}"
                            class="flex items-center gap-4 p-4 rounded-2xl bg-green-50 hover:bg-green-100 transition">

                            <div
                                class="w-12 h-12 rounded-2xl bg-green-700 text-white flex items-center justify-center text-xl">
                                ✅
                            </div>

                            <div>

                                <h3 class="font-semibold text-gray-900">
                                    Approval Owner
                                </h3>

                                <p class="text-sm text-gray-500">
                                    Verifikasi pengajuan owner.
                                </p>

                            </div>

                        </a>

                        <a href="#"
                            class="flex items-center gap-4 p-4 rounded-2xl bg-gray-50 hover:bg-gray-100 transition">

                            <div
                                class="w-12 h-12 rounded-2xl bg-gray-700 text-white flex items-center justify-center text-xl">
                                🏠
                            </div>

                            <div>

                                <h3 class="font-semibold text-gray-900">
                                    Kelola Kost
                                </h3>

                                <p class="text-sm text-gray-500">
                                    Lihat dan edit data kost.
                                </p>

                            </div>

                        </a>

                    </div>

                </div>

                {{-- <!-- profile -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">

                    <div class="flex items-center gap-4">

                        <div
                            class="w-16 h-16 rounded-2xl bg-green-700 text-white flex items-center justify-center text-2xl font-bold">
                            A
                        </div>

                        <div>

                            <h3 class="text-xl font-bold text-gray-900">
                                Admin
                            </h3>

                            <p class="text-gray-500">
                                admin@koskita.com
                            </p>

                        </div>

                    </div>

                    <button
                        class="w-full mt-6 bg-red-50 hover:bg-red-100 text-red-600 font-semibold py-3 rounded-2xl transition">

                        Logout

                    </button>

                </div>

            </div> --}}

            </div>

    </section>

@endsection
