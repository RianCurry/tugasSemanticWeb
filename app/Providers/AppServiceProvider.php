<?php

namespace App\Providers;

use App\Enums\RoleName;
use App\Models\Document;
use App\Models\Person;
use App\Models\User;
use App\Policies\DocumentPolicy;
use App\Policies\PersonPolicy;
use App\Policies\UserPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->registerRateLimiters();
        $this->registerAuthorization();
    }

    private function registerRateLimiters(): void
    {
        RateLimiter::for('login', function (Request $request): Limit {
            $key = Str::lower((string) $request->input('email')).'|'.$request->ip();

            return (new Limit(
                '',
                (int) config('pao.auth.login_max_attempts', 5),
                (int) config('pao.auth.login_decay_seconds', 60),
            ))->by($key);
        });

        RateLimiter::for('api', function (Request $request): Limit {
            $key = $request->user()?->getAuthIdentifier() ?? $request->ip();

            return Limit::perMinute((int) config('pao.auth.api_rate_per_minute', 60))
                ->by((string) $key);
        });

        RateLimiter::for('search', function (Request $request): Limit {
            $key = $request->user()?->getAuthIdentifier() ?? $request->ip();

            return Limit::perMinute((int) config('pao.search.rate_per_minute', 30))
                ->by('search:'.$key);
        });
    }

    private function registerAuthorization(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Document::class, DocumentPolicy::class);
        Gate::policy(Person::class, PersonPolicy::class);

        Gate::define('access-admin', fn (User $user): bool => $user->isAdmin());
        Gate::define('manage-users', fn (User $user): bool => $user->isAdmin() || $user->hasPermission('users.manage'));
        Gate::define('view-audit-logs', fn (User $user): bool => $user->isAdmin() || $user->hasPermission('audit-logs.view'));
        Gate::define('view-ontology', fn (User $user): bool => $user->isAdmin() || $user->hasPermission('ontology.view'));
        Gate::define('manage-sources', fn (User $user): bool => $user->isAdmin() || $user->hasPermission('sources.view'));
        Gate::define('view-system-status', fn (User $user): bool => $user->isAdmin() || $user->hasPermission('system.view'));
        Gate::define('search-citizens', fn (User $user): bool => $user->isActiveAccount());
    }
}
