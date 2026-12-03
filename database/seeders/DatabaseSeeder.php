<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        Storage::deleteDirectory('products');
        Storage::makeDirectory('products');

        // \App\Models\Family::factory(10)->create();

        \App\Models\Family::factory()->create([
            'name' => 'Daniel Steven',
            'last_name' => 'Celis Paredes',
            'document_type' => '1',
            'document_number' => '87654321',
            'email' => 'Deliweb@gmail.com',
            'phone' => '987654321',
            'password' => bcrypt('12345678')
        ]);

        $this->call([
            FamilySeeder::class,
            OptionSeeder::class,
        ]);

        Product::factory(150)->create();
    }
}