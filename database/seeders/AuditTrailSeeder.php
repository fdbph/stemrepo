<?php

    namespace Database\Seeders;

    use App\Models\AuditTrail;
    use App\Models\User;
    use Illuminate\Database\Console\Seeds\WithoutModelEvents;
    use Illuminate\Database\Seeder;

    class AuditTrailSeeder extends Seeder
    {
        /**
         * Run the database seys
         * eds.
         *
         * @return void
         */
        public function run()
        {
            $user  = User::first();

            AuditTrail::create([
                'user_id' => $user->id,
                'action'  => fake()->paragraph(),
            ]);
        }
    }
