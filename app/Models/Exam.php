<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Exam extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'description', 'is_active', 'start_date', 'end_date',
        'fee_amount', 'fee_type'
    ];

    public function studentExams()
    {
        return $this->hasMany(StudentExam::class, 'exam_id');
    }
}
