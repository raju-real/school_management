<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mark extends Model
{
    protected $fillable = ['student_exam_id', 'subject_id', 'marks', 'is_absent', 'examinee_by'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function studentExam()
    {
        return $this->belongsTo(StudentExam::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'examinee_by');
    }
}
