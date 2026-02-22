<?php

namespace App\Imports;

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

            $student = new Student();
            $student->student_no = Student::getStudentNo(); // Auto Generate
            $student->student_id = $row['student_id'];
            $student->full_name = $row['full_name'];
            $student->nick_name = $row['nick_name'] ?? null;
            $student->class_id = $row['class_id'] ?? null;
            $student->section_id = $row['section_id'] ?? null;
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
