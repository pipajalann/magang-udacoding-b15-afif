<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mentor;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $roleFilter = trim((string) $request->query('role', ''));

        $users = User::query()
            ->when(in_array($roleFilter, ['admin', 'mentor', 'peserta'], true), fn ($q) => $q->where('role', $roleFilter))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'roleFilter'));
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Kamu tidak dapat mengubah role akunmu sendiri.');
        }

        $validated = $request->validate([
            'role' => ['required', 'in:admin,mentor,peserta'],
        ]);

        $mentorId = $user->mentor_id;
        if ($validated['role'] === 'mentor' && $mentorId === null) {
            // Hubungkan atau buat data mentor agar akun mentor langsung bisa mengelola kelas miliknya
            $mentor = Mentor::firstOrCreate(
                ['email' => $user->email],
                ['nama' => $user->name, 'spesialisasi' => 'Web Development', 'bio' => 'Mentor Udacoding Academy.']
            );
            $mentorId = $mentor->id;
        }

        $user->update([
            'role'      => $validated['role'],
            'mentor_id' => $validated['role'] === 'mentor' ? $mentorId : null,
        ]);

        return back()->with('sukses', "Role akun \"{$user->name}\" berhasil diubah menjadi {$validated['role']}.");
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Kamu tidak dapat menonaktifkan akunmu sendiri.');
        }

        $user->update(['is_active' => !$user->is_active]);
        $label = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('sukses', "Akun \"{$user->name}\" berhasil {$label}.");
    }
}
