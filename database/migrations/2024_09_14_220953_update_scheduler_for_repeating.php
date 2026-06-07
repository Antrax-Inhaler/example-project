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
            $table->string('repeat_after', 10)->after('run_at')->nullable()->comment('In the form of PHP interval');
            $table->unsignedTinyInteger('repeats')->after('repeat_after')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
