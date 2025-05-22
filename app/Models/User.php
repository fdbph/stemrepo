<?php

    namespace App\Models;

    // use Illuminate\Contracts\Auth\MustVerifyEmail;
    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Relations\HasOne;
    use Illuminate\Foundation\Auth\User as Authenticatable;
    use Illuminate\Notifications\Notifiable;
    use Laravel\Sanctum\HasApiTokens;

    class User extends Authenticatable
    {
        use HasApiTokens, HasFactory, Notifiable;

        use HasFactory;
        use Uuid;

        public $incrementing = false;
        protected $keyType = 'string';


        protected $guarded = [];

        public function UserInfo(): HasOne
        {
            return $this->hasOne(UserInfo::class);
        }

        public function getCompleteName(): string
        {
            if ($this->role == "student") {
                $student = $this->Student;
                if (!$student) return "";
               return ucfirst($student->firstname) . ", " . ucfirst($student->lastname);
            } else {
                if (!$this->UserInfo) return "";
                $info = $this->UserInfo;
                return ucfirst($info->lastname) . ", " . ucfirst($info->firstname);
            }


        }

        public function getRole(): string
        {
            if ($this->role == 'coor') {
                return 'Coordinator';
            }
            return ucfirst($this->role);
        }


        public function DepartmentCoordinator(): HasOne
        {
            return $this->hasOne(DepartmentCoordinator::class);
        }

        public function isAdmin(): bool
        {
            return $this->role == "admin" || $this->role == 'librarian';
        }

        public function Student(): HasOne
        {
            return $this->hasOne(Student::class);
        }

        public function Faculty(): HasOne
        {
            return $this->hasOne(Faculty::class);
        }

        public function getPosition(): string
        {
            if ($this->role == 'admin') {
                return "Administrator";
            }
            return ucfirst($this->role);
        }

    }
