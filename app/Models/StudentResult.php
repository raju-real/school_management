<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentResult extends Model
{
    protected $fillable = ['student_exam_id', 'total_marks', 'grade_point', 'gpa', 'remarks', 'is_published'];

    public function studentExam()
    {
        return $this->belongsTo(StudentExam::class);
    }
}
