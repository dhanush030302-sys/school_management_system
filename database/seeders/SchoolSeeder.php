<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Mark;
use App\Models\Attendance;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        SchoolClass::truncate();
        Subject::truncate();
        Mark::truncate();
        Attendance::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 🧑‍🏫 Fetch all teachers and students
        $teachers = Teacher::all();
        $students = Student::all();

        // ✅ If no teachers or students found, stop early
        if ($teachers->isEmpty() || $students->isEmpty()) {
            echo "⚠️ Please create at least one teacher and one student before running this seeder.\n";
            echo "   Example:\n";
            echo "   php artisan tinker\n";
            echo "   > App\\Models\\Teacher::create([...])\n";
            echo "   > App\\Models\\Student::create([...])\n";
            return;
        }

        // ✅ Create two classes
        $classA = SchoolClass::create([
            'class_name' => 'Class A',
            'teacher_id' => $teachers->first()->id,
        ]);

        $classB = SchoolClass::create([
            'class_name' => 'Class B',
            'teacher_id' => $teachers->skip(1)->first()->id ?? $teachers->first()->id,
        ]);

        // ✅ Assign students to classes
        foreach ($students as $student) {
            $student->update([
                'class_id' => rand(0, 1) ? $classA->id : $classB->id,
                'dob' => $student->dob ?? Carbon::now()->subYears(rand(10, 15)),
                'gender' => $student->gender ?? (rand(0, 1) ? 'Male' : 'Female'),
            ]);
        }

        // ✅ Create subjects (safe random teacher assignment)
        $subjectNames = ['Tamil', 'English', 'Maths', 'Science', 'Social Science'];
        foreach ($subjectNames as $name) {
            Subject::create([
                'subject_name' => $name,
                'teacher_id' => $teachers->count() ? $teachers->random()->id : null,
                'class_id' => rand(0, 1) ? $classA->id : $classB->id,
            ]);
        }

        // ✅ Create marks
        foreach ($students as $student) {
            foreach (Subject::all() as $subject) {
                Mark::create([
                    'student_id' => $student->id,
                    'subject_id' => $subject->id,
                    'exam_type' => 'Mid Term',
                    'marks_obtained' => rand(40, 100),
                    'total_marks' => 100,
                ]);
            }
        }

        // ✅ Create attendance
        foreach ($students as $student) {
            for ($i = 1; $i <= 5; $i++) {
                Attendance::create([
                    'student_id' => $student->id,
                    'class_id' => $student->class_id,
                    'date' => Carbon::now()->subDays($i),
                    'status' => ['Present', 'Absent', 'Late'][rand(0, 2)],
                ]);
            }
        }

        echo "✅ School data created successfully!\n";
    }
}
