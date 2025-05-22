<?php

    namespace Domain\Aggregate\Faculty\Entity;

    use Domain\Aggregate\Faculty\ValueObject\ResearchFile;
    use Domain\Entities\Entity;

    class PublicationResearch extends Entity
    {
        protected string $research_title;
        protected ?string $journal;
        protected ?string $date;
        protected ResearchFile $file;
        protected ResearchPresentation $presentation;

        public function __construct(string $research_title, ?string $id = null)
        {
            $this->research_title = $research_title;
            parent::__construct($id);
        }

        public function setUploadedFile(ResearchFile $file): void
        {
            $this->file = $file;
        }

        public function setInfo(?string $date, ?string $journal): void
        {
            $this->date = $date;
            $this->journal = $journal;
        }

        public function getResearchTitle(): string
        {
            return $this->research_title ?? "";
        }

        public function getJournal(): string
        {
            return $this->journal;
        }

        public function getDate(): string
        {
            return $this->date;
        }

        public function getFile(): ResearchFile
        {
            return $this->file;
        }

        public function hasTitle() : bool {
            return $this->research_title;
        }

        public function setPresentation(ResearchPresentation $presentation): void
        {
            $this->presentation = $presentation;
        }

        public function getPresentation(): ResearchPresentation
        {
            return $this->presentation;
        }





    }
