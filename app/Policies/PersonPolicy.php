<?php

namespace App\Policies;

use App\Models\Person;
use App\Models\User;

class PersonPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->hasPermission('persons.view');
    }

    public function view(User $user, Person $person): bool
    {
        return $user->isAdmin() || $user->hasPermission('persons.view');
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->hasPermission('persons.create');
    }

    public function update(User $user, Person $person): bool
    {
        return $user->isAdmin() || $user->hasPermission('persons.update');
    }

    public function delete(User $user, Person $person): bool
    {
        return $user->isAdmin() || $user->hasPermission('persons.delete');
    }
}
