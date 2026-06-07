<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class FirstDatabaseSeeder extends Seeder
{
    public function run()
    {
         $this->call(RoleSeeder::class);
         $this->call(UsersSeeder::class);
         $this->call(BillingSeeder::class);
    }
}
