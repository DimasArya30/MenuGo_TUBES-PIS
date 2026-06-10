<?php

use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create([
        'role' => 'admin_menugo',
    ]);
    User::factory()->create([
        'email' => 'owner@menugo.com',
    ]);
});

test('admin menambah user baru dengan data valid berhasil', function () {
    $response = $this->actingAs($this->admin)->post('/admin/users', [
        'name' => 'Dimas Arya',
        'email' => 'dimas@baru.com',
        'password' => '12345678',
        'password_confirmation' => '12345678',
        'role' => 'owner',
        'status' => 'approved',
    ]);
    $response->assertRedirect(route('admin.users.index'));
    $this->assertDatabaseHas('users', ['email' => 'dimas@baru.com']);
});

test('tambah user dengan email sudah terdaftar gagal', function () {
    $response = $this->actingAs($this->admin)->post('/admin/users', [
        'name' => 'Duplikat',
        'email' => 'owner@menugo.com',
        'password' => '12345678',
        'password_confirmation' => '12345678',
        'role' => 'owner',
        'status' => 'approved',
    ]);
    $response->assertSessionHasErrors(['email']);
});

test('tambah user dengan password kurang dari 8 karakter gagal', function () {
    $response = $this->actingAs($this->admin)->post('/admin/users', [
        'name' => 'Pendek',
        'email' => 'pendek@baru.com',
        'password' => '1234',
        'password_confirmation' => '1234',
        'role' => 'owner',
        'status' => 'approved',
    ]);
    $response->assertSessionHasErrors(['password']);
});

test('tambah user password tidak cocok gagal', function () {
    $response = $this->actingAs($this->admin)->post('/admin/users', [
        'name' => 'Tidak Cocok',
        'email' => 'tidakcocok@baru.com',
        'password' => '12345678',
        'password_confirmation' => '87654321',
        'role' => 'owner',
        'status' => 'approved',
    ]);
    $response->assertSessionHasErrors(['password']);
});

test('tambah user dengan role tidak valid gagal', function () {
    $response = $this->actingAs($this->admin)->post('/admin/users', [
        'name' => 'Wrong Role',
        'email' => 'wrong@baru.com',
        'password' => '12345678',
        'password_confirmation' => '12345678',
        'role' => 'customer',
        'status' => 'approved',
    ]);
    $response->assertSessionHasErrors(['role']);
});
