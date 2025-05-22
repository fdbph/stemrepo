<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        /**
         * Run the migrations.
         *
         * @return void
         */
        public function up()
        {
            Schema::create('student_academic_milestones', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('student_id')->index();
                $table->string('research_title');
                $table->date('comprehensive_exam_date')->nullable();
                $table->date('concept_date')->nullable();
                $table->date('proposal_date')->nullable();
                $table->date('final_defense_date')->nullable();

                $table->timestamps();


                $table->foreign('student_id')
                    ->references('id')
                    ->on('students')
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
            Schema::dropIfExists('student_academic_milestones');
        }
    };
