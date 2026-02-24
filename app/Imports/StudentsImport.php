<?php

namespace App\Imports;

use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentsImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // student_id and full_name are required
            if (empty($row['student_id']) || empty($row['full_name'])) {
                continue;
            }

            // Check if student already exists by student_id to prevent duplicates
            $existing = Student::where('student_id', $row['student_id'])->first();
            if ($existing) {
                continue;
            }

            // Resolve class_id from class numeric_value (e.g. 6, 7, 10)
            $classId = null;
            if (!empty($row['class'])) {
                $class = SchoolClass::where('numeric_value', $row['class'])->first();
                $classId = $class ? $class->id : null;
            }

            // Resolve section_id from section name (e.g. A, B) within the class
            $sectionId = null;
            if (!empty($row['section']) && $classId) {
                $section = Section::where('class_id', $classId)
                    ->where('name', $row['section'])
                    ->first();
                $sectionId = $section ? $section->id : null;
            }

            $student = new Student();
            $student->student_no = Student::getStudentNo(); // Auto Generate
            $student->student_id = $row['student_id'];
            $student->full_name = $row['full_name'];
            $student->nick_name = $row['nick_name'] ?? null;
            $student->class_id = $classId;
            $student->section_id = $sectionId;
            $student->roll = $row['roll'] ?? null;
            $student->father_name = $row['father_name'] ?? null;
            $student->mother_name = $row['mother_name'] ?? null;
            $student->father_mobile = $row['father_mobile'] ?? null;
            $student->mother_mobile = $row['mother_mobile'] ?? null;
            $student->nationality = $row['nationality'] ?? null;
            $student->religion = $row['religion'] ?? null;
            $student->gender = $row['gender'] ?? null;
            $student->save();
        }
    }
}
