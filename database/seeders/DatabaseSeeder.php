<?php

    namespace Database\Seeders;

    // use Illuminate\Database\Console\Seeds\WithoutModelEvents;
    use App\Models\AcademicDegree;
    use Illuminate\Database\Seeder;

    class DatabaseSeeder extends Seeder
    {
        /**
         * Seed the application's database.
         *
         * @return void
         */
        public function run()
        {

            $this->call([
                CourseSeeder::class,
                UserSeeder::class,
                AuditTrailSeeder::class,
                FieldOfStudySeeder::class,
                AcademicDegreeSeeder::class,
                SubjectSeeder::class
            ]);


        }
    }
