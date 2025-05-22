<?php

    namespace Database\Factories;

    use App\Models\AcademicDegree;
    use App\Models\Course;
    use App\Models\Student;
    use App\Models\User;
    use Illuminate\Database\Eloquent\Factories\Factory;

    /**
     * @extends Factory<Student>
     */
    class StudentFactory extends Factory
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
                'user_id'    => User::factory(),
                'firstname'  => $this->faker->firstName,
                'middlename' => $this->faker->lastName,
                'lastname'   => $this->faker->lastName,
                'academic_degree_id'  => AcademicDegree::factory(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
    }
