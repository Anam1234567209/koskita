<?php

namespace Database\Seeders;

use App\Models\fasilitas;
use App\Models\OwnerRequest;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password')]
        );

        if (OwnerRequest::count() === 0) {
            OwnerRequest::factory(5)->pending()->create();
            OwnerRequest::factory(3)->approved()->create();
            OwnerRequest::factory(2)->rejected()->create();
        }

        $fasilitasList = [
            ['name' => 'Kasur', 'category' => 'Fasilitas Kamar'],
            ['name' => 'Spring bed', 'category' => 'Fasilitas Kamar'],
            ['name' => 'Bantal & guling', 'category' => 'Fasilitas Kamar'],
            ['name' => 'Lemari pakaian', 'category' => 'Fasilitas Kamar'],
            ['name' => 'Meja belajar', 'category' => 'Fasilitas Kamar'],
            ['name' => 'Kursi', 'category' => 'Fasilitas Kamar'],
            ['name' => 'Cermin', 'category' => 'Fasilitas Kamar'],
            ['name' => 'AC', 'category' => 'Fasilitas Kamar'],
            ['name' => 'Kipas angin', 'category' => 'Fasilitas Kamar'],
            ['name' => 'TV', 'category' => 'Fasilitas Kamar'],
            ['name' => 'WiFi', 'category' => 'Fasilitas Kamar'],
            ['name' => 'Stop kontak tambahan', 'category' => 'Fasilitas Kamar'],
            ['name' => 'Lampu belajar', 'category' => 'Fasilitas Kamar'],
            ['name' => 'Jendela', 'category' => 'Fasilitas Kamar'],
            ['name' => 'Balkon', 'category' => 'Fasilitas Kamar'],
            ['name' => 'Kamar mandi dalam', 'category' => 'Fasilitas Kamar'],
            ['name' => 'Shower', 'category' => 'Fasilitas Kamar'],
            ['name' => 'Water heater', 'category' => 'Fasilitas Kamar'],
            ['name' => 'Closet duduk', 'category' => 'Fasilitas Kamar'],
            ['name' => 'Closet jongkok', 'category' => 'Fasilitas Kamar'],
            ['name' => 'Wastafel', 'category' => 'Fasilitas Kamar'],
            ['name' => 'Dapur bersama', 'category' => 'Fasilitas Umum'],
            ['name' => 'Ruang tamu', 'category' => 'Fasilitas Umum'],
            ['name' => 'Ruang makan', 'category' => 'Fasilitas Umum'],
            ['name' => 'Area santai', 'category' => 'Fasilitas Umum'],
            ['name' => 'Taman', 'category' => 'Fasilitas Umum'],
            ['name' => 'Tempat jemur', 'category' => 'Fasilitas Umum'],
            ['name' => 'Mesin cuci', 'category' => 'Fasilitas Umum'],
            ['name' => 'Laundry', 'category' => 'Fasilitas Umum'],
            ['name' => 'Dispenser air', 'category' => 'Fasilitas Umum'],
            ['name' => 'Kulkas bersama', 'category' => 'Fasilitas Umum'],
            ['name' => 'Microwave', 'category' => 'Fasilitas Umum'],
            ['name' => 'Kompor', 'category' => 'Fasilitas Umum'],
            ['name' => 'Rice cooker', 'category' => 'Fasilitas Umum'],
            ['name' => 'Kamar mandi luar', 'category' => 'Fasilitas Kamar Mandi'],
            ['name' => 'Shower', 'category' => 'Fasilitas Kamar Mandi'],
            ['name' => 'Bathtub', 'category' => 'Fasilitas Kamar Mandi'],
            ['name' => 'Air panas', 'category' => 'Fasilitas Kamar Mandi'],
            ['name' => 'Air dingin', 'category' => 'Fasilitas Kamar Mandi'],
            ['name' => 'Toilet duduk', 'category' => 'Fasilitas Kamar Mandi'],
            ['name' => 'Toilet jongkok', 'category' => 'Fasilitas Kamar Mandi'],
            ['name' => 'Ventilasi baik', 'category' => 'Fasilitas Kamar Mandi'],
            ['name' => 'CCTV', 'category' => 'Keamanan'],
            ['name' => 'Satpam', 'category' => 'Keamanan'],
            ['name' => 'Akses 24 jam', 'category' => 'Keamanan'],
            ['name' => 'Gerbang otomatis', 'category' => 'Keamanan'],
            ['name' => 'Kunci kamar', 'category' => 'Keamanan'],
            ['name' => 'Smart lock', 'category' => 'Keamanan'],
            ['name' => 'Penjaga kost', 'category' => 'Keamanan'],
            ['name' => 'Area khusus wanita', 'category' => 'Keamanan'],
            ['name' => 'Parkir motor', 'category' => 'Parkiran & Transportasi'],
            ['name' => 'Parkir mobil', 'category' => 'Parkiran & Transportasi'],
            ['name' => 'Parkir sepeda', 'category' => 'Parkiran & Transportasi'],
            ['name' => 'Garasi', 'category' => 'Parkiran & Transportasi'],
            ['name' => 'Dekat halte', 'category' => 'Parkiran & Transportasi'],
            ['name' => 'Dekat stasiun', 'category' => 'Parkiran & Transportasi'],
            ['name' => 'Dekat kampus', 'category' => 'Parkiran & Transportasi'],
            ['name' => 'Listrik termasuk', 'category' => 'Utilitas'],
            ['name' => 'Token listrik pribadi', 'category' => 'Utilitas'],
            ['name' => 'Air termasuk', 'category' => 'Utilitas'],
            ['name' => 'WiFi cepat', 'category' => 'Utilitas'],
            ['name' => 'Internet fiber', 'category' => 'Utilitas'],
            ['name' => 'Backup listrik', 'category' => 'Utilitas'],
            ['name' => 'Cleaning service', 'category' => 'Layanan Tambahan'],
            ['name' => 'Laundry', 'category' => 'Layanan Tambahan'],
            ['name' => 'Ganti sprei', 'category' => 'Layanan Tambahan'],
            ['name' => 'Pengelolaan sampah', 'category' => 'Layanan Tambahan'],
            ['name' => 'Paket dititipkan', 'category' => 'Layanan Tambahan'],
            ['name' => 'Maintenance cepat', 'category' => 'Layanan Tambahan'],
            ['name' => 'Dekat minimarket', 'category' => 'Lingkungan & Akses'],
            ['name' => 'Dekat rumah makan', 'category' => 'Lingkungan & Akses'],
            ['name' => 'Dekat kampus', 'category' => 'Lingkungan & Akses'],
            ['name' => 'Dekat kantor', 'category' => 'Lingkungan & Akses'],
            ['name' => 'Dekat rumah sakit', 'category' => 'Lingkungan & Akses'],
            ['name' => 'Dekat tempat ibadah', 'category' => 'Lingkungan & Akses'],
            ['name' => 'Boleh membawa tamu', 'category' => 'Aturan Kost'],
            ['name' => 'Boleh pasangan berkunjung', 'category' => 'Aturan Kost'],
            ['name' => 'Jam malam', 'category' => 'Aturan Kost'],
            ['name' => 'Bebas 24 jam', 'category' => 'Aturan Kost'],
            ['name' => 'Boleh memasak', 'category' => 'Aturan Kost'],
            ['name' => 'Boleh membawa hewan', 'category' => 'Aturan Kost'],
            ['name' => 'Tidak merokok', 'category' => 'Aturan Kost'],
        ];

        foreach ($fasilitasList as $item) {
            fasilitas::firstOrCreate([
                'name' => $item['name'],
                'category' => $item['category'],
            ]);
        }
    }
}
