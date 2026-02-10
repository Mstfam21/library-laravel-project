<?php

namespace Database\Seeders\Borrow;

use App\Models\Borrow\Borrow;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BorrowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Borrow::factory(100)->withLectures(1)->create();
        echo "Borrows were created successfully!";

    }
}
