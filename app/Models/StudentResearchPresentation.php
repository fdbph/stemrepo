<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentResearchPresentation extends Model
{
    use HasFactory;
    use Uuid;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];
    protected $table = 'student_research_presentations';


    public function StudentResearchPublicationInfo() : BelongsTo
    {
        return $this->belongsTo(StudentResearchPublicationInfo::class);
    }


}
