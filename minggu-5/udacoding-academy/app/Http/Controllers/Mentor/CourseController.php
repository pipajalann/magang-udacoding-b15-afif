<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Category;
use App\Models\Course;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Panel Mentor untuk melihat dan mengedit HANYA kelas miliknya sendiri (dijaga CoursePolicy).
 */
class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $courses = Course::with(['category', 'mentor', 'tags'])
            ->when(!$user->isAdmin(), fn ($q) => $q->where('mentor_id', $user->mentor_id ?? 0))
            ->latest()
            ->paginate(10);

        return view('mentor.courses.index', compact('courses'));
    }

    public function edit(Course $course): View
    {
        // Memeriksa CoursePolicy::update -> 403 jika bukan kelas milik mentor ini
        Gate::authorize('update', $course);

        $course->load('tags');
        $categories = Category::orderBy('nama')->get();
        $tags       = Tag::orderBy('nama')->get();

        return view('mentor.courses.edit', compact('course', 'categories', 'tags'));
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        Gate::authorize('update', $course);

        $validated  = $request->validated();
        $pathGambar = $course->gambar;

        if ($request->hasFile('gambar')) {
            if ($course->gambar && Storage::disk('public')->exists($course->gambar)) {
                Storage::disk('public')->delete($course->gambar);
            }
            $file       = $request->file('gambar');
            $namaAcak   = 'course_' . Str::random(20) . '.' . $file->extension();
            $pathGambar = $file->storeAs('courses', $namaAcak, 'public');
        }

        $slugBaru = $course->judul !== $validated['judul']
            ? Course::buatSlugUnik($validated['judul'], $course->id)
            : $course->slug;

        $course->update([
            'category_id'  => $validated['category_id'],
            'judul'        => $validated['judul'],
            'slug'         => $slugBaru,
            'harga'        => $validated['harga'],
            'level'        => $validated['level'],
            'deskripsi'    => $validated['deskripsi'],
            'gambar'       => $pathGambar,
            'is_published' => $request->boolean('is_published'),
        ]);

        $course->tags()->sync($validated['tags'] ?? []);

        return redirect()
            ->route('mentor.courses.index')
            ->with('sukses', "Kelas milikmu \"{$course->judul}\" berhasil diperbarui.");
    }
}
