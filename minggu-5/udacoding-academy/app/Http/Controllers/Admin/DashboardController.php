<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Course;
use App\Models\Mentor;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'kelas'       => Course::count(),
            'mentor'      => Mentor::count(),
            'peserta'     => User::where('role', 'peserta')->count(),
            'artikel'     => Article::count(),
            'enrollments' => DB::table('enrollments')->count(),
        ];

        $pendaftaranTerbaru = DB::table('enrollments')
            ->join('users', 'enrollments.user_id', '=', 'users.id')
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->select('users.name as nama_peserta', 'courses.judul as judul_kelas', 'enrollments.enrolled_at')
            ->orderByDesc('enrollments.enrolled_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendaftaranTerbaru'));
    }
}
