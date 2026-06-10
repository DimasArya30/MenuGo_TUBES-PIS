<?php

use App\Models\User;
use App\Models\Umkm;
use App\Models\Category;
use Illuminate\Http\UploadedFile;

beforeEach(function () {
    $this->user = User::factory()->create([
        'role' => 'owner',
    ]);
    $this->umkm = Umkm::factory()->create([
        'user_id' => $this->user->id,
        'status_verifikasi' => 'approved',
    ]);
    $this->category = Category::factory()->create();
});

test('tambah menu dengan semua input valid berhasil', function () {
    $response = $this->actingAs($this->user)->post('/owner/menu', [
        'nama_menu' => 'Bakso Urat Granat',
        'category_id' => $this->category->id,
        'harga' => 15000,
        'deskripsi' => 'Bakso urat dengan granat kenyal',
        'gambar_menu' => UploadedFile::fake()->image('bakso.jpg', 800, 600),
    ]);

    $response->assertRedirect(route('owner.menu.index'));
    $this->assertDatabaseHas('menus', [
        'nama_menu' => 'Bakso Urat Granat',
        'harga' => 15000,
    ]);
});

test('tambah menu tanpa nama menu gagal', function () {
    $response = $this->actingAs($this->user)->post('/owner/menu', [
        'nama_menu' => '',
        'category_id' => $this->category->id,
        'harga' => 15000,
        'gambar_menu' => UploadedFile::fake()->image('bakso.jpg'),
    ]);
    $response->assertSessionHasErrors(['nama_menu']);
});

test('tambah menu dengan harga bukan angka gagal', function () {
    $response = $this->actingAs($this->user)->post('/owner/menu', [
        'nama_menu' => 'Bakso',
        'category_id' => $this->category->id,
        'harga' => 'gratis',
        'gambar_menu' => UploadedFile::fake()->image('bakso.jpg'),
    ]);
    $response->assertSessionHasErrors(['harga']);
});

test('tambah menu dengan gambar bukan image gagal', function () {
    $response = $this->actingAs($this->user)->post('/owner/menu', [
        'nama_menu' => 'Bakso',
        'category_id' => $this->category->id,
        'harga' => 15000,
        'gambar_menu' => UploadedFile::fake()->create('dokumen.pdf', 100),
    ]);
    $response->assertSessionHasErrors(['gambar_menu']);
});
