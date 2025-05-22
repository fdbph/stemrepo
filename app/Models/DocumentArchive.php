<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\BelongsTo;
    use Illuminate\Database\Eloquent\SoftDeletes;
    use Illuminate\Support\Facades\URL;

    class DocumentArchive extends Model
    {
        use HasFactory;
        use Uuid;

        public $incrementing = false;
        protected $keyType = 'string';

        protected $guarded = [];
        protected $table = 'document_archives';

        use SoftDeletes;


        public function User(): BelongsTo
        {
            return $this->belongsTo(User::class);
        }

        public function getOwnerId(): string
        {
            return $this->User->id;
        }

        public function getOwnerName(): string
        {
            $student = $this->User->Student;
            return $student ? $student->completeName() : "";
        }

        public function getOwnerRole(): string
        {
            return $this->User->getRole();
        }

        public function getLink(): string
        {
            return URL::asset('archives') . "/" . $this->file_name;
        }

        public function getType(): string
        {
            foreach (uploadTypes() as $key => $value) {
                if ($key == $this->type) {
                    return $value;
                }
            }

        }


        public function getTitle(): string
        {
            return $this->doc_name;
        }

        public function getDescription(): string
        {

            return $this->doc_description;

        }

        public function getCourseCode()
        {
            $user = $this->User;
            if ($user->role == "student") {
                return $user->Student->Course->code;
            } elseif ($user->role == "staff") {
                return "";
            }


            return $user->Faculty->Course->code;


        }


        private function upload_url(): string
        {
            return public_path('archives') . "/" . $this->file_name;

        }


        public function ellipsisFileName()
        {

            $in = $this->doc_name;

            $file_name = strlen($in) > 25 ? substr($in, 0, 25) . "..." : $in;

            return "<a href='" . $this->upload_url() . "'>$file_name</a>";

        }

        public function getResearcherName()
        {
            $user = $this->User;
            if ($user->role == "student") {
                return $user->Student->completeName();
            } elseif ($user->role == "staff") {
                return $user->getCompleteName();
            }

            return $user->Faculty->completeName();

        }


    }
