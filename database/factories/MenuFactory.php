<?php

namespace Database\Factories;

use App\Models\Menu;
use App\Models\Umkm;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class MenuFactory extends Factory
{
    protected $model = Menu::class;

    public function definition(): array
    {
        return [
            'umkm_id' => Umkm::factory(),
            'category_id' => Category::factory(),
            'nama_menu' => fake()->word() . ' ' . fake()->word(),
            'harga' => fake()->numberBetween(5000, 50000),
            'deskripsi_menu' => fake()->sentence(),
            'gambar_menu' => 'menus/default.jpg',
            'is_available' => true,
        ];
    }
}
