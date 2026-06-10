<?php

use App\Models\User;
use App\Models\Umkm;

beforeEach(function () {
    $this->user = User::factory()->create([
        'email' => 'owner@menugo.com',
        'password' => 'password123',
        'role' => 'owner',
    ]);

    Umkm::factory()->create([
        'user_id' => $this->user->id,
        'status_verifikasi' => 'approved',
    ]);
});

test('login dengan kredensial yang benar berhasil', function () {
    $response = $this->post('/login', [
        'email' => 'owner@menugo.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect('/dashboard');
    $this->assertAuthenticatedAs($this->user);
});

test('login dengan password salah gagal', function () {
    $response = $this->post('/login', [
        'email' => 'owner@menugo.com',
        'password' => 'salah123',
    ]);

    $response->assertStatus(302);
    $this->assertGuest();
});

test('login dengan email tidak terdaftar gagal', function () {
    $response = $this->post('/login', [
        'email' => 'tidakada@email.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(302);
    $this->assertGuest();
});
