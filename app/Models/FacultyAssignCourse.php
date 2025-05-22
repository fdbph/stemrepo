<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacultyAssignCourse extends Model
{
    use HasFactory;
    use Uuid;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];
    protected $table = 'faculty_assign_courses';


    public function AcademicDegree(): BelongsTo {
        return $this->belongsTo(
            AcademicDegree::class,
            'academic_degree_id',
            'id'
        );
    }


}
