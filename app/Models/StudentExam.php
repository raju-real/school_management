<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentExam extends Model
{
    protected $fillable = [
        'student_id', 'exam_id', 'class_id', 'section_id',
        'student_roll', 'total_fee', 'payment_status'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function section()
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    public function papers()
    {
        return $this->hasMany(StudentExamSubject::class, 'student_exam_id');
    }

    public function marks()
    {
        return $this->hasMany(Mark::class, 'student_exam_id');
    }
}
