<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class StudentResearchPublication extends Model
{
    use HasFactory;
    use Uuid;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];
    protected $table = 'student_research_publications';

    public function StudentResearchPublicationInfo() : HasOne
    {
        return $this->hasOne(StudentResearchPublicationInfo::class);
    }


    public function hasFile() : bool
    {
        return !empty($this->research_file);
    }


    public function getLink() : string
    {
        if (!$this->hasFile()) return "#";
        return config('app.url') . '/archives/' . $this->research_file;
    }


}
