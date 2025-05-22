<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\BelongsTo;

    class FacultyAssignSubject extends Model
    {
        use HasFactory;
        use Uuid;

        public $incrementing = false;
        protected $keyType = 'string';

        protected $guarded = [];
        protected $table = 'faculty_assign_subjects';


        public function Subject(): BelongsTo
        {
            return $this->belongsTo(Subject::class);
        }

        public function Faculty(): BelongsTo
        {
            return $this->belongsTo(Faculty::class);
        }


        public function getCode(): string
        {
            return strtoupper($this->Subject->code);
        }

        public function getDescription(): string
        {
            return strtoupper($this->Subject->description);
        }

        public function getId(): string
        {
            return $this->id;
        }


    }
