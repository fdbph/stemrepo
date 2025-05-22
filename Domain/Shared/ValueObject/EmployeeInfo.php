<?php

	namespace Domain\Shared\ValueObject;

	class EmployeeInfo
	{
        protected string $id_number;
        protected string $firstname;
        protected string $lastname;

        public function __construct(string $id_number, string $firstname, string $lastname)
        {
            $this->id_number = $id_number;
            $this->firstname = $firstname;
            $this->lastname  = $lastname;
        }

        public function getIdNumber(): string
        {
            return $this->id_number;
        }

        public function getFirstname(): string
        {
            return $this->firstname;
        }

        public function getLastname(): string
        {
            return $this->lastname;
        }

        public function completeName() : string
        {
            return ucwords($this->firstname . ' ' . $this->lastname);
        }




    }
