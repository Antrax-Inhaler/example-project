<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert([
            [
                'username' => 'guest',
                'role_id' => 2,
                'first_name' => '',
                'last_name' => '',
                'email' => 'info@example-project.net',
                'password' => 'guest cannot login',
                'verified' => 0,
                'registration_location' => '{}',
                'time_zone' => 'Europe/London',
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now()
            ],
            [
                'username' => 'admin',
                'role_id' => 1,
                'first_name' => 'Admin',
                'last_name' => 'User',
                'email' => 'admin@example-project.net',
                'password' => bcrypt('admin'),
                'verified' => 1,
                'registration_location' => '{}',
                'time_zone' => 'Europe/London',
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now()
            ],
            [
                'username' => 'web-graphics',
                'role_id' => 1,
                'first_name' => 'Peter',
                'last_name' => 'Matisko',
                'email' => 'info@cyberma.net',
                'password' => '$2y$10$yJkSb/YlBPp51aBAWHfSd.zHhMfVO690QrJDeFhvdNeSN8euL/3/u',   //123456
                'verified' => 1,
                'registration_location' => '{}',
                'time_zone' => 'Europe/London',
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now()
            ]
        ]);

        //$this->createUsersWithBilling();
    }

    public function createUsersWithBilling()
    {

    }
}
