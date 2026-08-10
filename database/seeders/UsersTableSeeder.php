<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'almidyaf@gmail.com'],
            [
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'password' => bcrypt('123456'),
            ]
        );

        $role = Role::firstOrCreate(
            ['name' => 'super_admin'],
            [
                'display_name' => 'Super Admin',
                'description' => 'Super Admin Role with all permissions',
            ]
        );

        $permissionIds = Permission::pluck('id')->toArray();

        // منح الدور كل الصلاحيات
        $role->permissions()->sync($permissionIds);

        // ربط المستخدم بالدور
        $user->roles()->syncWithoutDetaching([
            $role->id => ['user_type' => User::class],
        ]);

        // منح المستخدم كل الصلاحيات مباشرة
        $user->permissions()->syncWithPivotValues($permissionIds, [
            'user_type' => User::class,
        ]);
    }
}
