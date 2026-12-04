<?php

namespace SOSEventsBV\Cms\Policies;

use App\Models\User;

class FaqPageQuestionPolicy
{
    public function viewAny(User $user)
    {
        return $user->hasRole(['admin', 'editor']);
    }

    public function view(User $user)
    {
        return $user->hasRole(['admin', 'editor']);
    }

    public function create(User $user)
    {
        return $user->hasRole(['admin', 'editor']);
    }

    public function update(User $user)
    {
        return $user->hasRole(['admin', 'editor']);
    }

    public function delete(User $user)
    {
        return $user->hasRole('admin');
    }

    public function deleteAny(User $user)
    {
        return $user->hasRole('admin');
    }
}
