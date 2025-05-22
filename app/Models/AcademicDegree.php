<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\BelongsTo;

    class AcademicDegree extends Model
    {
        use HasFactory;
        use Uuid;

        public $incrementing = false;
        protected $keyType = 'string';

        protected $guarded = [];
        protected $table = 'academic_degrees';

        public function displayDegree(): string
        {
            return match ($this->degree) {
                'masters_degree' => 'Masters Degree',
                default => "Doctorate Degree",
            };
        }

        public function FieldOfStudy(): BelongsTo
        {
            return $this->belongsTo(FieldOfStudy::class);
        }

        public function ProgramChair() : BelongsTo
        {
            return $this->belongsTo(Faculty::class, 'program_chair', 'id');
        }

        public function getDegree(): string
        {
            return $this->program . "(" . $this->abbrevs . ")";
        }



        public function getProgram(): string
        {
            return $this->program;
        }

        public function getFieldOfStudy(): string
        {
            $d = $this->FieldOfStudy;
            return !$d ? "N/A" : $d->field;
        }

    }
