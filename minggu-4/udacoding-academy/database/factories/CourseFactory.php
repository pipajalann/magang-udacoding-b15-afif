<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Course;
use App\Models\Mentor;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        $faker = fake('id_ID');

        $awalan = ['Bootcamp', 'Kelas Intensif', 'Fundamental', 'Mastering', 'Workshop', 'Praktik'];
        $topik  = [
            'Laravel 13', 'PHP 8 & OOP', 'MySQL & Eloquent', 'HTML & CSS Responsif',
            'JavaScript Modern', 'REST API', 'Flutter Android', 'UI/UX Figma',
            'Design System', 'Python Data', 'Git & GitHub Tim', 'Backend Security',
        ];
        $akhiran = ['untuk Pemula', 'Berbasis Proyek', 'Siap Kerja', 'Edisi Batch 15', 'dari Nol', 'Modern'];

        $judul = $faker->randomElement($awalan) . ' '
            . $faker->randomElement($topik) . ' '
            . $faker->randomElement($akhiran) . ' #'
            . $faker->unique()->numberBetween(1, 999);

        return [
            'category_id'  => Category::factory(),
            'mentor_id'    => Mentor::factory(),
            'judul'        => $judul,
            'slug'         => Str::slug($judul),
            'harga'        => $faker->randomElement([0, 350000, 750000, 1200000, 1500000, 1850000, 2200000, 2500000]),
            'level'        => $faker->randomElement(['Pemula', 'Menengah', 'Mahir']),
            'deskripsi'    => implode("\n\n", $faker->paragraphs(3)),
            'gambar'       => null,
            'is_published' => $faker->boolean(90),
        ];
    }
}
