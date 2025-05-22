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
            Schema::create('faculty_degrees', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('faculty_id')->index();
                $table->uuid('academic_degree_id')->index();
                $table->string('major');
                $table->string('institution');
                $table->string('year_graduated');
                $table->string('academic_honor');
                $table->timestamps();

                $table->foreign('faculty_id')
                    ->references('id')
                    ->on('faculties')
                    ->onUpdate('cascade')
                    ->onDelete('cascade');

                $table->foreign('academic_degree_id')
                    ->references('id')
                    ->on('academic_degrees')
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
            Schema::dropIfExists('faculty_degrees');
        }
    };
