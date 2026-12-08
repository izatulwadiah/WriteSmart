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
            ],
            [
                'name' => 'Universiti Kebangsaan Malaysia',
                'code' => 'UKM',
            ],
            [
                'name' => 'Universiti Utara Malaysia',
                'code' => 'UUM',
            ],
            [
                'name' => 'Universiti Sains Malaysia',
                'code' => 'USM',
            ],
            [
                'name' => 'Universiti Malaysia Sabah',
                'code' => 'UMS',
            ],
            [
                'name' => 'Universiti Teknologi MARA',
                'code' => 'UiTM',
            ],
        ];

        foreach ($classes as $class) {
            DB::table('school_classes')->updateOrInsert(
                ['code' => $class['code']],
                [
                    'name' => $class['name'],
                    'updated_at' => now(),
                ]
            );
        }
    }
}
