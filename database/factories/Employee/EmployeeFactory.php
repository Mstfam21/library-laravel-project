<?php

namespace Database\Factories\Employee;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'username' => $this->faker->regexify('[0-9]{10}'),
            'employee_number' => $this->faker->regexify('[0-9]{6}'),
            'email' => $this->faker->unique()->safeEmail(),
            'address' => $this->faker->address()
        ];
    }
}
