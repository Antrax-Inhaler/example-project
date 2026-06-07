<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersBillingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_billings', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->string('company', 128)->nullable();
            $table->string('vat', 20)->nullable();
            $table->string('company_number', 20)->nullable();
            $table->string('address1', 200)->nullable();
            $table->string('address2', 200)->nullable();
            $table->string('city', 120)->nullable();
            $table->string('state', 120)->nullable();
            $table->string('zip', 16)->nullable();
            $table->string('country', 2);
            $table->string('currency', 3)->default('USD');
            $table->timestamp('plan_active_until')->nullable();
            $table->boolean('cancel_plan')->default(0);
            $table->timestamp('new_month')->nullable()->comment('When next new month starts');
            $table->string('billing_plan', 30)->default('Free');
            $table->json('plan_data')->nullable();
            $table->string('paypal_payer_id', 50)->nullable();
            $table->decimal('bonus_coins', 6, 2)->default(0);
            $table->timestamp('bonus_coins_valid')->nullable();
            $table->decimal('coins', 6, 2)->default(0);
            $table->timestamp('coins_valid')->nullable();
            $table->integer('free_downloads_available')->default(50);
            $table->timestamps();
            $table->softDeletes();


            $table->foreign('user_id')
                ->references('id')->on('users')
                ->onDelete('no action')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users_billing');
    }
}
