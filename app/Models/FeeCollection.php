<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeeCollection extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_id', 'fee_type_id', 'student_exam_id',
        'transaction_id', 'amount', 'extra_amount',
        'waiver', 'payment_status', 'collection_date',
        'academic_year', 'note', 'collected_by'
    ];

    public function collector()
    {
        return $this->belongsTo(User::class, 'collected_by');
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function feeType()
    {
        return $this->belongsTo(FeeType::class);
    }

    public function studentExam()
    {
        return $this->belongsTo(StudentExam::class);
    }
}
