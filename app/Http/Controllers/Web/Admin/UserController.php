<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manage-users');

        $users = User::query()
            ->with('roles')
            ->orderBy('name')
            ->paginate(25);

        return view('admin.users', ['users' => $users]);
    }
}
