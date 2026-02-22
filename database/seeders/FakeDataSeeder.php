<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Teacher;
use App\Models\Student;
use Illuminate\Support\Str;

class FakeDataSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        // 1. Create Classes
        $classes = [
            ['name' => 'Class Six', 'numeric_value' => 6],
            ['name' => 'Class Seven', 'numeric_value' => 7],
            ['name' => 'Class Eight', 'numeric_value' => 8],
            ['name' => 'Class Nine', 'numeric_value' => 9],
            ['name' => 'Class Ten', 'numeric_value' => 10],
        ];

        $classModels = [];
        foreach ($classes as $cls) {
            $classModels[] = SchoolClass::firstOrCreate(
                ['numeric_value' => $cls['numeric_value']],
                [
                    'name' => $cls['name'],
                    'unique_id' => Str::slug($cls['name']) . '-' . Str::random(5),
                ]
            );
        }

        // 2. Create Sections
        $sectionModels = [];
        foreach ($classModels as $cls) {
            $sections = ['A', 'B'];
            foreach ($sections as $sec) {
                $sectionModels[] = Section::firstOrCreate(
                    ['class_id' => $cls->id, 'name' => $sec],
                    ['unique_id' => Str::slug($cls->name . '-' . $sec) . '-' . Str::random(5)]
                );
            }
        }

        // 3. Create Teachers
        for ($i = 1; $i <= 10; $i++) {
            $teacher = new Teacher();
            $teacher->teacher_no = str_pad($i, 4, '0', STR_PAD_LEFT);
            $teacher->name = $faker->name;
            $teacher->email = $faker->unique()->safeEmail;
            $teacher->mobile = substr($faker->phoneNumber, 0, 15);
            $teacher->designation = $faker->randomElement(['Senior Teacher', 'Assistant Teacher', 'Lecturer']);
            $teacher->save();
        }

        // 4. Create Students
        $globalStudentCounter = 1;
        foreach ($sectionModels as $section) {
            for ($i = 1; $i <= 30; $i++) {
                $student = new Student();
                $student->student_no = 100000 + $globalStudentCounter;
                $student->student_id = 'STU' . date('Y') . str_pad($globalStudentCounter, 5, '0', STR_PAD_LEFT);
                $globalStudentCounter++;
                $student->full_name = $faker->name;
                $student->nick_name = $faker->firstName;
                $student->class_id = $section->class_id;
                $student->section_id = $section->id;
                $student->roll = $i;
                $student->father_name = $faker->name('male');
                $student->mother_name = $faker->name('female');
                $student->father_mobile = substr($faker->phoneNumber, 0, 15);
                $student->mother_mobile = substr($faker->phoneNumber, 0, 15);
                $student->nationality = 'Bangladeshi';
                $student->religion = $faker->randomElement(['Islam', 'Hinduism', 'Christianity', 'Buddhism']);
                $student->gender = $faker->randomElement(['Male', 'Female']);
                $student->status = 'Active';
                $student->save();
            }
        }

        // 5. Create Subjects for Classes
        $subjectsConfig = [
            ['name' => 'Bangla 1st Paper', 'code' => '101', 'type' => 'compulsory'],
            ['name' => 'Bangla 2nd Paper', 'code' => '102', 'type' => 'compulsory'],
            ['name' => 'English 1st Paper', 'code' => '107', 'type' => 'compulsory'],
            ['name' => 'English 2nd Paper', 'code' => '108', 'type' => 'compulsory'],
            ['name' => 'Mathematics', 'code' => '109', 'type' => 'compulsory'],
        ];

        foreach ($classModels as $cls) {
            foreach ($subjectsConfig as $sub) {
                \App\Models\Subject::firstOrCreate([
                    'class_id' => $cls->id,
                    'subject_name' => $sub['name']
                ], [
                    'subject_code' => $sub['code'],
                    'full_marks' => 100,
                    'theory_marks' => 70,
                    'incourse_marks' => 30,
                    'type' => $sub['type']
                ]);
            }
        }

        // 6. Create Fake Exam
        $exam = \App\Models\Exam::firstOrCreate([
            'name' => 'First Terminal Examination ' . date('Y')
        ], [
            'description' => 'First term main exam',
            'is_active' => true,
            'start_date' => date('Y-m-d', strtotime('+1 month')),
            'end_date' => date('Y-m-d', strtotime('+1 month + 14 days')),
            'fee_amount' => 500,
            'fee_type' => 'per_student'
        ]);

        // 7. Form Fill Up Data (First 15 students of Section A in Class Six and Seven)
        $targetSections = \App\Models\Section::whereIn('class_id', [$classModels[0]->id, $classModels[1]->id])
            ->where('name', 'A')->get();

        foreach ($targetSections as $section) {
            $students = Student::where('section_id', $section->id)->limit(15)->get();
            $subjects = \App\Models\Subject::where('class_id', $section->class_id)->get();

            foreach ($students as $student) {
                $studentExam = \App\Models\StudentExam::firstOrCreate([
                    'student_id' => $student->id,
                    'exam_id' => $exam->id
                ], [
                    'class_id' => $section->class_id,
                    'section_id' => $section->id,
                    'student_roll' => $student->roll,
                    'total_fee' => 500,
                    'payment_status' => 'paid'
                ]);

                // Attach Subjects
                foreach ($subjects as $subject) {
                    \App\Models\StudentExamSubject::firstOrCreate([
                        'student_exam_id' => $studentExam->id,
                        'subject_id' => $subject->id
                    ]);
                }
            }
        }
    }
}
