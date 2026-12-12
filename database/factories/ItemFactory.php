<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first()?->id ?? User::factory(),
            'category_id' => Category::inRandomOrder()->first()?->id ?? 1,
            'type' => fake()->randomElement(['hilang', 'temuan']),
            'title' => fake()->randomElement([
                'Tumbler Corkcicle Hitam', 'Flashdisk SanDisk 32GB',
                'Dompet Kulit Coklat', 'Kunci Motor Honda',
                'Kacamata Frame Hitam', 'Charger Laptop Asus'
            ]),
            'description' => fake()->sentence(12),
            'location' => fake()->randomElement([
                'Gedung Rektorat Lt. 1', 'Kantin Pusat', 'Perpustakaan',
                'Lab Komputer 2', 'Parkiran Motor Selatan'
            ]),
            'date_occurred' => fake()->dateTimeBetween('-14 days', 'now')->format('Y-m-d'),
            'status' => 'open',
        ];
    }
}
