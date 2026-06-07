<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RemoveColumnsFromUserBillings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_billings', function (Blueprint $table) {
            $table->dropColumn('plan_active_until');
            $table->dropColumn('cancel_plan');
            $table->dropColumn('billing_plan');
            $table->dropColumn('new_month');
            $table->dropColumn('plan_data');
            $table->dropColumn('paypal_payer_id');
            $table->dropColumn('bonus_coins');
            $table->dropColumn('bonus_coins_valid');
            $table->dropColumn('coins');
            $table->dropColumn('coins_valid');
            $table->dropColumn('free_downloads_available');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_billings', function (Blueprint $table) {
            //
        });
    }
}
