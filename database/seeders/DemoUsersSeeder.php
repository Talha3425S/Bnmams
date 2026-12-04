<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Local/demo accounts only. All use the password "password".
 * DatabaseSeeder skips this seeder in production.
 */
class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['Demo Admin', 'admin@bnmams.test', UserRole::Admin],
            ['Demo Editor', 'editor@bnmams.test', UserRole::Editor],
            ['Demo Reporter', 'reporter@bnmams.test', UserRole::Reporter],
            ['Demo Sub-editor', 'subeditor@bnmams.test', UserRole::SubEditor],
            ['Demo Producer', 'producer@bnmams.test', UserRole::Producer],
        ];

        foreach ($accounts as [$name, $email, $role]) {
            $user = User::query()->where('email', $email)->first() ?? new User(['email' => $email]);
            $user->name = $name;
            $user->password = Hash::make('password');
            $user->is_active = true;
            $user->email_verified_at = now();
            $user->save();
            $user->syncRoles([$role->value]);
        }
    }
}
