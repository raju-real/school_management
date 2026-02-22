<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentExamSubject extends Model
{
    protected $fillable = [
        'student_exam_id', 'subject_id', 'theory_obtained',
        'incourse_obtained', 'total_obtained'
    ];

    public function studentExam()
    {
        return $this->belongsTo(StudentExam::class, 'student_exam_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }
}
