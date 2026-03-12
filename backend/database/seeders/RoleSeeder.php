<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Идемпотентно: можно запускать повторно.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Laravel Administrator',
                'slug' => 'laravel-administrator',
                'description' => 'Администратор портала с полными правами доступа',
            ],
            [
                'name' => 'Laravel User',
                'slug' => 'laravel-user',
                'description' => 'Обычный пользователь портала',
            ],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['slug' => $role['slug']],
                array_merge($role, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
