<?php

namespace App\Console\Command;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class SyncAdminAccountCommand extends Command
{
    protected $signature = 'app:sync-admin-account';

    protected $description = 'Create or update the default super admin account';

    public function handle(): int
    {
        if (! Schema::hasColumn('users', 'role')) {
            $this->error('The users.role column is missing. Run php artisan migrate first.');

            return self::FAILURE;
        }

        $email = 'admintest@gmail.com';
        $password = 'admintest123';

        $user = User::firstOrNew(['email' => $email]);
        $isNew = ! $user->exists;

        $user->name = 'Admin Test';
        $user->password = $password;
        $user->role = 'superadmin';
        $user->email_verified_at ??= now();
        $user->save();

        $this->info($isNew
            ? "Super admin created: {$email}"
            : "Super admin updated: {$email}");

        $this->line('Password: admintest123');

        return self::SUCCESS;
    }
}
