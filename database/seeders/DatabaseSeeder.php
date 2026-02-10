<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\Borrow\BorrowSeeder;
use Database\Seeders\Borrow\BorrowStatusSeeder;
use Database\Seeders\Category\CategorySeeder;
use Database\Seeders\Employee\EmployeeSeeder;
use Database\Seeders\Hall\HallSeeder;
use Database\Seeders\Lecture\LectureSeeder;
use Database\Seeders\Member\MemberSeeder;
use Database\Seeders\Storage\StorageSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);


        $this->call(HallSeeder::class);
        $this->call(StorageSeeder::class);
        $this->call(EmployeeSeeder::class);
        $this->call(MemberSeeder::class);
        $this->call(CategorySeeder::class);
        $this->call(LectureSeeder::class);
        $this->call(BorrowStatusSeeder::class);
        $this->call(BorrowSeeder::class);
    }
}
