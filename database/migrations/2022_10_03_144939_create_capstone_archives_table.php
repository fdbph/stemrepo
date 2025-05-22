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
            Schema::create('capstone_archives', function (Blueprint $table) {
                $table->uuid('id')->primary()->default(uuid());
                $table->uuid('course_id')->index();
                $table->string('title');
                $table->string('description');
                $table->string('upload_path');
                $table->integer('school_start');
                $table->integer('school_end');
                $table->timestamps();

                $table->foreign('course_id')
                    ->references('id')
                    ->on('courses')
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
            Schema::dropIfExists('capstone_archives');
        }
    };
