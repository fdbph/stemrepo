<?php

    namespace Database\Seeders;

    use App\Models\Student;
    use App\Models\User;
    use Illuminate\Database\Console\Seeds\WithoutModelEvents;
    use Illuminate\Database\Seeder;
    use Illuminate\Support\Facades\Hash;

    class UserSeeder extends Seeder
    {
        /**
         * Run the database seeds.
         *
         * @return void
         */
        public function run()
        {

            User::factory()->create([
                'username' => 'admin',
            ]);

            User::factory()->has(Student::factory()->state([
                'firstname'  => fake()->firstName,
                'middlename' => fake()->lastName,
                'lastname'   => fake()->lastName,
            ]))->create([
                'username' => 'student1',
                'password' => Hash::make('student1'),
                'role'     => 'student'
            ]);

            User::factory()->has(Student::factory()->state([
                'firstname'  => fake()->firstName,
                'middlename' => fake()->lastName,
                'lastname'   => fake()->lastName,
            ]))->create([
                'username' => 'student2',
                'password' => Hash::make('student2'),
                'role'     => 'student'
            ]);

        }
    }
