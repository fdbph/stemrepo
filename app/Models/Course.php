<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Support\Facades\DB;

    class Course extends Model
    {
        use HasFactory;
        use Uuid;

        public $incrementing = false;
        protected $keyType = 'string';

        protected $guarded = [];
        protected $table = 'courses';

        public function getDescription(): string
        {
            return ucwords($this->description);
        }


        public static function selectAllCourses() : array {
            $result = [];
            foreach (DB::table('courses')->get() as $course) {
                $result[$course->id] = $course->description;
            }

            return $result;
        }

        public static function documentTypeLists() : array {
            return [
                'feasibility_study' => 'Feasibility Study',
                'capstone' => 'Capstone',
                'thesis' => 'Thesis',
            ];
        }

        public static function getDocumentType(string $type) : string {
            foreach (self::documentTypeLists() as $key => $value) {
                if ($key == $type) {
                   return $value;
                }
            }
            return "";
        }

    }
