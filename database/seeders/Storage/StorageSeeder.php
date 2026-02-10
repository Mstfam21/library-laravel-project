<?php

namespace Database\Seeders\Storage;

use App\Models\Storage\Storage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StorageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Storage::factory(20)->create();
        echo "Storages were created successfully!";
    }
}
