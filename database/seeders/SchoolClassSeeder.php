<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SchoolClassSeeder extends Seeder
{
    public function run(): void
    {
        $classes = [
            [
                'name' => 'Universiti Malaya',
                'code' => 'UM',
                'form_level' => 1,
            ],
            [
                'name' => 'Universiti Kebangsaan Malaysia',
                'code' => 'UKM',
                'form_level' => 1,
            ],
            [
                'name' => 'Universiti Utara Malaysia',
                'code' => 'UUM',
                'form_level' => 1,
            ],
            [
                'name' => 'Universiti Sains Malaysia',
                'code' => 'USM',
                'form_level' => 5,
            ],
            [
                'name' => 'Universiti Malaysia Sabah',
                'code' => 'UMS',
                'form_level' => 5,
            ],
            [
                'name' => 'Universiti Teknologi MARA',
                'code' => 'UiTM',
                'form_level' => 5,
            ],
        ];

        foreach ($classes as $class) {
            DB::table('school_classes')->updateOrInsert(
                ['code' => $class['code']],
                [
                    'name' => $class['name'],
                    'form_level' => $class['form_level'],
                    'updated_at' => now(),
                ]
            );
        }
    }
}