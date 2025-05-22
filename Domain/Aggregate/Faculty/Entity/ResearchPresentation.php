<?php

	namespace Domain\Aggregate\Faculty\Entity;

	class ResearchPresentation
	{
        protected string $date;
        protected string $venue;
        protected string $conference;

        public function __construct(?string $date, ?string $venue, ?string $conference)
        {
            $this->date       = $date ?? now();
            $this->venue      = $venue ?? "N/A";
            $this->conference = $conference ?? "N/A";
        }

        public function getDate(): string
        {
            return $this->date;
        }

        public function getVenue(): string
        {
            return $this->venue;
        }

        public function getConference(): string
        {
            return $this->conference;
        }




    }
