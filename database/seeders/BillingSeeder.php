<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BillingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('user_billings')->insert([
                [
                    'user_id' => 2,
                    'country' => 'CZ',
                    'company' => 'Cyberma s.r.o.',
                    'vat' => 'CZ24233943',
                    'city' => 'Prague',
                    'address1' => 'Belehradska 858/23'
                ]
            ]
        );
    }
}
