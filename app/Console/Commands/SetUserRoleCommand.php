<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;

/** New accounts are learners, so a fresh install needs this for its first admin. */
class SetUserRoleCommand extends Command
{
    protected $signature = 'user:role {email} {role : admin, responder, editor or learner}';

    protected $description = "Set a user's role";

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();
        $role = UserRole::tryFrom($this->argument('role'));

        if (! $user || ! $role) {
            $this->error($user ? 'Unknown role.' : 'No user has that email.');

            return self::FAILURE;
        }

        $user->role = $role;
        $user->save();
        $this->info("$user->email is now $role->value.");

        return self::SUCCESS;
    }
}
