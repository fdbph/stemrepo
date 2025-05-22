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
            Schema::create('faculty_research_publication_infos', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('faculty_research_publication_id')->index('frp_id');
                $table->date('date');
                $table->string('journal');

                $table->timestamps();

                $table->foreign('faculty_research_publication_id', 'frp_id')
                    ->references('id')
                    ->on('faculty_research_publications')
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
            Schema::dropIfExists('faculty_research_publication_infos');
        }
    };
