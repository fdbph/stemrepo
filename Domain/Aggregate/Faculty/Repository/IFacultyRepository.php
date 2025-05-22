<?php

    namespace Domain\Aggregate\Faculty\Repository;

    use Domain\Aggregate\Faculty\Entity\Faculty;
    use Domain\Aggregate\Faculty\Entity\PublicationResearch;
    use Domain\Shared\Entity\ICourse;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    interface IFacultyRepository
    {
        public function all(): Collection;

        public function _all(): array;

        public function getAllAcademicDegrees(): Collection;

        public function Save(Faculty $faculty, string $department_id, string $degree): void;

        public function Find(string $id): Model;


        public function _find(string $id): ?Faculty;

        public function Update(Faculty $faculty, string $department_id, string $degree): void;

        public function Delete(string $id): void;

        public function CountAllListOfAcadDegrees(): array;

        public function CountByDegrees(string $degree_id): int;


        public function search(string $text, string $column): Collection;

        public function saveAssignCourse(Faculty $faculty): void;

        public function removeAssignCourse(string $id): void;

        public function saveResearchTitle(string $title, string $research_id): void;

        public function updateResearchTitle(PublicationResearch $research, string $id): void;

        public function saveResearchTitleWithFile(Faculty $faculty): void;

        public function saveResearchInfo(Faculty $faculty) : void;

        public function saveResearchPresentation(Faculty $faculty) : void;

        public function findByResearch(string $id) : ?PublicationResearch;

    }
