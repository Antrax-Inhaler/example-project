<?php
namespace Database\MockSeeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MockUsersSeeder extends Seeder
{
    public function run()
    {
        DB::transaction(function() {
            for ($i=0; $i < 50; $i++) {
                $userId = DB::table('users')->insertGetId([
                    'username' => fake()->unique()->userName(),
                    'role_id' => mt_rand(1, 3),
                    'first_name' => fake()->unique()->firstName(),
                    'last_name' => fake()->unique()->lastName(),
                    'email' => fake()->unique()->email(),
                    'password' => bcrypt('1234'),
                    'registration_location' => '{}',
                    'verified' => 1,
                    'time_zone' => 'Europe/London',
                    'created_at' => \Carbon\Carbon::now(),
                    'updated_at' => \Carbon\Carbon::now()
                ]);

                DB::table('user_billings')->insert([
                    'user_id' => $userId,
                    'country' => 'CZ'
                ]);
            }
        });
    }
}
