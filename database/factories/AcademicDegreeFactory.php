<?php

    namespace Database\Factories;

    use App\Models\AcademicDegree;
    use App\Models\FieldOfStudy;
    use Illuminate\Database\Eloquent\Factories\Factory;

    /**
     * @extends Factory<AcademicDegree>
     */
    class AcademicDegreeFactory extends Factory
    {
        /**
         * Define the model's default state.
         *
         * @return array<string, mixed>
         */
        public function definition()
        {
            return [
                'field_of_study_id'      => FieldOfStudy::factory(),
                'date_of_offering'       => now(),
                'degree'                 => 'masters_degree',
                'abbrevs'                => 'SAMP',
                'program'                => 'SAMPLES',
                'level_of_accreditation' => 'level_3',
                'program_chair'          => null,
            ];
        }
    }
