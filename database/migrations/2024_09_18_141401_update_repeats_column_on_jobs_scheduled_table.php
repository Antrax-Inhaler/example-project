<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('jobs_scheduled', function (Blueprint $table) {
            $table->integer('repeats')->default(0)->comment('-1 for infinite')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jobs_scheduled', function (Blueprint $table) {
            $table->unsignedTinyInteger('repeats')->default(0)->change();
        });
    }
};
