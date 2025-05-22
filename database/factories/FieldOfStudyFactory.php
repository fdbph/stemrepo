<?php

    namespace Database\Factories;

    use App\Models\FieldOfStudy;
    use Illuminate\Database\Eloquent\Factories\Factory;

    /**
     * @extends Factory<FieldOfStudy>
     */
    class FieldOfStudyFactory extends Factory
    {
        /**
         * Define the model's default state.
         *
         * @return array<string, mixed>
         */
        public function definition()
        {
            return [
                'id'         => uuid(),
                'field'      => 'Information Technolgy',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
    }
