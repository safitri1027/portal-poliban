<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /**
     * Admin dan Editor dapat melihat daftar berita/pengumuman.
     */
    public function viewAny(User $user): bool
    {
        return $this->canManage($user);
    }

    /**
     * Admin dan Editor dapat melihat detail postingan.
     */
    public function view(User $user, Post $post): bool
    {
        return $this->canManage($user);
    }

    /**
     * Admin dan Editor dapat membuat postingan.
     */
    public function create(User $user): bool
    {
        return $this->canManage($user);
    }

    /**
     * Admin dan Editor dapat mengubah postingan.
     */
    public function update(User $user, Post $post): bool
    {
        return $this->canManage($user);
    }

    /**
     * Admin dan Editor dapat menghapus postingan.
     */
    public function delete(User $user, Post $post): bool
    {
        return $this->canManage($user);
    }

    private function canManage(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_EDITOR], true);
    }
}
