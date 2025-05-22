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
            Schema::create('faculty_training_seminars', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('faculty_id')->index();
                $table->string('type');
                $table->string('theme');
                $table->string('organizer');
                $table->string('venue');
                $table->date('from');
                $table->date('to');

                $table->timestamps();

                $table->foreign('faculty_id')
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
            Schema::dropIfExists('faculty_training_seminars');
        }
    };
