<?php

    namespace App\Models;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;

    class FacultyTrainingSeminar extends Model
    {
        use HasFactory;
        use Uuid;

        public $incrementing = false;
        protected $guarded = [];
        protected $keyType = 'faculty_training_seminars';


        public function getType(): string
        {
            return ucfirst($this->type);
        }

        public function getTheme(): string
        {
            return $this->theme;
        }

        public function getOrganizer(): string
        {
            return $this->organizer;
        }

        public function getVenue(): string
        {
            return $this->venue;
        }

        public function getDate() : string
        {
            return Carbon::parse($this->from)->format('M Y') ." - ". Carbon::parse($this->to)->format('M Y');
        }


    }
