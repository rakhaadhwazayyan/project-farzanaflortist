<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_dapat_dibuka(): void
    {
        $this->get('/')->assertStatus(200);
    }

    public function test_pelanggan_tidak_bisa_membuka_panel_admin(): void
    {
        $user = User::create(['name' => 'Tes', 'email' => 't@t.test', 'role' => 'customer', 'password' => 'secret1']);

        $this->actingAs($user)->get('/admin/pesanan')->assertStatus(403);
        $this->actingAs($user)->get('/owner/laporan')->assertStatus(403);
    }

    public function test_owner_dapat_membuka_laporan(): void
    {
        $owner = User::create(['name' => 'Own', 'email' => 'o@t.test', 'role' => 'owner', 'password' => 'secret1']);

        $this->actingAs($owner)->get('/owner/laporan')->assertStatus(200);
    }
}
