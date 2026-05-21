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
        Schema::create('p_preferences', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('pagination')->nullable();
            $table->string('smtp')->nullable();
            $table->integer('tva')->nullable();
            $table->integer('warning_notification')->nullable();
            $table->string('devise')->nullable();
            $table->string('sigle_devise')->nullable();
            $table->integer('round');
            $table->string('image')->nullable();
            $table->string('society_name')->nullable();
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
        Schema::dropIfExists('p_preferences');
    }
};
