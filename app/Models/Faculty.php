<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\BelongsTo;
    use Illuminate\Database\Eloquent\Relations\HasMany;
    use Illuminate\Database\Eloquent\Relations\HasOne;
    use Illuminate\Support\Carbon;
    use Illuminate\Support\Facades\Storage;

    class Faculty extends Model
    {

        use HasFactory;
        use Uuid;

        public $incrementing = false;
        protected $keyType = 'string';

        protected $guarded = [];
        protected $table = 'faculties';


        public function FacultyResearchPublication() : HasMany
        {
            return $this->hasMany(FacultyResearchPublication::class);
        }



        public function FacultyDegree(): HasMany
        {
            return $this->hasMany(FacultyDegree::class);
        }

        public function FacultyAssignCourse() : HasMany
        {
            return $this->hasMany(FacultyAssignCourse::class);
        }

        public function FacultyAssignSubject() : HasMany
        {
            return $this->hasMany(FacultyAssignSubject::class);
        }

        public function Department(): BelongsTo
        {
            return $this->belongsTo(Course::class);
        }


        public function FacultyProfessionalMembership() : HasMany
        {
            return $this->hasMany(FacultyProfessionalMembership::class);
        }

        public function FacultyTrainingSeminar() : HasMany
        {
            return $this->hasMany(FacultyTrainingSeminar::class);
        }

        public function getIdNumber(): string
        {
            return $this->id_number;
        }

        public function getCompleteName(): string
        {
            $suffix = !$this->suffix ? "" : ucfirst($this->suffix);
            return ucfirst($this->lastname).", ".ucfirst($this->firstname) . " ".$suffix;
        }

        public function getCompleteNameWithAbbrev(): string
        {
            $abbrev = $this->getAbbrev();
            return ucfirst($this->firstname) . " " . ucfirst($this->lastname) . ", " . $abbrev;
        }

        public function getDepartmentCode(): string
        {
            return $this->Department->code;
        }

        public function getDegree() : string
        {
            return $this->degree;
        }

        public function getAbbrev(): string
        {

            if ($this->FacultyDegree[0]) {
                return $this->FacultyDegree[0]->getAbbrev();
            }
            return "";
        }

        public function getAge()  : string
        {
            $current = now()->format('Y');
            $bdate = Carbon::parse($this->date_of_birth)->format('Y');
            $result = $current - $bdate;
            if ($result <= 0) return "N/A";
            return $result. " Year/s Old";
        }

        public function getAcademicDegree(): string
        {
            if ($this->FacultyDegree[0]) {
                return $this->FacultyDegree[0]->getDegree();
            }
            return "";
        }

        public function getAcademicProgram(): string
        {


            if (!isset($this->FacultyDegree[0])) {

                return "";
            }

            if ($this->FacultyDegree[0]) {
                return $this->FacultyDegree[0]->getProgram();
            }
            return "";

        }

        public function imageDefaultLink() : string {
            return 'https://qph.cf2.quoracdn.net/main-qimg-f32f85d21d59a5540948c3bfbce52e68';
        }

        public function getImageLink() : string
        {
            if (!$this->isImageExists()) {
                return $this->imageDefaultLink();
            }

          return asset('profile_pictures') . "/" .$this->image;
        }

        public function isImageExists() : bool
        {
            $file = public_path('profile_pictures') . '\\'.$this->image;
            return (file_exists($file) && isset($this->image));

        }

        public function getBirthdate() : string
        {
            return Carbon::parse($this->date_of_birth)->format('F d, Y');
        }

        public function getGender() : string
        {
            return ucfirst($this->gender);
        }

        public function getContactNumber() : string
        {
            return $this->contact_number;
        }




    }
