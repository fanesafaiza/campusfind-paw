<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin CampusFind',
            'nim' => '0000000000',
            'no_wa' => '081234567890',
            'email' => 'admin@campusfind.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Mahasiswa Demo',
            'nim' => '108052530010',
            'no_wa' => '081298765432',
            'email' => 'mahasiswa@campusfind.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);

        User::factory(5)->create();

        $categories = ['Elektronik', 'Dompet & Kartu', 'Tumbler & Botol', 'Kunci', 'Lainnya'];
        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }

        Item::factory(20)->create();
    }
}
