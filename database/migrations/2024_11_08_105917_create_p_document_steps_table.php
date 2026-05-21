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
        Schema::create('p_document_steps', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('entitled')->nullable();
            $table->tinyInteger('step')->unique();
            $table->timestamps();
            $table->tinyInteger('displayed_offer')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('p_document_steps');
    }
};
