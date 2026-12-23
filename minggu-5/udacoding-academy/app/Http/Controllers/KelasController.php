<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function index(Request $request): View
    {
        $kategoriAktif = trim((string) $request->query('kategori', ''));
        $cari          = trim((string) $request->query('cari', ''));
        $modeN1        = $request->query('mode') === 'n1';

        // withCount menghitung jumlah kelas terbit per kategori dalam 1 query
        $daftarKategori = Category::withCount([
            'courses' => fn ($q) => $q->published(),
        ])->orderBy('nama')->get();

        $query = Course::published()
            ->filter([
                'kategori' => $kategoriAktif,
                'cari'     => $cari,
            ])
            ->latest();

        // Mode normal memakai Eager Loading (with) untuk mencegah N+1 query.
        // Mode ?mode=n1 sengaja tidak memakai with() agar mudah dibandingkan di Laravel Debugbar.
        if (!$modeN1) {
            $query->with(['category', 'mentor', 'tags']);
        }

        $daftarKelas = $query->paginate(9)->withQueryString();

        return view('kelas.index', compact('daftarKelas', 'daftarKategori', 'kategoriAktif', 'cari', 'modeN1'));
    }

    /**
     * Route Model Binding otomatis mencari Course berdasarkan kolom slug.
     */
    public function show(Request $request, Course $course): View
    {
        if (!$course->is_published) {
            abort(404);
        }

        $course->load(['category', 'mentor', 'tags']);

        $sudahTerdaftar = $request->user()?->isPeserta()
            ? $request->user()->enrolledCourses()->where('course_id', $course->id)->exists()
            : false;

        $kelasTerkait = Course::published()
            ->with(['category', 'mentor', 'tags'])
            ->where('category_id', $course->category_id)
            ->where('id', '!=', $course->id)
            ->latest()
            ->take(3)
            ->get();

        return view('kelas.show', compact('course', 'kelasTerkait', 'sudahTerdaftar'));
    }
}
