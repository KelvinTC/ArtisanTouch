<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Model::unguard();

        // User

        /** @var User $user */
        $user = User::query()->create([
            'name' => 'Root',
            'last_name' => 'System',
            'email' => 'root@system',
            'phone' => '263771111111',
            'password' => Hash::make('password'),
            'two_factor' => 'disabled',
            'password_expiry_days' => '365',
            'password_reset' => null,
            'password_last_changed' => now()
        ]);

        // Roles Permissions

        collect([

            'manage-users',
            'manage-configuration',

        ])->each(function ($permission){

            /** @var Role $admin */
            $admin = Role::query()->create([
                'name' => $permission,
            ]);

            $admin->givePermissionTo(Permission::query()->create([
                'name' => $permission
            ]));
        });

        $user->assignRole(Role::all());


        Artisan::call('seed:system');
        Artisan::call('seed:reports');

    }
}
