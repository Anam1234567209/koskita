@extends('layouts.admin')

@section('title', 'Detail Kost')

@section('content')
    <section class="p-6 md:p-8 bg-gray-50 min-h-screen">
        <a href="{{ route('admin.dataKost') }}" class="text-green-700 hover:underline mb-6 inline-block">← Kembali</a>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- LEFT -->
                <div class="lg:col-span-2">
                    @if ($kost->thumbnail)
                        <img src="{{ asset('storage/' . $kost->thumbnail) }}"
                            class="w-full h-96 rounded-3xl object-cover mb-6">
                    @endif

                    <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $kost->nama_kost }}</h1>
                    <p class="text-gray-600 text-lg mb-6">{{ $kost->deskripsi }}</p>

                    <div class="grid grid-cols-3 gap-4 mb-8">
                        <div class="bg-gray-50 rounded-2xl p-4 text-center">
                            <h3 class="text-2xl font-bold text-green-700">{{ $kost->total_kamar }}</h3>
                            <p class="text-sm text-gray-500">Total Kamar</p>
                        </div>
                        <div class="bg-gray-50 rounded-2xl p-4 text-center">
                            <h3 class="text-2xl font-bold text-green-700">{{ $kost->kamar_terisi }}</h3>
                            <p class="text-sm text-gray-500">Kamar Terisi</p>
                        </div>
                        <div class="bg-gray-50 rounded-2xl p-4 text-center">
                            <h3 class="text-2xl font-bold text-green-700">Rp{{ number_format($kost->harga, 0, ',', '.') }}
                            </h3>
                            <p class="text-sm text-gray-500">Harga/Bulan</p>
                        </div>
                    </div>
                </div>

                <!-- RIGHT -->
                <div>
                    <div class="bg-gray-50 rounded-2xl p-6 mb-6">
                        <h3 class="font-bold text-gray-900 mb-4">Info Owner</h3>
                        <div class="space-y-3">
                            <div>
                                <p class="text-sm text-gray-500">Nama</p>
                                <p class="font-semibold text-gray-800">{{ $kost->user->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Email</p>
                                <p class="font-semibold text-gray-800">{{ $kost->user->email }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <a href="#"
                            class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold py-3 rounded-2xl text-center block transition">
                            ✏️ Edit
                        </a>
                        <form method="POST" action="{{ route('admin.deleteKost', $kost->id) }}" class="w-full"
                            onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-2xl transition">
                                🗑️ Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
