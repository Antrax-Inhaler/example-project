<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id');

            $table->unsignedInteger('role_id')->nullable();
            $table->string('email', 128)->unique();
            $table->char('phone', 15)->unique()->nullable()->default(null);
            $table->string('first_name', 64)->nullable();
            $table->string('last_name', 64)->nullable();
            $table->string('password', 255);
            $table->rememberToken();
            $table->json('registration_location')->nullable();
            $table->integer('verified')->default(0);
            $table->tinyInteger('suspended')->default(0);
            $table->json('data')->nullable()->comment('custom data, e.g. verification code');
            $table->string('time_zone', 40)->default('Europe/London');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
