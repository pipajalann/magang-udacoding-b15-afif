<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition(): array
    {
        $faker = fake('id_ID');

        $tema = [
            'Tips Belajar Laravel', 'Panduan Migration & Seeder', 'Mengenal Relasi Eloquent',
            'Cara Atasi N+1 Query', 'Dasar Keamanan Web Modern', 'Belajar Git untuk Tim',
            'Mendesain Database MySQL', 'Optimasi Tampilan CSS Murni', 'Persiapan Portofolio Developer',
            'Memahami MVC dan Blade',
        ];

        $judul = $faker->randomElement($tema) . ' Bagian ' . $faker->unique()->numberBetween(1, 500);

        return [
            'user_id'      => User::factory(),
            'judul'        => $judul,
            'slug'         => Str::slug($judul),
            'isi'          => implode("\n\n", $faker->paragraphs(4)),
            'published_at' => $faker->dateTimeBetween('-60 days', 'now'),
        ];
    }
}
