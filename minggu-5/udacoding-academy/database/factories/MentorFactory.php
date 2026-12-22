<?php

namespace Database\Factories;

use App\Models\Mentor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mentor>
 */
class MentorFactory extends Factory
{
    protected $model = Mentor::class;

    public function definition(): array
    {
        $faker = fake('id_ID');
        $spesialisasi = [
            'Fullstack Web & Laravel',
            'Frontend & JavaScript',
            'Flutter Mobile App',
            'UI/UX Design & Figma',
            'Python Data & AI',
            'Backend API & MySQL',
        ];

        return [
            'nama'         => $faker->name(),
            'spesialisasi' => $faker->randomElement($spesialisasi),
            'email'        => $faker->unique()->safeEmail(),
            'bio'          => $faker->paragraph(2),
        ];
    }
}
