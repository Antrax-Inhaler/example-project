<?php
// Run this in tinker: require 'debug_update.php';
// It does the EXACT same raw DB::table()->update() that UsersService::updateUser() does
// and reports what actually happened in the DB.

use Illuminate\Support\Facades\DB;

$userId    = 2;
$billingId = 1;

echo "\n=== BEFORE ===\n";
$u = DB::table('users')->where('id', $userId)->first();
$b = DB::table('user_billings')->where('id', $billingId)->first();
echo "first_name:     " . $u->first_name . "\n";
echo "last_name:      " . $u->last_name  . "\n";
echo "country:        " . $b->country . "\n";
echo "company_number: " . $b->company_number . "\n";

// Simulate what UsersService::updateUser() will write
$testFirst    = 'TestFirst_' . rand(100,999);
$testCountry  = 'DE';
$testCompanyN = 'CN-' . rand(1000,9999);

echo "\n=== WRITING ===\n";
echo "first_name      → $testFirst\n";
echo "country         → $testCountry\n";
echo "company_number  → $testCompanyN\n";

$userRows = DB::table('users')
    ->where('id', $userId)
    ->update([
        'first_name' => $testFirst,
        'updated_at' => now(),
    ]);
echo "users rows affected: $userRows\n";

$billingRows = DB::table('user_billings')
    ->where('id', $billingId)
    ->update([
        'country'        => $testCountry,
        'company_number' => $testCompanyN,
        'updated_at'     => now(),
    ]);
echo "user_billings rows affected: $billingRows\n";

echo "\n=== AFTER ===\n";
$u2 = DB::table('users')->where('id', $userId)->first();
$b2 = DB::table('user_billings')->where('id', $billingId)->first();
echo "first_name:     " . $u2->first_name . "\n";
echo "last_name:      " . $u2->last_name  . "\n";
echo "country:        " . $b2->country . "\n";
echo "company_number: " . $b2->company_number . "\n";

echo "\n=== VERDICT ===\n";
if ($u2->first_name === $testFirst && $b2->country === $testCountry) {
    echo "✅ Raw DB writes WORK. The bug is upstream (data not reaching updateUser).\n";
} else {
    echo "❌ Raw DB writes FAILED. Something is wrong at DB/connection level.\n";
    echo "   Check: DB connection, table name, soft-delete global scopes, or triggers.\n";
}
echo "\n";