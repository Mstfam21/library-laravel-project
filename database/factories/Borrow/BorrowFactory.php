<?php

namespace Database\Factories\Borrow;

use App\Models\Borrow\Borrow;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Member\Member;
use App\Models\Employee\Employee;
use App\Models\Hall\Hall;
use App\Models\Borrow\BorrowStatus;
use App\Models\Lecture\Lecture;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Borrow\Borrow>
 */
class BorrowFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'member_id' => Member::inRandomOrder()->first()->id ?? Member::factory(),
            'employee_id' => Employee::inRandomOrder()->first()->id ?? Employee::factory(),
            'hall_id' => Hall::inRandomOrder()->first()->id ?? Hall::factory(),
            'borrow_status_id' => 1,
            'due_date' =>  $this->faker->dateTimeBetween('+1 month', '+2 month'),
        ];
    }


    public function withLectures($count = 1){
        return $this->afterCreating(function (Borrow $borrow) use ($count) {
            $lectures = Lecture::inRandomOrder()->limit($count)->pluck('id');

            $borrow->lectures()->sync($lectures);
        });
    }
}

