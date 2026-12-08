<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SchoolClass;
use Illuminate\Database\Seeder;

class AssignStudentClassSeeder extends Seeder
{
    public function run(): void
    {
        // Get all six classes
        $classes = SchoolClass::whereIn('code', [
            'UM',
            'UKM',
            'UUM',
            'USM',
            'UMS',
            'UiTM',
        ])->orderBy('id')->get();

        if ($classes->count() !== 6) {
            $this->command->error(
                'Six classes must exist before assigning students.'
            );

            return;
        }

        // Only students without an assigned class
        $students = User::where('role', 'student')
            ->whereNull('school_class_id')
            ->orderBy('id')
            ->get();

        if ($students->isEmpty()) {
            $this->command->info(
                'No unassigned students found.'
            );

            return;
        }

        // Distribute students across six classes
        foreach ($students as $index => $student) {

            $class = $classes[$index % $classes->count()];

            $student->school_class_id = $class->id;
            $student->save();
        }

        $this->command->info(
            'Students assigned to classes successfully!'
        );
    }
}
