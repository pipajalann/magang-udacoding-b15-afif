<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Category;
use App\Models\Course;
use App\Models\Mentor;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $cari       = trim((string) $request->query('cari', ''));
        $categoryId = (int) $request->query('category_id', 0);

        $daftarKategori = Category::orderBy('nama')->get();
        $jumlahSampah   = Course::onlyTrashed()->count();

        $courses = Course::with(['category', 'mentor', 'tags'])
            ->filter([
                'cari'        => $cari,
                'category_id' => $categoryId,
            ])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.courses.index', compact('courses', 'daftarKategori', 'cari', 'categoryId', 'jumlahSampah'));
    }

    public function create(): View
    {
        Gate::authorize('create', Course::class);
        $categories = Category::orderBy('nama')->get();
        $mentors    = Mentor::orderBy('nama')->get();
        $tags       = Tag::orderBy('nama')->get();

        return view('admin.courses.create', compact('categories', 'mentors', 'tags'));
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        Gate::authorize('create', Course::class);
        $validated = $request->validated();

        $pathGambar = null;
        if ($request->hasFile('gambar')) {
            $file       = $request->file('gambar');
            $namaAcak   = 'course_' . Str::random(20) . '.' . $file->extension();
            $pathGambar = $file->storeAs('courses', $namaAcak, 'public');
        }

        $course = Course::create([
            'category_id'  => $validated['category_id'],
            'mentor_id'    => $validated['mentor_id'] ?? null,
            'judul'        => $validated['judul'],
            'slug'         => Course::buatSlugUnik($validated['judul']),
            'harga'        => $validated['harga'],
            'level'        => $validated['level'],
            'deskripsi'    => $validated['deskripsi'],
            'gambar'       => $pathGambar,
            'is_published' => $request->boolean('is_published'),
        ]);

        $course->tags()->sync($validated['tags'] ?? []);

        return redirect()
            ->route('admin.courses.index')
            ->with('sukses', "Kelas \"{$course->judul}\" berhasil ditambahkan.");
    }

    public function show(Course $course): View
    {
        $course->load(['category', 'mentor', 'tags']);

        return view('admin.courses.show', compact('course'));
    }

    public function edit(Course $course): View
    {
        Gate::authorize('update', $course);
        $course->load('tags');
        $categories = Category::orderBy('nama')->get();
        $mentors    = Mentor::orderBy('nama')->get();
        $tags       = Tag::orderBy('nama')->get();

        return view('admin.courses.edit', compact('course', 'categories', 'mentors', 'tags'));
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        Gate::authorize('update', $course);
        $validated  = $request->validated();
        $pathGambar = $course->gambar;

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama dari storage sebelum menyimpan gambar baru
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
            'mentor_id'    => $validated['mentor_id'] ?? null,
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
            ->route('admin.courses.index')
            ->with('sukses', "Kelas \"{$course->judul}\" berhasil diperbarui.");
    }

    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('delete', $course);
        $judul = $course->judul;
        $course->delete(); // Soft delete (masuk halaman Sampah)

        return redirect()
            ->route('admin.courses.index')
            ->with('sukses', "Kelas \"{$judul}\" dipindahkan ke Sampah.");
    }

    /**
     * Halaman Sampah: menampilkan daftar kelas yang di-soft-delete.
     */
    public function trash(): View
    {
        $courses = Course::onlyTrashed()
            ->with(['category', 'mentor'])
            ->latest('deleted_at')
            ->paginate(10);

        return view('admin.courses.trash', compact('courses'));
    }

    /**
     * Mengembalikan kelas dari Sampah (restore).
     */
    public function restore(int $id): RedirectResponse
    {
        $course = Course::onlyTrashed()->findOrFail($id);
        $course->restore();

        return redirect()
            ->route('admin.courses.trash')
            ->with('sukses', "Kelas \"{$course->judul}\" berhasil dipulihkan.");
    }

    /**
     * Menghapus kelas secara permanen beserta file gambarnya.
     */
    public function forceDelete(int $id): RedirectResponse
    {
        $course = Course::onlyTrashed()->findOrFail($id);
        $judul  = $course->judul;

        if ($course->gambar && Storage::disk('public')->exists($course->gambar)) {
            Storage::disk('public')->delete($course->gambar);
        }

        $course->tags()->detach();
        $course->forceDelete();

        return redirect()
            ->route('admin.courses.trash')
            ->with('sukses', "Kelas \"{$judul}\" dihapus permanen.");
    }
}
