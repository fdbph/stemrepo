<?php

    namespace Domain\Aggregate\Faculty\Entity;

    use Domain\Entities\Entity;
    use Domain\Shared\Entity\ICourse;
    use Domain\Shared\ValueObject\EmployeeInfo;

    class Faculty extends Entity
    {
        protected EmployeeInfo $employeeInfo;
        protected array $publicationResearch;
        protected array $coursesTaught = [];


        public function __construct(EmployeeInfo $employeeInfo, $id = null)
        {
            $this->employeeInfo = $employeeInfo;
            parent::__construct($id);
        }

        public function setCoursesTaught(ICourse $coursesTaught): void
        {
            $this->coursesTaught[] = $coursesTaught;
        }

        public function getCoursesTaught(): array
        {
            return $this->coursesTaught;
        }

        public function employeeInfo(): EmployeeInfo
        {
            return $this->employeeInfo;
        }

        public function getPublicationResearch(): array
        {
            return $this->publicationResearch;
        }

        public function setPublicationResearch(PublicationResearch $publicationResearch): void
        {
            $this->publicationResearch[] = $publicationResearch;
        }





    }
