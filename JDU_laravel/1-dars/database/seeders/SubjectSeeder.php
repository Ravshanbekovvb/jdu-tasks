<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create some teachers first if they don't exist
        if (Teacher::count() === 0) {
            Teacher::factory(5)->create();
        }

        $teachers = Teacher::all();
        $firstTeacher = $teachers->first();

        // Create some subjects
        $subjects = [
            ['name' => 'Mathematics', 'teacher_id' => $firstTeacher->id],
            ['name' => 'Physics', 'teacher_id' => $teachers->skip(1)->first()->id ?? $firstTeacher->id],
            ['name' => 'Chemistry', 'teacher_id' => $teachers->skip(2)->first()->id ?? $firstTeacher->id],
            ['name' => 'Biology', 'teacher_id' => $teachers->skip(3)->first()->id ?? $firstTeacher->id],
            ['name' => 'Computer Science', 'teacher_id' => $teachers->skip(4)->first()->id ?? $firstTeacher->id],
        ];

        foreach ($subjects as $subjectData) {
            $subject = Subject::create($subjectData);
            
            // Assign random teachers to each subject (including the creator)
            $randomTeachers = $teachers->random(rand(1, 3))->pluck('id')->toArray();
            if (!in_array($subjectData['teacher_id'], $randomTeachers)) {
                $randomTeachers[] = $subjectData['teacher_id'];
            }
            
            $subject->teachers()->attach($randomTeachers);
        }
    }
}
