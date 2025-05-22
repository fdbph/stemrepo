<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('academic_degrees', function (Blueprint $table) {
            $table->string('level_of_accreditation')->nullable()->after('program');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('academic_degrees', function (Blueprint $table) {
            $table->dropColumn('level_of_accreditation');
        });
    }
};
