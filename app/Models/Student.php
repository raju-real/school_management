<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = "students";
    
    protected $fillable = [
        'student_id', 'full_name', 'nick_name', 'father_name', 'mother_name',
        'father_mobile', 'mother_mobile', 'photo', 'nationality', 'religion',
        'gender', 'class_id', 'section_id', 'roll', 'status'
    ];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function section()
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    public static function getStudentId(): string
    {
        $lastUniqueStdId = self::withTrashed()->latest('student_id')->first();
        // Start from 10001
        $newUniqueId = '10001';
        if ($lastUniqueStdId) {
            $lastId = $lastUniqueStdId->student_id;

            if ($lastId !== null && is_numeric($lastId)) {
                $newSerialNumber = (int)$lastId + 1;
                $newUniqueId = (string)$newSerialNumber;
            }
        }
        if (self::withTrashed()->where('student_id', $newUniqueId)->exists()) {
            // Need a better loop, but simulating the old behavior
            $newUniqueId = (string)((int)$newUniqueId + rand(1, 10)); // just in case
            return $newUniqueId; 
        }
        return $newUniqueId;
    }
}
