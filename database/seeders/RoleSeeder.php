<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $allPermissions = [
            "Admin/dashboard",
            "Users/get",
            "Users/add",
            "Users/update",
            "Users/delete",
            "Roles/get",
            "Auth/createAuthTokens",
            "Payments/get",
            "Payments/createUpdate",
            "Payments/delete",
            "Graphics/get",
            "Graphics/add",
            "Graphics/update",
            "Graphics/delete"
        ];


        DB::table('roles')->insert([
                [
                    'role_name' => 'root',
                    'permissions' => json_encode($allPermissions),
                    'description' => 'All permissions',
                ],
                [
                    'role_name' => 'guest',
                    'permissions' => json_encode([]),
                    'description' => '',
                ],
                [
                    'role_name' => 'regular',
                    'permissions' => json_encode(['voteSuggestions']),
                    'description' => '',
                ]]

        );
    }
}
