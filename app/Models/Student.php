<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'student_id', 'roll_number', 'class_id', 'dob', 'gender',
        'admission_number', 'parent_name', 'parent_phone'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($student) {
            if (empty($student->roll_number)) {
                $student->roll_number = self::generateRollNumber();
            }
        });
    }

    public static function generateRollNumber()
    {
        $lastStudent = self::whereNotNull('roll_number')
            ->where('roll_number', 'REGEXP', '^R[0-9]+$')
            ->orderByRaw('CAST(SUBSTRING(roll_number, 2) AS UNSIGNED) DESC')
            ->first();

        if ($lastStudent && preg_match('/^R(\d+)$/', $lastStudent->roll_number, $matches)) {
            $nextNumber = (int)$matches[1] + 1;
        } else {
            $nextNumber = 101;
        }

        return 'R' . $nextNumber;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function marks()
    {
        return $this->hasMany(Mark::class, 'student_id');
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'class_subjects', 'class_id', 'subject_id');
    }

}
