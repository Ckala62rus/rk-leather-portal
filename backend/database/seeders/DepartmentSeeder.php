<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            'Служба управления персоналом',
            'Отдел охраны труда',
            'Группа делопроизводства',
            'Отдел управления качеством',
            'Отдел информационных технологий',
            'Отдел безопасности',
            'Эффективное производство',
            'ГО и ЧС',
            'Отдел управления качеством ТИС',
        ];

        foreach ($departments as $index => $department) {
            DB::table('departments')->insert([
                'name' => $department,
                'slug' => Str::slug($department),
                'description' => "Отдел: {$department}",
                'sort_order' => $index + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
