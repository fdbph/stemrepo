<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldOfStudy extends Model
{
    use HasFactory;
    use Uuid;

    public $incrementing = false;
    protected $guarded = [];
    protected $keyType = 'field_of_studies';
}
