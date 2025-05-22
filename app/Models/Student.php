<?php

    namespace App\Models;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\BelongsTo;
    use Illuminate\Database\Eloquent\Relations\HasOne;

    class Student extends Model
    {
        use HasFactory;
        use Uuid;

        public $incrementing = false;
        protected $keyType = 'string';

        protected $guarded = [];
        protected $table = 'students';

        public function StudentResearchPublication(): HasOne
        {
            return $this->hasOne(StudentResearchPublication::class);
        }

        public function SemesterAdmission() : HasOne
        {
            return $this->hasOne(SemesterAdmission::class);
        }

        public function StudentResearchPresentation(): HasOne
        {
            return $this->hasOne(StudentResearchPresentation::class);
        }

        public function User(): BelongsTo
        {
            return $this->belongsTo(User::class);
        }

        public function StudentInfo(): HasOne
        {
            return $this->hasOne(StudentInfo::class);
        }

        public function completeName(): string
        {
            $firstname = ucwords($this->firstname);
            $lastname  = ucwords($this->lastname);
            $suffix = ucwords($this->suffix);

            return "{$lastname}, {$firstname} {$this->middleInitial()}. {$suffix}";
        }

        public function middleInitial(): string
        {
            return strtoupper(substr($this->middlename, 0, 1));
        }

        public function Course(): BelongsTo
        {
            return $this->belongsTo(Course::class);
        }

        public function AcademicDegree(): BelongsTo {
            return $this->belongsTo(AcademicDegree::class);
        }

        public function getAcademicDegreeCode() : string
        {
            $degree = $this->AcademicDegree;
            if (!$degree) {
                return "";
            }

            return $degree->abbrevs;
        }

        public function getCourseDescription(): string
        {
            $course = $this->Course;
            return !$course ? "Course not found" : ucwords($course->description);
        }

        public function getCourseCode(): string
        {
            $course = $this->Course;
            if (!$course) {
                return $this->getAcademicDegreeCode();
            }
            return !$course ? "Course not found" : strtoupper($course->code);
        }

        public function getReligion(): string
        {
            $religion = $this->StudentInfo;
            return (!$religion) ? "" : ucwords($religion->religion);
        }

        public function getMothersOccupation(): string
        {
            $info = $this->StudentInfo;
            return (!$info) ? "" : ucwords($info->mothers_name);
        }


        public static function selectAllStudents(): array
        {
            $result = [];
            foreach (self::all() as $student) {
                $result[$student->id] = $student->completeName();
            }

            return $result;
        }


        public function getAddress(): string
        {
            $info = $this->StudentInfo;
            return !$info ? "" : $info->home_address;
        }

        public function getFatherName(): string
        {
            $info = $this->StudentInfo;
            return !$info ? "" : $info->fathers_name;
        }


        public function getMotherName(): string
        {
            $info = $this->StudentInfo;
            return !$info ? "" : $info->mothers_name;
        }

        public function getFatherOccupation(): string
        {
            $info = $this->StudentInfo;
            return !$info ? "" : $info->father_occupation;
        }

        public function getMotherOccupation(): string
        {
            $info = $this->StudentInfo;
            return !$info ? "" : $info->mother_occupation;
        }


        public function getBirthdate(): string
        {
            return Carbon::parse($this->birthdate)->format('F d, Y');
        }

        public function getSchoolYear(): string
        {
            $admission = $this->SemesterAdmission;
            return !$admission ? "Admission not found" : $admission->getYearTerm();
        }

        public function getSemester(): string
        {
            $admission = $this->SemesterAdmission;
            return !$admission ? "Admission not found" : $admission->getSemester();
        }

        public function imageDefaultLink(): string
        {
            return 'https://qph.cf2.quoracdn.net/main-qimg-f32f85d21d59a5540948c3bfbce52e68';
        }

        public function getImageLink(): string
        {
            if (!$this->isImageExists()) {
                return $this->imageDefaultLink();
            }
            return asset('profile_pictures') . "/" . $this->image;
        }

        public function getAge(): string
        {
            $current = now()->format('Y');
            $bdate   = \Illuminate\Support\Carbon::parse($this->birthdate)->format('Y');
            $result  = $current - $bdate;
            if ($result <= 0) return "N/A";
            return $result . " Year/s Old";
        }

        public function getContactNumber(): string
        {
            return $this->contact_number;
        }




        public function isImageExists(): bool
        {
            $file = public_path('profile_pictures') . '\\' . $this->image;
            return (file_exists($file) && isset($this->image));
        }

        public function getGender(): string
        {
            return ucfirst($this->gender);
        }

        public function getEmailAddress(): string
        {

            return $this->email_address ?? "";
        }

        public function getCivilStatus(): string
        {
            return $this->civil_status;
        }


    }
