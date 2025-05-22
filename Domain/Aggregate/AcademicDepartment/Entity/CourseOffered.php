<?php

    namespace Domain\Aggregate\AcademicDepartment\Entity;

    use Domain\Aggregate\AcademicDepartment\ValueObject\Prospectus;
    use Domain\Aggregate\Faculty\Entity\Faculty;
    use Domain\Entities\Entity;
    use Domain\Shared\Entity\ICourse;
    use Illuminate\Http\UploadedFile;
    use Illuminate\Support\Carbon;

    class CourseOffered extends Entity implements ICourse
    {

        protected string $abbrev;
        protected string $description;
        protected string $date_of_offering;
        protected string $degree_type;
        protected string $level_of_accreditation;

        protected ?Faculty $program_chair;
        protected Prospectus $prospectus;
        protected Subject $subject;


        public function __construct(string $degree_type, $abbrev, $description, ?string $id = null)
        {
            $this->abbrev      = $abbrev;
            $this->description = $description;
            $this->degree_type = $degree_type;
            parent::__construct($id);

        }

        public function getDegreeType(): string
        {
            return $this->degree_type;
        }

        public function getAbbrev(): string
        {
            return $this->abbrev;
        }

        public function getDescription(): string
        {
            return $this->description;
        }

        public function setDateOfOffering(string|null $date_of_offering): void
        {
            $this->date_of_offering = $date_of_offering ?? now();
        }

        public function setProgramChair(?Faculty $program_chair): void
        {

            $this->program_chair = $program_chair;
        }

        public function hasProgramChair(): bool
        {
            return (bool)$this->program_chair;
        }

        public function getProgramChair(): Faculty|null
        {
            return $this->program_chair;
        }

        public function getProgramChairCompleteName(): string
        {
            $info = $this->program_chair->employeeInfo();

            return empty($info->getFirstname()) ? "N/A" : $info->completeName();
        }


        public function getProspectusLink(): string
        {


            return $this->prospectus->getLink();
        }

        public function getProspectusFilename(): string
        {
            return $this->prospectus->getFileName();
        }

        public function hasProspectus(): bool
        {
            return $this->prospectus->hasFile();
        }

        public function setLevelOfAccreditation(?string $level_of_accreditation = null): void
        {
            $this->level_of_accreditation = $level_of_accreditation ?? "N/A";
        }

        public function uploadProspectus(?UploadedFile $prospectus): void
        {
            $filename = $prospectus ? $prospectus->getClientOriginalName() : "N/A";

            $p = new Prospectus($filename, 'pdf');
            if ($prospectus) {
                $p->moveUploadedFile($prospectus);
            }
            $this->prospectus = $p;

        }

        public function setProspectus(Prospectus $prospectus): void
        {
            $this->prospectus = $prospectus;
        }

        public function getDateOfOffering(): string
        {
            return $this->date_of_offering;
        }

        public function getLevelOfAccreditation(): string
        {
            return $this->level_of_accreditation;
        }

        public function dateOfferingReadable(): string
        {
            return Carbon::parse($this->date_of_offering)->format('F, d Y');
        }

        public function getLevelOfAccreditationReadable(): string
        {
            return self::accreditationLevel()[$this->level_of_accreditation] ?? "N/A";
        }

        public static function accreditationLevel(): array
        {
            return [
                'n/a'     => 'N/A',
                'level_1' => 'Level 1',
                'level_2' => 'Level 2',
                'level_3' => 'Level 3'
            ];
        }

        public function addNewSubject(Subject $subject): void
        {
            $this->subject = $subject;
        }

        public function getSubject(): Subject
        {
            return $this->subject;
        }


    }
