@extends('layouts.owner')

@section('title', 'Kelola Kamar')

@section('content')

    <div class="min-h-screen bg-gray-100 py-10">

        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- HEADER -->
            <div class="mb-8">
                <a href="{{ route('owner.home') }}"
                    class="text-green-600 hover:text-green-700 font-semibold mb-4 inline-block">
                    ← Kembali ke Dashboard
                </a>

                <div class="mt-4">
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-2">
                        Kelola Kamar
                    </h1>
                    @php
                        $kostsList = collect($kosts ?? []);
                        $selectedKost = $kost ?? ($kostsList->first() ?? null);
                    @endphp
                    @if ($selectedKost)
                        <p class="text-lg text-gray-500">
                            {{ $selectedKost->nama_kost }}
                        </p>
                    @endif
                </div>
            </div>

            <div class="mb-8 rounded-3xl bg-white p-6 shadow-lg">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Daftar Kost Saya</h2>
                        <p class="text-sm text-gray-500">Pilih Kost</p>
                    </div>
                </div>

                @if ($kostsList->isEmpty())
                    <p class="text-sm text-gray-500">Belum ada kost yang bisa dikelola.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($kostsList as $kostItem)
                            <a href="{{ route('kost.rooms', $kostItem->id) }}"
                                class="flex items-center justify-between rounded-2xl border px-4 py-4 transition {{ $selectedKost && $selectedKost->id === $kostItem->id ? 'border-green-500 bg-green-50' : 'border-gray-200 bg-white hover:border-green-400' }}">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $kostItem->nama_kost }}</p>
                                    <p class="text-sm text-gray-500">{{ $kostItem->alamat }}</p>
                                </div>
                                <span
                                    class="text-sm font-medium {{ $selectedKost && $selectedKost->id === $kostItem->id ? 'text-green-600' : 'text-gray-500' }}">
                                    {{ $selectedKost && $selectedKost->id === $kostItem->id ? 'Sedang Dipilih' : 'Kelola' }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            @if (!$selectedKost)
                <div class="bg-white rounded-3xl shadow-lg p-8 text-center">
                    <p class="text-gray-600">Belum ada kost yang bisa dikelola.</p>
                </div>
            @else
                <!-- INFO CARD -->
                <div class="bg-white rounded-3xl shadow-lg p-8 md:p-10 mb-8">

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-6">
                            <p class="text-sm text-blue-600 font-semibold mb-2">Total Kamar</p>
                            <h3 class="text-4xl font-bold text-blue-700">{{ $selectedKost->total_kamar }}</h3>
                        </div>

                        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-6">
                            <p class="text-sm text-green-600 font-semibold mb-2">Kamar Terisi</p>
                            <h3 class="text-4xl font-bold text-green-700">{{ $selectedKost->kamar_terisi }}</h3>
                        </div>

                        <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-2xl p-6">
                            <p class="text-sm text-yellow-600 font-semibold mb-2">Kamar Kosong</p>
                            <h3 class="text-4xl font-bold text-yellow-700">
                                {{ $selectedKost->total_kamar - $selectedKost->kamar_terisi }}
                            </h3>
                        </div>

                    </div>

                </div>

                <!-- FORM UPDATE KAMAR -->
                <div class="bg-white rounded-3xl shadow-lg p-8 md:p-10">

                    <h2 class="text-2xl font-bold text-gray-900 mb-6">
                        Update Jumlah Kamar
                    </h2>

                    <form action="{{ route('kost.rooms.update', $selectedKost->id) }}" method="POST" class="space-y-6">

                        @csrf
                        @method('PUT')

                        <!-- TOTAL KAMAR -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Total Kamar Tersedia <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <input type="number" name="total_kamar" min="1" max="999"
                                    value="{{ old('total_kamar', $selectedKost->total_kamar) }}"
                                    class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-green-500 text-lg @error('total_kamar') border-red-500 @enderror"
                                    required>
                            </div>

                            @error('total_kamar')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror

                            <p class="text-gray-500 text-sm mt-2">
                                Masukkan jumlah total kamar yang tersedia di kost Anda.
                            </p>
                        </div>

                        <!-- KAMAR TERISI -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Kamar Terisi <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <input type="number" name="kamar_terisi" min="0"
                                    value="{{ old('kamar_terisi', $selectedKost->kamar_terisi) }}"
                                    class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-green-500 text-lg @error('kamar_terisi') border-red-500 @enderror"
                                    required>
                            </div>

                            @error('kamar_terisi')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror

                            <p class="text-gray-500 text-sm mt-2">
                                Jumlah kamar yang sudah disewa atau terisi.
                            </p>
                        </div>

                        <!-- PROGRESS BAR -->
                        <div class="bg-gray-50 rounded-2xl p-6">
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-sm font-semibold text-gray-700">Tingkat Hunian</span>
                                <span class="text-lg font-bold text-green-600">
                                    <span
                                        id="occupancy-rate">{{ $selectedKost->total_kamar > 0 ? round(($selectedKost->kamar_terisi / $selectedKost->total_kamar) * 100) : 0 }}%</span>
                                </span>
                            </div>

                            <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                                <div id="occupancy-bar" class="bg-green-600 h-full rounded-full transition-all duration-300"
                                    style="width: {{ $selectedKost->total_kamar > 0 ? ($selectedKost->kamar_terisi / $selectedKost->total_kamar) * 100 : 0 }}%">
                                </div>
                            </div>
                        </div>

                        <!-- INFO -->
                        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4">
                            <p class="text-blue-700 text-sm">
                                💡 <strong>Tips:</strong> Perbarui informasi kamar secara berkala untuk mencerminkan data
                                real-time kost Anda.
                            </p>
                        </div>

                        <!-- BUTTON -->
                        <div class="pt-4 flex gap-4">

                            <button type="submit"
                                class="flex-1 bg-green-600 hover:bg-green-700 text-white py-5 rounded-2xl font-bold text-lg transition duration-200 shadow-lg">
                                Simpan Perubahan
                            </button>

                            <a href="{{ route('owner.home') }}"
                                class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-5 rounded-2xl font-bold text-lg transition duration-200 shadow-lg text-center">
                                Batal
                            </a>

                        </div>

                    </form>

                </div>
            @endif

        </div>

    </div>

    <script>
        // Real-time update occupancy rate and bar
        const totalKamarInput = document.querySelector('input[name="total_kamar"]');
        const kamarTerisiInput = document.querySelector('input[name="kamar_terisi"]');
        const occupancyRate = document.getElementById('occupancy-rate');
        const occupancyBar = document.getElementById('occupancy-bar');

        function updateOccupancy() {
            const total = parseInt(totalKamarInput.value) || 0;
            const terisi = parseInt(kamarTerisiInput.value) || 0;

            if (total > 0) {
                const rate = Math.round((terisi / total) * 100);
                occupancyRate.textContent = rate + '%';
                occupancyBar.style.width = rate + '%';
            } else {
                occupancyRate.textContent = '0%';
                occupancyBar.style.width = '0%';
            }
        }

        totalKamarInput.addEventListener('input', updateOccupancy);
        kamarTerisiInput.addEventListener('input', updateOccupancy);
    </script>

@endsection
