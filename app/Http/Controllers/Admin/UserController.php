<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        Gate::authorize('manage-users');

        $perPage = min(max((int) $request->integer('per_page', 25), 1), 100);

        $users = User::query()
            ->with('roles')
            ->orderBy('name')
            ->paginate($perPage);

        return UserResource::collection($users);
    }
}
