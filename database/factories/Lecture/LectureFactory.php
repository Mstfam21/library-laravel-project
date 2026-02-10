<?php

namespace Database\Factories\Lecture;

use App\Models\Storage\Storage;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category\Category;
use App\Models\Lecture\Lecture;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class LectureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            'author' => $this->faker->name(),
            'storage_id' => Storage::inRandomOrder()->value('id'),
            'status' => 1
        ];
    }



    public function withCategories($count = 2){
        return $this->afterCreating(function (Lecture $lecture) use ($count) {
            $categories = Category::inRandomOrder()->limit($count)->pluck('id');

            $lecture->categories()->sync($categories);
        });
    }
}
