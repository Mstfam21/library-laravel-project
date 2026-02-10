<?php

namespace Database\Seeders\Lecture;

use App\Models\Lecture\Lecture;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LectureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Lecture::factory()->count(500)->withCategories(3)->create();
        echo "Lectures were created successfully!";
    }
}
