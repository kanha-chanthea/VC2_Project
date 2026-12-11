<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Role as SpatieRole;

class SyncUserRoles extends Command
{
    protected $signature = 'app:sync-user-roles';
    protected $description = 'Sync all users role_id to Spatie model_has_roles pivot table';

    public function handle(): int
    {
        $users = User::withoutGlobalScope('not_deleted')->get();
        $count = 0;

        foreach ($users as $user) {
            if (!$user->role_id) {
                $this->warn("User #{$user->id} ({$user->email}) has no role_id — skipping.");
                continue;
            }

            $spatieRole = SpatieRole::find($user->role_id);

            if (!$spatieRole) {
                $this->warn("User #{$user->id} ({$user->email}) has role_id={$user->role_id} but role not found — skipping.");
                continue;
            }

            $user->syncRoles([$spatieRole->name]);
            $this->info("User #{$user->id} ({$user->email}) synced to role '{$spatieRole->name}'.");
            $count++;
        }

        $this->newLine();
        $this->info("Done! {$count} user(s) synced.");

        return Command::SUCCESS;
    }
}
