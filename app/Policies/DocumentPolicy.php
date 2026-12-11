<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canView($user);
    }

    public function view(User $user, Document $document): bool
    {
        return $this->canView($user);
    }

    public function viewHistory(User $user, Document $document): bool
    {
        return $this->canView($user);
    }

    private function canView(User $user): bool
    {
        return $user->hasAnyRole([RoleName::Administrator, RoleName::Operator]);
    }
}
