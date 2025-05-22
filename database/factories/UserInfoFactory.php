<?php

    namespace Database\Factories;

    use App\Models\User;
    use App\Models\UserInfo;
    use Illuminate\Database\Eloquent\Factories\Factory;

    /**
     * @extends Factory<UserInfo>
     */
    class UserInfoFactory extends Factory
    {
        /**
         * Define the model's default state.
         *
         * @return array<string, mixed>
         */
        public function definition()
        {
            return [
                'user_id' => User::factory(),
                'firstname' => $this->faker->firstName,
                'lastname' => $this->faker->lastName,
            ];
        }
    }
