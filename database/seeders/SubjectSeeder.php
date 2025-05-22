<?php

    namespace Database\Seeders;

    use App\Models\AcademicDegree;
    use App\Models\Subject;
    use Illuminate\Database\Console\Seeds\WithoutModelEvents;
    use Illuminate\Database\Seeder;
    use Illuminate\Support\Facades\DB;

    class SubjectSeeder extends Seeder
    {
        /**
         * Run the database seeds.
         *
         * @return void
         */
        public function run()
        {
            $academicDegree = AcademicDegree::first();
            DB::table('subjects')->insert($this->data($academicDegree));
        }

        private function data($academicDegree) : array
        {
           return [
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "MATH",
                    'description'       => "Mathematics",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "PHYS",
                    'description'       => "Physics",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "CHEM",
                    'description'       => "Chemistry",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "BIO",
                    'description'       => "Biology",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "HIST",
                    'description'       => "History",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "ARTS",
                    'description'       => "Arts",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "PSYC",
                    'description'       => "Psychology",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "SOC",
                    'description'       => "Sociology",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "ECON",
                    'description'       => "Economics",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "PHIL",
                    'description'       => "Philosophy",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "LIT",
                    'description'       => "Literature",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "MUSIC",
                    'description'       => "Music",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "EDUC",
                    'description'       => "Education",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "LAW",
                    'description'       => "Law",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "MED",
                    'description'       => "Medicine",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "ENG",
                    'description'       => "Engineering",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "ARCH",
                    'description'       => "Architecture",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "BUS",
                    'description'       => "Business",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "COM",
                    'description'       => "Computer Science",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ],
                [
                    'id'                => uuid(),
                    'academic_degree_id'=> $academicDegree->id,
                    'code'              => "NURS",
                    'description'       => "Nursing",
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]
            ];

        }
    }
