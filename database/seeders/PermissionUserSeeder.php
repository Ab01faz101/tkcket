<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PermissionUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Permissions
        $limit = Permission::firstOrCreate([
            'name' => 'limit',
        ]);

        $full = Permission::firstOrCreate([
            'name' => 'full',
        ]);

        // Create Admin 1 (LIMIT)
        $admin1 = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make(
                    env('SEED_ADMIN_PASSWORD', 'admin123')
                ),
            ]
        );

        // Create Admin 2 (FULL)
        $admin2 = User::updateOrCreate(
            ['email' => 'admin2@gmail.com'],
            [
                'name' => 'Admin 2',
                'password' => Hash::make(
                    env('SEED_ADMIN_PASSWORD', 'admin123')
                ),
            ]
        );

        // Assign Permissions
        $admin1->permissions()->sync([$limit->id]);

        $admin2->permissions()->sync([$full->id]);
    }
}
