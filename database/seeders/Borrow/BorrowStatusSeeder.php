<?php

namespace Database\Seeders\Borrow;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BorrowStatusSeeder extends Seeder
{
    public function run()
    {
        $statuses = 
        [
            'borrowed',
            'returned',
            'overdue'
        ];

        foreach ($statuses as $status) {
            DB::table('borrow_statuses')->updateOrInsert(
                ['name' => $status,]
            );
        }
    }
}