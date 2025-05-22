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
        Schema::create('student_research_presentations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('student_research_publication_info_id')->index('srpi_id');
            $table->date('date');
            $table->string('venue');
            $table->string('conference_name');

            $table->timestamps();

            $table->foreign('student_research_publication_info_id', 'srpi_id')
                ->references('id')
                ->on('student_research_publication_infos')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('student_research_presentations');
    }
};
