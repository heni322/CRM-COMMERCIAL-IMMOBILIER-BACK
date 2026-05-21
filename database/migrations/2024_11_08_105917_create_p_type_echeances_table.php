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
        Schema::create('p_type_echeances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('entitled')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->tinyInteger('nature')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('p_type_echeances');
    }
};
