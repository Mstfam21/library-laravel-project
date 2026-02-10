<?php

namespace Database\Seeders\Hall;

use App\Models\Hall\Hall;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HallSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Hall::factory(10)->create();
        echo "Halls were created successfully!";
    }
}
