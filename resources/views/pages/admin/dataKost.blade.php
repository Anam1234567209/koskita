@extends('layouts.admin')

@section('title', 'Data Kost')

@section('content')

    <section class="p-6 md:p-8 bg-gray-50 min-h-screen">

        <!-- HEADER -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8">

            <div>

                <h1 class="text-4xl font-bold text-gray-900">
                    Data Kost
                </h1>

                <p class="text-gray-500 mt-2">
                    Kelola seluruh data kost yang terdaftar di platform KosKita.
                </p>

            </div>

            <!-- BUTTON -->
            <button
                class="bg-green-700 hover:bg-green-800 text-white px-6 py-4 rounded-2xl font-semibold transition shadow-sm">

                + Tambah Kost

            </button>

        </div>

        <!-- FILTER -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-5 mb-8">

            <form method="GET" action="{{ route('admin.dataKost') }}" class="grid lg:grid-cols-4 gap-4">
                <!-- SEARCH -->
                <div class="lg:col-span-2">
                    <input type="text" name="search" placeholder="Cari nama kost atau owner..."
                        value="{{ request('search') }}"
                        class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-500 focus:ring-4 focus:ring-green-100 outline-none transition">
                </div>

                <!-- STATUS -->
                {{-- <div>
                    <select name="status"
                        class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-500 focus:ring-4 focus:ring-green-100 outline-none transition">
                        <option value="semua">Semua Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div> --}}

                <!-- CITY -->
                {{-- <div>
                    <select name="city"
                        class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-500 focus:ring-4 focus:ring-green-100 outline-none transition">
                        <option value="semua">Semua Kota</option>
                        <option value="Malang" {{ request('city') == 'Malang' ? 'selected' : '' }}>Malang</option>
                        <option value="Surabaya" {{ request('city') == 'Surabaya' ? 'selected' : '' }}>Surabaya</option>
                        <option value="Yogyakarta" {{ request('city') == 'Yogyakarta' ? 'selected' : '' }}>Yogyakarta
                        </option>
                    </select>
                </div> --}}

                <button type="submit"
                    class="bg-green-700 hover:bg-green-800 text-white px-6 py-4 rounded-2xl font-semibold transition">
                    🔍 Cari
                </button>
            </form>

        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">

            <!-- TOP -->
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">

                <div>

                    <h2 class="text-2xl font-bold text-gray-900">
                        Daftar Kost
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Total 120 kost terdaftar.
                    </p>

                </div>

            </div>

            <!-- TABLE -->
            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="text-left px-6 py-5 text-sm font-semibold text-gray-500">
                                Kost
                            </th>

                            <th class="text-left px-6 py-5 text-sm font-semibold text-gray-500">
                                Owner
                            </th>

                            <th class="text-left px-6 py-5 text-sm font-semibold text-gray-500">
                                Lokasi
                            </th>

                            <th class="text-left px-6 py-5 text-sm font-semibold text-gray-500">
                                Harga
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

                        <!-- ITEM -->
                        @forelse($kosts as $kost)
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                <!-- KOST -->
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-4">
                                        @if ($kost->thumbnail)
                                            <img src="{{ asset('storage/' . $kost->thumbnail) }}"
                                                class="w-20 h-20 rounded-2xl object-cover">
                                        @else
                                            <div class="w-20 h-20 rounded-2xl bg-gray-200 flex items-center justify-center">
                                                📷</div>
                                        @endif
                                        <div>
                                            <h3 class="font-bold text-gray-900">{{ $kost->nama_kost }}</h3>
                                            <p class="text-sm text-gray-500 mt-1">{{ Str::limit($kost->deskripsi, 30) }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <!-- OWNER -->
                                <td class="px-6 py-5">
                                    <div>
                                        <h3 class="font-semibold text-gray-800">{{ $kost->user->name }}</h3>
                                        <p class="text-sm text-gray-500">{{ $kost->user->email }}</p>
                                    </div>
                                </td>

                                <!-- LOCATION -->
                                <td class="px-6 py-5 text-gray-600">{{ $kost->alamat }}</td>

                                <!-- PRICE -->
                                <td class="px-6 py-5">
                                    <span
                                        class="font-bold text-green-700">Rp{{ number_format($kost->harga, 0, ',', '.') }}</span>
                                    <p class="text-sm text-gray-500">/ bulan</p>
                                </td>

                                <!-- STATUS -->
                                <td class="px-6 py-5">
                                    <span
                                        class="px-4 py-2 rounded-full text-sm font-semibold
                                    {{ $kost->status == 'active' ? 'bg-green-100 text-green-700' : ($kost->status == 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                        {{ ucfirst($kost->status) }}
                                    </span>
                                </td>

                                <!-- ACTION -->
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('admin.showKost', $kost->id) }}"
                                            class="px-4 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-600 font-medium transition">
                                            Detail
                                        </a>
                                        <a href="#"
                                            class="px-4 py-2 rounded-xl bg-yellow-50 hover:bg-yellow-100 text-yellow-700 font-medium transition">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.deleteKost', $kost->id) }}"
                                            class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-4 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 font-medium transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    Tidak ada data kost
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="p-6 border-t border-gray-100 flex items-center justify-between">

                <p class="text-sm text-gray-500">
                    Menampilkan {{ $kosts->firstItem() ?? 0 }} - {{ $kosts->lastItem() ?? 0 }} dari {{ $kosts->total() }}
                    data
                </p>

                {{ $kosts->links('pagination::tailwind') }}

            </div>

        </div>

    </section>

@endsection
