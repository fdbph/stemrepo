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
            Schema::create('department_coordinators', function (Blueprint $table) {
                $table->uuid('id')->primary()->default(uuid());
                $table->uuid('user_id')->index()->nullable();
                $table->string('firstname');
                $table->string('lastname');
                $table->string('gender');
                $table->uuid('course_id');
                $table->timestamps();

                $table->foreign('course_id')
                    ->references('id')
                    ->on('courses')
                    ->onUpdate('cascade')
                    ->onDelete('cascade');


                $table->foreign('user_id')
                    ->references('id')
                    ->on('users')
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
            Schema::dropIfExists('department_coordinators');
        }
    };
