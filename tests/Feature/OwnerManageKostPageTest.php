<?php

namespace Tests\Feature;

use App\Models\Kost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerManageKostPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_open_manage_kost_page_without_errors(): void
    {
        $owner = User::factory()->create([
            'name' => 'Owner Test',
            'email' => 'owner@example.com',
            'role' => 'owner',
        ]);

        Kost::create([
            'user_id' => $owner->id,
            'nama_kost' => 'Kost Test',
            'alamat' => 'Jl. Test No. 1',
            'deskripsi' => 'Deskripsi test',
            'harga' => 700000,
            'total_kamar' => 10,
            'kamar_terisi' => 2,
            'jenis_kost' => 'putra',
            'thumbnail' => 'kost-thumbnail/test.jpg',
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($owner)->get('/owner/kelola-kost');

        $response->assertOk();
        $response->assertSee('Kost Saya');
    }

    public function test_owner_can_open_manage_kamar_page_without_errors(): void
    {
        $owner = User::factory()->create([
            'name' => 'Owner Test 2',
            'email' => 'owner2@example.com',
            'role' => 'owner',
        ]);

        $kost = Kost::create([
            'user_id' => $owner->id,
            'nama_kost' => 'Kost Test 2',
            'alamat' => 'Jl. Test No. 2',
            'deskripsi' => 'Deskripsi test 2',
            'harga' => 800000,
            'total_kamar' => 8,
            'kamar_terisi' => 3,
            'jenis_kost' => 'putri',
            'thumbnail' => 'kost-thumbnail/test2.jpg',
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($owner)->get('/owner/kelola-kamar');

        $response->assertOk();
        $response->assertSee('Daftar Kost Saya');
        $response->assertSee('Pilih Kost');
        $response->assertSee($kost->nama_kost);
        $response->assertSee(route('kost.rooms', $kost->id));
    }
}
