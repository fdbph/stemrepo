<?php

    namespace Domain\Aggregate\Faculty\Entity;

    use Domain\Entities\Entity;
    use Domain\Shared\Entity\ICourse;

    class CoursesTaught extends Entity implements ICourse
    {

        protected string $abbrev;
        protected string $description;


        public function __construct(string $abbrev, string $description, ?string $id = null)
        {
            $this->abbrev      = $abbrev;
            $this->description = $description;
            parent::__construct($id);
        }


        public function getAbbrev(): string
        {
            return $this->abbrev;
        }

        public function getDescription(): string
        {
            return $this->description;
        }
    }
