<?php

    namespace Database\Seeders;

    use App\Models\Course;
    use Illuminate\Database\Console\Seeds\WithoutModelEvents;
    use Illuminate\Database\Seeder;
    use Illuminate\Support\Facades\DB;

    class CourseSeeder extends Seeder
    {
        /**
         * Run the database seeds.
         *
         * @return void
         */
        public function run()
        {


            $courses  = [
                [
                    'id'            => uuid(),
                    'code'          => "Ed.D. (Educational Management)",
                    'description'   => "Doctor of Education (Major in Educational Management)",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ],
                [
                    'id'            => uuid(),
                    'code'          => "Ed.D. (English Language Teaching)",
                    'description'   => "Doctor of Education (Major in English Language Teaching)",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ],
                [
                    'id'            => uuid(),
                    'code'          => "Ed.D. (Teaching Social Sciences)",
                    'description'   => "Doctor of Education (Major in Teaching Social Sciences)",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ],
                [
                    'id'            => uuid(),
                    'code'          => "Ed.D. (Teaching Physical Education)",
                    'description'   => "Doctor of Education (Major in Teaching Physical Education)",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ],
                [
                    'id'            => uuid(),
                    'code'          => "Ed.D. (Teaching Religious Studies)",
                    'description'   => "Doctor of Education (Major in Teaching Religious Studies)",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ],
                [
                    'id'            => uuid(),
                    'code'          => "Ph.D. (Business Management)",
                    'description'   => "Doctor of Philosophy (Major in Business Management)",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ],
                [
                    'id'            => uuid(),
                    'code'          => "Ph.D. (Development Management)",
                    'description'   => "Doctor of Philosophy (Major in Development Management)",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ],
                [
                    'id'            => uuid(),
                    'code'          => "Ph.D. (Educational Management)",
                    'description'   => "Doctor of Philosophy (Major in Educational Management)",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ],
                [
                    'id'            => uuid(),
                    'code'          => "Ph.D. (Psychology)",
                    'description'   => "Doctor of Philosophy (Major in Psychology)",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ],
                [
                    'id'            => uuid(),
                    'code'          => "M.A.Ed. (Early Childhood Education)",
                    'description'   => "Master of Arts in Education (Major in Early Childhood Education)",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ],
                [
                    'id'            => uuid(),
                    'code'          => "M.A.Ed. (Educational Management)",
                    'description'   => "Master of Arts in Education (Major in Educational Management)",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ],
                [
                    'id'            => uuid(),
                    'code'          => "M.A.Ed. (English)",
                    'description'   => "Master of Arts in Education (Major in English)",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ],
                [
                    'id'            => uuid(),
                    'code'          => "M.A.Ed. (Filipino)",
                    'description'   => "Master of Arts in Education (Major in Filipino)",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ],
                [
                    'id'            => uuid(),
                    'code'          => "M.A.Ed. (Mathematics)",
                    'description'   => "Master of Arts in Education (Major in Mathematics)",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ],
                [
                    'id'            => uuid(),
                    'code'          => "M.A.Ed. (Natural Science)",
                    'description'   => "Master of Arts in Education (Major in Natural Science)",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ],
                [
                    'id'            => uuid(),
                    'code'          => "M.A.Ed. (Physical Education)",
                    'description'   => "Master of Arts in Education (Major in Physical Education)",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ],
                [
                    'id'            => uuid(),
                    'code'          => "BSIS",
                    'description'   => "Bachelor of Science in Information Science",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ],
                [
                    'id'            => uuid(),
                    'code'          => "BSOA",
                    'description'   => "Bachelor of Science in Office Administration",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ],
                [
                    'id'            => uuid(),
                    'code'          => "BSIT",
                    'description'   => "Bachelor of Science in Information Technology",
                    'document_type' => 'pdf',
                    'created_at'    => now(),
                    'updated_at'    => now()
                ]
            ];


            DB::table('courses')->insert($courses);
        }
    }
