<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;

    class FacultyProfessionalMembership extends Model
    {
        use HasFactory;
        use Uuid;

        public $incrementing = false;
        protected $keyType = 'string';

        protected $guarded = [];
        protected $table = 'faculty_professional_membership';


        public function getTitle(): string
        {
            return ucfirst($this->title);

        }

        public function getOrganizer(): string
        {
            return ucfirst($this->organizer);

        }

        public function getVenue(): string
        {
            return ucfirst($this->venue);
        }

        public function getYearStartEnd(): string
        {
            return $this->year_start . "-" . $this->year_end;
        }

    }
