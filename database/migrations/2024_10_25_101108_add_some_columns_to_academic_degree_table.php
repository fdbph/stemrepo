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
            Schema::table('academic_degrees', function (Blueprint $table) {
                $table->string('date_of_offering')->nullable()->after('id');
                $table->uuid('program_chair')->index()->nullable()->after('program');
                $table->string('curriculum_file')->nullable()->after('program_chair');


                $table->foreign('program_chair')
                    ->references('id')
                    ->on('faculties')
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
            Schema::table('academic_degrees', function (Blueprint $table) {
                $table->dropForeign(['program_chair']);
                $table->dropColumn('date_of_offering');
                $table->dropColumn('program_chair');
                $table->dropColumn('curriculum_file');
            });
        }
    };
