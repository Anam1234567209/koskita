<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('fasilitas', 'category')) {
            Schema::table('fasilitas', function (Blueprint $table) {
                $table->string('category', 100)->default('Fasilitas Kamar')->after('name');
            });

            return;
        }

        if (DB::connection()->getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("ALTER TABLE fasilitas MODIFY category VARCHAR(100) NOT NULL DEFAULT 'Fasilitas Kamar'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('fasilitas', 'category')) {
            return;
        }

        if (DB::connection()->getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("ALTER TABLE fasilitas MODIFY category ENUM(
            'Fasilitas Kamar',
            'Fasilitas Umum',
            'Fasilitas Kamar Mandi',
            'Keamanan',
            'Parkiran & Transportasi',
            'Utilitas',
            'Layanan Tambahan',
            'Lingkungan & Akses',
            'Aturan Kost'
        ) NOT NULL DEFAULT 'Fasilitas Kamar'");
    }
};
