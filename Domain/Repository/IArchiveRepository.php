<?php

    namespace Domain\Repository;

    use Domain\Entities\DocumentArchive;
    use Illuminate\Contracts\Pagination\LengthAwarePaginator;
    use Illuminate\Database\Eloquent\Collection;

    interface IArchiveRepository
    {
        public function search($column, $value): LengthAwarePaginator;


        public function GetAllArchiveOwners(): Collection;

        public function CountAllArchiveOwner(): int;

        public function CountDocumentByType(string $type) : int;

        public function GetAllArchiveByOwners(string $owner_id): Collection;

        public function Save(DocumentArchive $archive, string $owner_id): void;

        public function SaveStudentResearch(DocumentArchive $archive, string $title, string $student_id): void;

        public function all(): Collection;

        public function paginate(int $number) : LengthAwarePaginator;

        public function allPaginateWithTrashed(int $num)  : LengthAwarePaginator;

        public function allPaginateWithTrashedOnly(int $num)  : LengthAwarePaginator;

        public function Find(string $id): object|null;

        public function Update(DocumentArchive $archive, string $owner_id): void;

        public function Delete(string $id): void;

        public function CountAllArchives(): int;

        public function GetAllSearchType(string $search, string $col, string $doc_type): Collection;

        public function GetAllSearchDocType($doc_type): Collection;

        public function FindByOwner(string $owner_id): object|null;

        public function GetAllGroupByDate() : Collection;

        public function restore(string $id) : void;


    }
