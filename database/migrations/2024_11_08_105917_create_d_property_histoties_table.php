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
        Schema::create('d_property_histoties', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('d_property_id')->index('d_property_histoties_d_property_id_foreign');
            $table->string('entitled')->nullable();
            $table->text('description')->nullable();
            $table->string('color')->nullable();
            $table->string('creator')->nullable();
            $table->string('client')->nullable();
            $table->string('icon')->nullable();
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
        Schema::dropIfExists('d_property_histoties');
    }
};
