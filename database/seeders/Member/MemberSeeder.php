<?php

namespace Database\Seeders\Member;

use App\Models\Member\Member;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Member::factory(50)->create();
        echo "Members were created successfully!";
    }
}
