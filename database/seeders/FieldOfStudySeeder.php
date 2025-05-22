<?php

    namespace Database\Seeders;

    use App\Models\AcademicDegree;
    use App\Models\FieldOfStudy;
    use Illuminate\Database\Console\Seeds\WithoutModelEvents;
    use Illuminate\Database\Seeder;

    class FieldOfStudySeeder extends Seeder
    {
        /**
         * Run the database seeds.
         *
         * @return void
         */
        public function run()
        {
            $fields_of_studies = [
                'COMPUTER STUDIES',
                'CRIMINAL JUSTICE',
                'SOCIAL WORK',
                'PSYCHOLOGY',
                'MASTERS OF ARTS IN NURSING',
                'PUBLIC ADMINISTRATION AND GOVERNANCE',
            ];

            foreach ($fields_of_studies as $field) {
                FieldOfStudy::create([
                    'field' => $field
                ]);
            }

        }
    }
