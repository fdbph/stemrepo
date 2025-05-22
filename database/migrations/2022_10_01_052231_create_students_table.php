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
            Schema::create('students', function (Blueprint $table) {
                $table->uuid('id')->primary()->default(uuid());
                $table->uuid('user_id')->index();
                $table->string('student_number');
                $table->string("civil_status");
                $table->string("email_address");
                $table->string('firstname');
                $table->string('middlename');
                $table->string('lastname');
                $table->string('gender');
                $table->date('birthdate');
                $table->string('contact_number');

                $table->uuid('academic_degree_id')->index();

                $table->timestamps();

                $table->foreign('academic_degree_id')
                    ->references('id')
                    ->on('academic_degrees')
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
            Schema::dropIfExists('students');
        }
    };
