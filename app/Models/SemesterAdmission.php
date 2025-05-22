<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SemesterAdmission extends Model
{
    use HasFactory;
    use Uuid;

    public $incrementing = false;
    protected $guarded = [];
    protected $keyType = 'semester_admissions';

    public function getYearTerm() : string
    {
        return $this->academic_year_start . "-" . $this->academic_year_end;
    }


    public function getSemester() : string {
        return match ($this->semester) {
            '1st' => 'First Semester',
            '2nd' => 'Second Semester',
            default => "Semester not found",
        };


    }



}
