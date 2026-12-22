<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

/**
 * Policy untuk Course:
 * - Admin  : boleh semua aksi (lihat, tambah, edit, hapus, restore).
 * - Mentor : hanya boleh mengedit kelas miliknya sendiri (mentor_id sama).
 * - Peserta: hanya boleh melihat.
 */
class CoursePolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Course $course): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Course $course): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isMentor()
            && $user->mentor_id !== null
            && $course->mentor_id === $user->mentor_id;
    }

    public function delete(User $user, Course $course): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, Course $course): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Course $course): bool
    {
        return $user->isAdmin();
    }
}
