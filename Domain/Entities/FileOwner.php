<?php

    namespace Domain\Entities;

    class FileOwner extends Entity
    {
        protected string $firstname;
        protected string $lastname;
        protected string $role;

        public function __construct(string $firstname, string $lastname, string $role, ?string $id = null)
        {

            $this->firstname = $firstname;
            $this->lastname  = $lastname;
            $this->role      = $role;
            parent::__construct($id);
        }


        public function completeName(): string
        {
            return $this->getLastname() . ", " . $this->getFirstname();
        }


        public function getFirstname(): string
        {
            return $this->firstname;
        }

        public function getLastname(): string
        {
            return $this->lastname;
        }

        public function getRole(): string
        {
            return $this->role;
        }


    }
