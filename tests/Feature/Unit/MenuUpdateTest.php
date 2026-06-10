<?php

use App\Models\User;
use App\Models\Umkm;
use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

beforeEach(function () {
    $this->user = User::factory()->create([
        'role' => 'owner',
    ]);

    $this->umkm = Umkm::factory()->create([
        'user_id' => $this->user->id,
        'status_verifikasi' => 'approved',
    ]);

    $this->category = Category::factory()->create();

    if (!File::exists(public_path('menus'))) {
        File::makeDirectory(public_path('menus'));
    }
});

afterEach(function () {
    $files = glob(public_path('menus/*'));
    foreach ($files as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }
});

test('path 1: update menu tanpa mengupload gambar baru', function () {
    $menu = Menu::factory()->create([
        'umkm_id' => $this->umkm->id,
        'category_id' => $this->category->id,
        'nama_menu' => 'Bakso Original',
        'harga' => 10000,
        'gambar_menu' => 'menus/foto_lama.jpg',
    ]);

    $response = $this->actingAs($this->user)->put("/owner/menu/{$menu->id}", [
        'nama_menu' => 'Bakso Updated',
        'category_id' => $this->category->id,
        'harga' => 15000,
        'deskripsi' => 'Deskripsi baru',
    ]);

    $response->assertRedirect(route('owner.menu.index'));
    expect($menu->fresh()->nama_menu)->toBe('Bakso Updated');
    expect($menu->fresh()->gambar_menu)->toBe('menus/foto_lama.jpg');
});

test('path 2: update menu dengan gambar baru, gambar lama ada di disk', function () {
    $oldPath = public_path('menus/foto_lama.jpg');
    File::put($oldPath, 'fake-old-image-content');

    $menu = Menu::factory()->create([
        'umkm_id' => $this->umkm->id,
        'category_id' => $this->category->id,
        'nama_menu' => 'Bakso Original',
        'harga' => 10000,
        'gambar_menu' => 'menus/foto_lama.jpg',
    ]);

    $newImage = UploadedFile::fake()->image('foto_baru.jpg', 800, 600);

    $response = $this->actingAs($this->user)->put("/owner/menu/{$menu->id}", [
        'nama_menu' => 'Bakso Updated',
        'category_id' => $this->category->id,
        'harga' => 15000,
        'deskripsi' => 'Deskripsi baru',
        'gambar_menu' => $newImage,
    ]);

    $response->assertRedirect(route('owner.menu.index'));
    expect(File::exists($oldPath))->toBeFalse();
    expect($menu->fresh()->gambar_menu)->toContain('foto_baru');
});

test('path 3: update menu dengan gambar baru, gambar lama tidak ada di disk', function () {
    $menu = Menu::factory()->create([
        'umkm_id' => $this->umkm->id,
        'category_id' => $this->category->id,
        'nama_menu' => 'Bakso Original',
        'harga' => 10000,
        'gambar_menu' => 'menus/foto_hilang.jpg',
    ]);

    expect(File::exists(public_path('menus/foto_hilang.jpg')))->toBeFalse();

    $newImage = UploadedFile::fake()->image('foto_pengganti.jpg', 800, 600);

    $response = $this->actingAs($this->user)->put("/owner/menu/{$menu->id}", [
        'nama_menu' => 'Bakso Updated',
        'category_id' => $this->category->id,
        'harga' => 15000,
        'deskripsi' => 'Deskripsi baru',
        'gambar_menu' => $newImage,
    ]);

    $response->assertRedirect(route('owner.menu.index'));
    expect($menu->fresh()->gambar_menu)->toContain('foto_pengganti');
});
