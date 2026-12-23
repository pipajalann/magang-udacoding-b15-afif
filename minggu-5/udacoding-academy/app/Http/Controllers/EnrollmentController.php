<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Fitur Pendaftaran Kelas (enrollments) dan Halaman "Kelas Saya" untuk Peserta.
 */
class EnrollmentController extends Controller
{
    public function index(Request $request): View
    {
        $courses = $request->user()
            ->enrolledCourses()
            ->with(['category', 'mentor', 'tags'])
            ->orderByPivot('enrolled_at', 'desc')
            ->paginate(9);

        return view('peserta.kelas-saya', compact('courses'));
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        Gate::authorize('enroll-course');

        if (!$course->is_published) {
            abort(404);
        }

        $user = $request->user();
        if ($user->enrolledCourses()->where('course_id', $course->id)->exists()) {
            return back()->with('sukses', "Kamu sudah terdaftar di kelas \"{$course->judul}\".");
        }

        $user->enrolledCourses()->attach($course->id, ['enrolled_at' => now()]);

        return redirect()
            ->route('peserta.kelas-saya')
            ->with('sukses', "Berhasil mendaftar ke kelas \"{$course->judul}\"!");
    }

    public function destroy(Request $request, Course $course): RedirectResponse
    {
        Gate::authorize('enroll-course');

        $request->user()->enrolledCourses()->detach($course->id);

        return back()->with('sukses', "Pendaftaran di kelas \"{$course->judul}\" berhasil dibatalkan.");
    }
}
