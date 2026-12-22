<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $faker = fake('id_ID');
        $nama  = $faker->unique()->words(2, true);

        return [
            'nama'      => ucwords($nama),
            'slug'      => Str::slug($nama),
            'deskripsi' => $faker->sentence(12),
        ];
    }
}
