<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('document_archives', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(uuid());
            $table->uuid('user_id')->index()->nullable();
            $table->string('doc_name');
            $table->string('doc_description');
            $table->string('file_name');
            $table->string('type');

            $table->timestamps();

            $table->softDeletes();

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
        Schema::dropIfExists('document_archives');
    }
};
