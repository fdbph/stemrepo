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
            Schema::create('capstone_members', function (Blueprint $table) {
                $table->uuid('id')->primary()->default(uuid());
                $table->uuid('archive_id')->index();
                $table->uuid('student_id')->index();
                $table->timestamps();

                $table->foreign('archive_id')
                    ->references('id')
                    ->on('capstone_archives')
                    ->onUpdate('cascade')
                    ->onDelete('cascade');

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
            Schema::dropIfExists('capstone_members');
        }
    };
