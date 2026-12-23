<?php

namespace App\Console\Commands;

use App\Enums\RoleName;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class BootstrapSuperAdmin extends Command
{
    protected $signature = 'pao:bootstrap-admin
        {--name= : Nama admin}
        {--email= : Email admin}
        {--password= : Password (gunakan env/secret manager; jangan commit)}';

    protected $description = 'Inisialisasi admin pertama secara aman (deployment/server-only)';

    public function handle(): int
    {
        $name = (string) ($this->option('name') ?: env('PAO_ADMIN_NAME', ''));
        $email = (string) ($this->option('email') ?: env('PAO_ADMIN_EMAIL', ''));
        $password = (string) ($this->option('password') ?: env('PAO_ADMIN_PASSWORD', ''));

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:12'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }
            $this->line('Contoh: PAO_ADMIN_NAME=... PAO_ADMIN_EMAIL=... PAO_ADMIN_PASSWORD=... php artisan pao:bootstrap-admin');

            return self::FAILURE;
        }

        $role = Role::query()->where('name', RoleName::Admin->value)->firstOrFail();

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->fill([
            'name' => $name,
            'password' => Hash::make($password),
            'account_status' => 'active',
            'email_verified_at' => now(),
        ]);
        $user->save();
        $user->roles()->syncWithoutDetaching([$role->id]);

        $this->info('Admin berhasil diinisialisasi: '.$email);

        return self::SUCCESS;
    }
}
