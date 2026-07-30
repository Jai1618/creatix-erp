<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Order matters: roles/permissions must exist before user creation.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,  // 1. Create roles & permissions first
            DemoDataSeeder::class,        // 2. Create demo users per role
        ]);
    }
}
