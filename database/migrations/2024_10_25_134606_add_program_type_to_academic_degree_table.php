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
                $table->string('field_of_study_id')->nullable()->after('id');

                $table->foreign('field_of_study_id')
                    ->references('id')
                    ->on('field_of_studies')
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
                $table->dropForeign(['field_of_study_id']);
                $table->dropColumn('field_of_study_id');
            });
        }
    };
