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
        Schema::create('d_opointment_properties', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('d_opointment_id')->index('d_opointment_properties_d_opointment_id_foreign');
            $table->unsignedBigInteger('d_property_id')->index('d_opointment_properties_d_property_id_foreign');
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
        Schema::dropIfExists('d_opointment_properties');
    }
};
