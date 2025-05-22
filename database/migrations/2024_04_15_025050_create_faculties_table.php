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
            Schema::create('faculties', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('user_id')->index();
                $table->uuid('department_id')->index();
                $table->string('id_number');
                $table->string('email_address');
                $table->string('firstname');
                $table->string('middlename');
                $table->string('lastname');
                $table->date('date_of_birth');
                $table->string('gender');
                $table->date('employment_date');
                $table->string('contact_number');
                $table->string('civil_status');
                $table->timestamps();

                $table->foreign('department_id')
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
            Schema::dropIfExists('faculties');
        }
    };
