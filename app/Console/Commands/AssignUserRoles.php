<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AssignUserRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:assign-roles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign roles to users who do not have any roles and ensure roles exist';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Ensure Admin role exists
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $this->info("Admin role ensured: " . ($adminRole->wasRecentlyCreated ? 'created' : 'exists'));
        
        // Ensure Pengguna role exists
        $penggunaRole = Role::firstOrCreate(['name' => 'Pengguna']);
        $this->info("Pengguna role ensured: " . ($penggunaRole->wasRecentlyCreated ? 'created' : 'exists'));

        // Assign permissions to Pengguna role
        $userPermissions = [
            'dashboard',
            'diagnosa', 'diagnosa-create',
            'riwayat-list', 'riwayat-show',
        ];
        $permissions = Permission::whereIn('name', $userPermissions)->pluck('id')->all();
        if (!empty($permissions)) {
            $penggunaRole->syncPermissions($permissions);
            $this->info("Permissions assigned to Pengguna role: " . implode(', ', $userPermissions));
        } else {
            $this->warn("No permissions found to assign to Pengguna role.");
        }

        $users = User::all();
        $assignedCount = 0;

        foreach ($users as $user) {
            try {
                if (!$user->hasRole('Admin') && !$user->hasRole('Pengguna')) {
                    $user->assignRole('Pengguna');
                    $this->info("Assigned 'Pengguna' role to user: {$user->name}");
                    $assignedCount++;
                }
            } catch (\Exception $e) {
                $this->error("Error assigning role to user {$user->name}: " . $e->getMessage());
            }
        }

        $this->info("Total users assigned roles: {$assignedCount}");
        $this->info("Total users in system: " . $users->count());
        
        return 0;
    }
}
 