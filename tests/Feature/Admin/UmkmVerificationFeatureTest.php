<?php

use App\Models\User;
use App\Models\Umkm;

beforeEach(function () {
    $this->admin = User::factory()->create([
        'role' => 'admin_menugo',
    ]);
});

test('admin menyetujui UMKM yang statusnya pending', function () {
    $umkm = Umkm::factory()->create([
        'status_verifikasi' => 'pending',
        'nama_umkm' => 'Warung Bakso Pak Joni',
    ]);

    $response = $this->actingAs($this->admin)
        ->post("/admin/verifikasi/{$umkm->id}/approve");

    $response->assertRedirect();
    expect($umkm->fresh()->status_verifikasi)->toBe('approved');
});

test('admin menolak UMKM yang statusnya pending', function () {
    $umkm = Umkm::factory()->create([
        'status_verifikasi' => 'pending',
        'nama_umkm' => 'Warung Kopi Abal-Abal',
    ]);

    $response = $this->actingAs($this->admin)
        ->post("/admin/verifikasi/{$umkm->id}/reject");

    $response->assertRedirect();
    expect($umkm->fresh()->status_verifikasi)->toBe('rejected');
});
