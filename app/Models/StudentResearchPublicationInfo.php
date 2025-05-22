<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class StudentResearchPublicationInfo extends Model
{
    use HasFactory;
    use Uuid;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];
    protected $table = 'student_research_publication_infos';

    public function StudentResearchPresentation(): HasOne
    {
            return $this->hasOne(StudentResearchPresentation::class);
    }
}
