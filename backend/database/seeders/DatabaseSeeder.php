<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Создаем роли
        $this->call(RoleSeeder::class);
        
        // Создаем категории новостей
        $this->call(NewsCategorySeeder::class);
        
        // Создаем департаменты
        $this->call(DepartmentSeeder::class);

        // Создаем тестовые новости
        $this->call(NewsSeeder::class);

        // Создаем тестовые дни рождения
        $this->call(BirthdaySeeder::class);
    }
}
