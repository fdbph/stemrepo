<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\BelongsTo;

    class CapstoneMember extends Model
    {
        use HasFactory;
        use Uuid;

        public $incrementing = false;
        protected $keyType = 'string';


        protected $guarded = [];
        protected $table = 'capstone_members';

        public function Student(): BelongsTo
        {
            return $this->belongsTo(Student::class);
        }

        public function CapstoneArchive(): BelongsTo
        {
            return $this->belongsTo(CapstoneArchive::class);
        }

        public function studentCompleteName() : string {
            return $this->Student->completeName();
        }

        public function studentCourse() : string {
            return $this->Student->getCourseCode();
        }

        public function studentSurnameInitial() : string {

            return $this->Student->lastname. ", ". substr($this->Student->firstname,0,1) . ".";
        }





    }
