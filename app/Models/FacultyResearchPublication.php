<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\HasOne;

    class FacultyResearchPublication extends Model
    {
        use HasFactory;
        use Uuid;

        public $incrementing = false;
        protected $keyType = 'string';

        protected $guarded = [];
        protected $table = 'faculty_research_publications';

        public function FacultyResearchPublicationInfo(): HasOne
        {
            return $this->hasOne(FacultyResearchPublicationInfo::class);
        }

        public function FacultyResearchPresentation(): HasOne
        {
            return $this->hasOne(FacultyResearchPresentation::class);
        }

        public function fileLink(): string
        {
            if (!$this->fileExists()) return "#";
           return asset("archives/" . $this->getResearchFile());
        }

        public function fileExists(): bool
        {
            $path = public_path("archives/" . $this->getResearchFile());
            return $this->getResearchFile() && file_exists($path);
        }

        private function getResearchFile(): string
        {
            return $this->research_file;
        }

    }
