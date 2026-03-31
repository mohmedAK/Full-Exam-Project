<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Department;
use App\Models\Subject;
use App\Models\Chapter;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::firstOrCreate(
            ['name' => 'Computer Science'],
            ['description' => 'CS Department']
        );

        $headRole = Role::where('name', 'department_head')->first();
        $supervisorRole = Role::where('name', 'exam_supervisor')->first();
        $teacherRole = Role::where('name', 'teacher')->first();

        $head = User::firstOrCreate(
            ['email' => 'head@exam.com'],
            [
                'name' => 'Head of Department',
                'password' => Hash::make('password'),
                'role' => 'department_head',
                'department_id' => $dept->id,
            ]
        );
        if (!$head->hasRole('department_head')) $head->assignRole($headRole);

        $supervisor = User::firstOrCreate(
            ['email' => 'supervisor@exam.com'],
            [
                'name' => 'Exam Supervisor',
                'password' => Hash::make('password'),
                'role' => 'exam_supervisor',
                'department_id' => $dept->id,
            ]
        );
        if (!$supervisor->hasRole('exam_supervisor')) $supervisor->assignRole($supervisorRole);

        $teacher = User::firstOrCreate(
            ['email' => 'teacher@exam.com'],
            [
                'name' => 'Teacher One',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'department_id' => $dept->id,
            ]
        );
        if (!$teacher->hasRole('teacher')) $teacher->assignRole($teacherRole);

        $subject = Subject::firstOrCreate(
            ['code' => 'CS301'],
            [
                'name' => 'Algorithms',
                'department_id' => $dept->id,
                'semester' => 5,
                'academic_year' => '2025-2026'
            ]
        );

        $chapter = Chapter::firstOrCreate(
            ['name' => 'Introduction to Sorting', 'subject_id' => $subject->id],
            ['order' => 1]
        );
    }
}
