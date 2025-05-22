<?php

    namespace Database\Seeders;

    use App\Models\FieldOfStudy;
    use Illuminate\Database\Seeder;
    use Illuminate\Support\Facades\DB;

    class AcademicDegreeSeeder extends Seeder
    {
        /**
         * Run the database seeds.
         *
         * @return void
         */
        public function run()
        {

            $fields = FieldOfStudy::all();

            foreach ($fields as $field) {

                if ($field->field == "COMPUTER STUDIES") {

                    DB::table('academic_degrees')->insert($this->computerStudies($field->id));
                }
                if ($field->field == "PSYCHOLOGY") {
                    DB::table('academic_degrees')->insert($this->psychology($field->id));
                }

            }


        }

        private function psychology($field_id): array
        {

            return [
                [
                    "id"                     => uuid(),
                    "field_of_study_id"      => $field_id,
                    "date_of_offering"       => now(),
                    "degree"                 => 'doctorate_degree',
                    "abbrevs"                => 'PsyD',
                    "program"                => 'Doctor in Philosophy major in Psychology',
                    "level_of_accreditation" => 'level_1',
                    "program_chair"          => null,
                    "curriculum_file"        => null,
                    "created_at"             => now(),
                    "updated_at"             => now(),
                ],
                [
                    "id"                     => uuid(),
                    "field_of_study_id"      => $field_id,
                    "date_of_offering"       => now(),
                    "degree"                 => 'masters_degree',
                    "abbrevs"                => 'MSPsy',
                    "program"                => 'Master of Science in Psychology',
                    "level_of_accreditation" => 'level_1',
                    "program_chair"          => null,
                    "curriculum_file"        => null,
                    "created_at"             => now(),
                    "updated_at"             => now(),
                ],
            ];

        }

        private function computerStudies($field_id): array
        {
            return [
                [
                    "id"                     => uuid(),
                    "field_of_study_id"      => $field_id,
                    "date_of_offering"       => now(),
                    "degree"                 => 'doctorate_degree',
                    "abbrevs"                => 'MSCS',
                    "program"                => 'Master of Science in Computer Science',
                    "level_of_accreditation" => 'level_1',
                    "program_chair"          => null,
                    "curriculum_file"        => null,
                    "created_at"             => now(),
                    "updated_at"             => now(),
                ],
                [
                    "id"                     => uuid(),
                    "field_of_study_id"      => $field_id,
                    "date_of_offering"       => now(),
                    "degree"                 => 'masters_degree',
                    "abbrevs"                => 'MIT',
                    "program"                => 'Master in Information Technology',
                    "level_of_accreditation" => 'level_1',
                    "program_chair"          => null,
                    "curriculum_file"        => null,
                    "created_at"             => now(),
                    "updated_at"             => now(),
                ],
                [
                    "id"                     => uuid(),
                    "field_of_study_id"      => $field_id,
                    "date_of_offering"       => now(),
                    "degree"                 => 'masters_degree',
                    "abbrevs"                => 'MIS',
                    "program"                => 'Master in in Information System',
                    "level_of_accreditation" => 'level_1',
                    "program_chair"          => null,
                    "curriculum_file"        => null,
                    "created_at"             => now(),
                    "updated_at"             => now(),
                ]
            ];
        }
    }
