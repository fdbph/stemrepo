<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\BelongsTo;
    use Illuminate\Database\Eloquent\Relations\HasMany;
    use Illuminate\Database\Eloquent\Relations\HasOne;
    use Illuminate\Database\Eloquent\SoftDeletes;

    class CapstoneArchive extends Model
    {
        use HasFactory;
        use Uuid;

        public $incrementing = false;
        protected $keyType = 'string';

        protected $guarded = [];
        protected $table = 'capstone_archives';
        use SoftDeletes;


        public function CapstoneMembers(): HasMany
        {
            return $this->hasMany(CapstoneMember::class , 'archive_id', 'id');
        }

        public function Researcher() : HasOne
        {
            return $this->hasOne(CapstoneMember::class , 'archive_id', 'id');
        }

        public function getResearcherName() : string
        {
            return $this->Researcher->studentCompleteName();
        }


        public function getCourseCode(): string
        {
            return $this->Course->code;
        }

        public function getTitle(): string
        {
            return ucwords($this->title);
        }

        public function getDocumentType(): string
        {
            $course = $this->Course;
            if (!$course->document_type) {
                return "Capstone";
            }
            return Course::getDocumentType($course->document_type);
        }

        public function getDescription(): string
        {
            return ucfirst(mb_strimwidth($this->description, 0, 40, "..."));
        }

        public function getFileName(): string
        {
            return $this->upload_path;
        }

        public function ellipsisFileName(): string
        {
            $in = $this->upload_path;
            $file_name = strlen($in) > 25 ? substr($in, 0, 25) . "..." : $in;

            return "<a href='" . $this->upload_url() . "'>$file_name</a>";
        }

        private function upload_url(): string
        {
            return $url = config('app.url') . '/archives/' . $this->upload_path;
        }


        public function Course(): BelongsTo
        {
            return $this->belongsTo(Course::class);
        }

        public function getSchoolYear(): string
        {
            return $this->school_start . "-" . $this->school_end;
        }

        public function getAuthors()
        {
            $result = [];
            foreach ($this->CapstoneMembers as $member) {
                $result[] = $member->studentSurnameInitial();
            }
           return implode(',',$result);
        }

    }
