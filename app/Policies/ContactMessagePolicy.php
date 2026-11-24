<?php

namespace App\Policies;

use App\Models\ContactMessage;
use App\Models\User;

class ContactMessagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'manager', 'staff']);
    }

    public function view(User $user, ContactMessage $message): bool
    {
        return $user->hasAnyRole(['admin', 'manager', 'staff']);
    }

    public function delete(User $user, ContactMessage $message): bool
    {
        return $user->hasAnyRole(['admin', 'manager']);
    }
}
