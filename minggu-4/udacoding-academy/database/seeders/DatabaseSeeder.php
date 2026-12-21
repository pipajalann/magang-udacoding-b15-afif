<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Course;
use App\Models\Mentor;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. User penulis artikel & admin
        $admin = User::factory()->create([
            'name'  => 'Afif Ananda Utama',
            'email' => 'admin@udacoding.test',
        ]);

        // 2. 5 Kategori utama
        $dataKategori = [
            ['nama' => 'Web Development',    'slug' => 'web',    'deskripsi' => 'Belajar HTML, CSS, JavaScript, PHP, MySQL, dan Laravel.'],
            ['nama' => 'Mobile Development', 'slug' => 'mobile', 'deskripsi' => 'Membangun aplikasi Android & iOS memakai Flutter dan Kotlin.'],
            ['nama' => 'UI/UX Design',       'slug' => 'uiux',   'deskripsi' => 'Riset pengguna, wireframe, design system, dan prototyping Figma.'],
            ['nama' => 'AI & Data',          'slug' => 'ai',     'deskripsi' => 'Pengolahan data Python, visualisasi, dan Machine Learning dasar.'],
            ['nama' => 'DevOps & Cloud',     'slug' => 'devops', 'deskripsi' => 'Git workflow, Linux server, deployment, dan CI/CD dasar.'],
        ];

        $categories = collect($dataKategori)->map(
            fn (array $item) => Category::create($item)
        );

        // 3. 6 Mentor (Faker locale id_ID)
        $mentors = Mentor::factory()->count(6)->create();

        // 4. Bonus: 6 Tags untuk relasi Many-to-Many Course <-> Tag
        $tags = collect(['Laravel', 'PHP 8', 'MySQL', 'Flutter', 'Figma', 'Python'])->map(
            fn (string $nama) => Tag::create([
                'nama' => $nama,
                'slug' => Str::slug($nama),
            ])
        );

        // 5. 30 Kelas terhubung ke kategori, mentor, dan 1-3 tag acak (tanpa membuat kategori/mentor ekstra)
        Course::factory()
            ->count(30)
            ->state(fn () => [
                'category_id' => $categories->random()->id,
                'mentor_id'   => $mentors->random()->id,
            ])
            ->create()
            ->each(function (Course $course) use ($tags) {
                $course->tags()->attach(
                    $tags->random(rand(1, 3))->pluck('id')->all()
                );
            });

        // 6. 20 Artikel (Faker locale id_ID)
        Article::factory()
            ->count(20)
            ->create([
                'user_id' => $admin->id,
            ]);
    }
}
