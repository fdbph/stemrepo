<?php

    namespace App\Repositories;

    use App\Models\CapstoneArchive;
    use App\Models\DocumentArchive as DocumentArchiveViewModel;
    use App\Models\Student;
    use Domain\Entities\DocumentArchive;
    use Domain\Repository\IArchiveRepository;
    use Illuminate\Contracts\Pagination\LengthAwarePaginator;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Support\Carbon;
    use Illuminate\Support\Facades\DB;

    class ArchiveRepository implements IArchiveRepository
    {

        public function search($column, $value): LengthAwarePaginator
        {
            $result = collect($this->search_query($column, $value))->map(function ($val) {
                return $val->ca_id;
            })->toArray();

            return CapstoneArchive::with(['Course', 'Researcher'])->whereIn('id', $result)->paginate(5);
        }

        private function search_query($column, $value)
        {
            $sql = "SELECT *, ca.id as ca_id, c.code as code, ";
            $sql .= "CONCAT_WS('' ,s.firstname,s.lastname,s.middlename) as student_name ";
            $sql .= "FROM capstone_archives ca ";
            $sql .= "LEFT JOIN courses c on ca.course_id = c.id ";
            $sql .= "LEFT JOIN capstone_members cm on ca.id = cm.archive_id ";
            $sql .= "LEFT JOIN students s on c.id = s.course_id and cm.student_id = s.id ";
            $sql .= "HAVING " . $column . " LIKE '%" . $value . "%'";
            return DB::select(DB::raw($sql));
        }


        public function GetAllArchiveOwners(): Collection
        {
            return Student::with('User')->get();
        }

        public function GetAllArchiveByOwners(string $owner_id): Collection
        {
            $id = null;

            $student = DB::table('students')->where([
                'id' => $owner_id
            ])->first();

            $id = !$student ? null : $student->id;

            if (!$student) {
                $user = DB::table('users')->where(['id' => $owner_id])->first();
                $id   = $user->id;
            }

            return DocumentArchiveViewModel::where(['user_id' => $id])->get();
        }


        public function Save(DocumentArchive $archive, string $owner_id): void
        {
            DB::table('document_archives')->insert([
                'id'              => uuid(),
                'user_id'         => $owner_id,
                'doc_name'        => $archive->getName(),
                'doc_description' => $archive->getDescription(),
                'type'            => $archive->getType(),
                'file_name'       => $archive->filename,
                'created_at'      => now(),
                'updated_at'      => now()
            ]);
        }

        public function SaveStudentResearch(DocumentArchive $archive, string $title, string $student_id): void
        {
            DB::table('student_research_publications')->insert([
                'id'            => uuid(),
                'student_id'    => $student_id,
                'title'         => $title,
                'research_file' => $archive->getFilename(),
                'created_at'    => now(),
                'updated_at'    => now()
            ]);
        }


        public function all(): Collection
        {
            return DocumentArchiveViewModel::all();
        }

        public function paginate(int $number): LengthAwarePaginator
        {
            return DocumentArchiveViewModel::withTrashed()->paginate($number);
        }

        public function allPaginateWithTrashed(int $num): LengthAwarePaginator
        {
            return DocumentArchiveViewModel::withTrashed()->paginate($num);
        }

        public function allPaginateWithTrashedOnly(int $num): LengthAwarePaginator
        {
            return DocumentArchiveViewModel::onlyTrashed()->paginate($num);
        }


        public function Find(string $id): object|null
        {
            return DocumentArchiveViewModel::with(['User'])->where([
                'id' => $id
            ])->first();
        }

        public function Update(DocumentArchive $archive, string $owner_id): void
        {

            DB::table('document_archives')->where(['id' => $archive->getId()])->update([
                'user_id'         => $owner_id,
                'doc_name'        => $archive->getName(),
                'doc_description' => $archive->getDescription(),
                'type'            => $archive->getType(),
                'created_at'      => now(),
                'updated_at'      => now()
            ]);
        }

        public function Delete(string $id): void
        {
            DocumentArchiveViewModel::destroy($id);
        }

        public function CountAllArchiveOwner(): int
        {
            return DB::table('students')->count();
        }

        public function CountAllArchives(): int
        {
            return DB::table('document_archives')->count();
        }

        public function GetAllSearchType($search, $col, $doc_type): Collection
        {
            if ($col == 'owner') {
                $ids = $this->GetAllDocArchiveIds($this->QueryFindStudentByCompleteName($search));

            } else {
                $ids = $this->GetAllDocArchiveIds($this->QueryFindColumnAndSearch($col, $search, $doc_type));

            }
            return DocumentArchiveViewModel::whereIn('id', $ids)->get();
        }

        public function GetAllSearchDocType($doc_type): Collection
        {
            $ids = $this->GetAllDocArchiveIds($this->QueryFindByDocType($doc_type));
            return DocumentArchiveViewModel::whereIn('id', $ids)->get();
        }

        private function QueryFindStudentByCompleteName(string $search_name): array
        {
            $sql = "SELECT da.* FROM document_archives da ";
            $sql .= "LEFT JOIN users u ON da.user_id = u.id ";
            $sql .= "LEFT JOIN students s ON u.id = s.user_id ";
            $sql .= "WHERE CONCAT(s.lastname, ', ', s.firstname) LIKE '%" . $search_name . "%'";
            return DB::select(DB::raw($sql));
        }

        private function QueryFindColumnAndSearch(string $col, string $search_name, string $doc_type): array
        {
            $sql = "SELECT da.* FROM document_archives da ";
            $sql .= "LEFT JOIN users u ON da.user_id = u.id ";
            $sql .= "LEFT JOIN students s ON u.id = s.user_id ";
            $sql .= "WHERE " . $col . " LIKE '%" . $search_name . "%' AND type='" . $doc_type . "' ";
            return DB::select(DB::raw($sql));
        }

        private function QueryFindByDocType(string $doc_type): array
        {
            $sql = "SELECT da.* FROM document_archives da ";
            $sql .= "LEFT JOIN users u ON da.user_id = u.id ";
            $sql .= "LEFT JOIN students s ON u.id = s.user_id ";
            $sql .= "WHERE type='" . $doc_type . "' ";
            return DB::select(DB::raw($sql));
        }

        private function GetAllDocArchiveIds(array $db_data): array
        {
            return collect($db_data)->map(function ($d) {
                return $d->id;
            })->toArray();
        }


        public function FindByOwner(string $owner_id): object|null
        {

            $student = Student::find($owner_id);

            if (!$student) {
                $student = Student::where(['user_id' => $owner_id])->first();
            }


            return $student;
        }

        public function CountDocumentByType(string $type): int
        {
            return DB::table('document_archives')->where(['type' => $type])->count();
        }

        public function GetAllGroupByDate(): Collection
        {
            return DocumentArchiveViewModel::all()->groupBy(function ($date) {
                return Carbon::parse($date->created_at)->format('m/d/Y');
            });
        }


        public function restore(string $id): void
        {
            DocumentArchiveViewModel::where('id', $id)->withTrashed()->update([
                'deleted_at' => NULL
            ]);
        }
    }
