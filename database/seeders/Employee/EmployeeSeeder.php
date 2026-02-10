<?php

namespace Database\Seeders\Employee;

use App\Models\Employee\Employee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Employee::factory(20)->create();
        echo "Employees were created successfully!";
    }
}
