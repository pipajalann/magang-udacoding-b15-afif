<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Course;
use App\Models\Mentor;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. 5 Kategori utama
        $dataKategori = [
            ['nama' => 'Web Development',    'slug' => 'web',    'deskripsi' => 'Belajar HTML, CSS, JavaScript, PHP, MySQL, dan Laravel.'],
            ['nama' => 'Mobile Development', 'slug' => 'mobile', 'deskripsi' => 'Membangun aplikasi Android & iOS memakai Flutter dan Kotlin.'],
            ['nama' => 'UI/UX Design',       'slug' => 'uiux',   'deskripsi' => 'Riset pengguna, wireframe, design system, dan prototyping Figma.'],
            ['nama' => 'AI & Data',          'slug' => 'ai',     'deskripsi' => 'Pengolahan data Python, visualisasi, dan Machine Learning dasar.'],
            ['nama' => 'DevOps & Cloud',     'slug' => 'devops', 'deskripsi' => 'Git workflow, Linux server, deployment, dan CI/CD dasar.'],
        ];

        $categories = collect($dataKategori)->map(fn (array $item) => Category::create($item));

        // 2. 6 Mentor (Mentor #1 khusus terhubung ke akun demo mentor@udacoding.test)
        $mentorUtama = Mentor::create([
            'nama'         => 'Budi Mentor Utama',
            'spesialisasi' => 'Fullstack Web & Laravel',
            'email'        => 'mentor@udacoding.test',
            'bio'          => 'Mentor utama Web Development & Laravel di Udacoding Academy.',
        ]);
        $mentors = collect([$mentorUtama])->merge(Mentor::factory()->count(5)->create());

        // 3. Akun Demo 3 Role (semua password: password123, sudah terverifikasi)
        $admin = User::create([
            'name'              => 'Afif Admin',
            'email'             => 'admin@udacoding.test',
            'password'          => Hash::make('password123'),
            'role'              => 'admin',
            'is_active'         => true,
            'email_verified_at' => now(),
        ]);

        $mentorUser = User::create([
            'name'              => $mentorUtama->nama,
            'email'             => 'mentor@udacoding.test',
            'password'          => Hash::make('password123'),
            'role'              => 'mentor',
            'is_active'         => true,
            'mentor_id'         => $mentorUtama->id,
            'email_verified_at' => now(),
        ]);

        $pesertaDemo = User::create([
            'name'              => 'Rani Peserta',
            'email'             => 'peserta@udacoding.test',
            'password'          => Hash::make('password123'),
            'role'              => 'peserta',
            'is_active'         => true,
            'email_verified_at' => now(),
        ]);

        // Tambahan 4 akun peserta contoh agar tabel manajemen user ramai
        User::factory()->count(4)->create([
            'role'      => 'peserta',
            'is_active' => true,
        ]);

        // 4. 6 Tags (Many-to-Many)
        $tags = collect(['Laravel', 'PHP 8', 'MySQL', 'Flutter', 'Figma', 'Python'])->map(
            fn (string $nama) => Tag::create(['nama' => $nama, 'slug' => Str::slug($nama)])
        );

        // 5. 30 Kelas (6 kelas pertama pasti milik Mentor Utama agar mudah diuji Policy-nya)
        $courses = Course::factory()
            ->count(30)
            ->state(fn () => [
                'category_id' => $categories->random()->id,
                'mentor_id'   => $mentors->random()->id,
            ])
            ->create();

        $courses->take(6)->each(function (Course $course) use ($mentorUtama) {
            $course->update([
                'mentor_id'    => $mentorUtama->id,
                'is_published' => true,
            ]);
        });

        $courses->each(function (Course $course) use ($tags) {
            $course->tags()->attach($tags->random(rand(1, 3))->pluck('id')->all());
        });

        // 6. 20 Artikel (6 milik mentor demo, 14 milik admin)
        Article::factory()->count(6)->create(['user_id' => $mentorUser->id]);
        Article::factory()->count(14)->create(['user_id' => $admin->id]);

        // 7. 2 Enrollment awal untuk peserta demo agar halaman "Kelas Saya" langsung terisi
        $courses->where('is_published', true)->take(2)->each(function (Course $course) use ($pesertaDemo) {
            $pesertaDemo->enrolledCourses()->attach($course->id, ['enrolled_at' => now()]);
        });
    }
}
