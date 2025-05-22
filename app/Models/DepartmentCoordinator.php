<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\BelongsTo;
    use Illuminate\Database\Eloquent\Relations\HasOne;

    class DepartmentCoordinator extends Model
    {
        use HasFactory;
        use Uuid;

        public $incrementing = false;
        protected $keyType = 'string';

        protected $guarded = [];
        protected $table = 'department_coordinators';


        public function User() : BelongsTo {
            return $this->belongsTo(User::class);
        }


        public function getCompleteNameWithAbbr(): string
        {
            $firstname = ucfirst($this->firstname);
            $lastname = ucfirst($this->lastname);
            return "{$this->getAbbr()} {$firstname} {$lastname}";
        }

        public function getAbbr(): string
        {
            if ($this->gender == "male") {
                return "Sir";
            }
            return "Ms.";
        }

        public function Course() : BelongsTo {
            return $this->belongsTo(Course::class);
        }

        public function getCourseHandle() : string {
            return $this->Course->getDescription();
        }

        public function getUsername() : string {
            $user = $this->User;
            return (!$user) ? "" : $user->username;
        }


    }
