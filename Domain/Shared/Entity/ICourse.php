<?php

    namespace Domain\Shared\Entity;

    interface ICourse
    {
        public function getId(): string;

        public function getAbbrev(): string;

        public function getDescription(): string;

    }
