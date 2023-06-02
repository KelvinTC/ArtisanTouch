<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->morphs('document');
            $table->integer('user_id')->nullable();
            $table->string('path')->nullable();
            $table->string('name')->nullable();
            $table->string('f_name')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('ext')->nullable();
            $table->string('size')->nullable();

            $table->text('notes')->nullable();
            $table->string('tag')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('documents');
    }
}
