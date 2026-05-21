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
        Schema::create('d_projects', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('entitled')->nullable();
            $table->string('floors_number')->nullable();
            $table->text('description')->nullable();
            $table->string('city')->nullable();
            $table->integer('zip_code');
            $table->string('address')->nullable();
            $table->string('reference')->nullable()->unique();
            $table->integer('state')->nullable();
            $table->string('tf_number')->nullable();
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
        Schema::dropIfExists('d_projects');
    }
};
