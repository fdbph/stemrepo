<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacultyDegree extends Model
{
    use HasFactory;
    use Uuid;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];
    protected $table = 'faculty_degrees';

    public function AcademicDegree(): BelongsTo
    {
        return $this->belongsTo(AcademicDegree::class);
    }

    public function getDegree()
    {
        return $this->AcademicDegree->degree;

    }

    public function getAbbrev(): string
    {
        return $this->AcademicDegree->abbrevs;
    }

    public function getProgram()
    {
        return $this->AcademicDegree->program;
    }
}
