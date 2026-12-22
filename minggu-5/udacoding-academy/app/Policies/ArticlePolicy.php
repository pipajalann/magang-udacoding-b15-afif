<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

/**
 * Policy untuk Article:
 * - Admin  : boleh mengelola semua artikel.
 * - Mentor : boleh membuat & mengelola artikel miliknya sendiri.
 */
class ArticlePolicy
{
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isMentor();
    }

    public function update(User $user, Article $article): bool
    {
        return $user->isAdmin() || ($user->isMentor() && $article->user_id === $user->id);
    }

    public function delete(User $user, Article $article): bool
    {
        return $user->isAdmin() || ($user->isMentor() && $article->user_id === $user->id);
    }
}
