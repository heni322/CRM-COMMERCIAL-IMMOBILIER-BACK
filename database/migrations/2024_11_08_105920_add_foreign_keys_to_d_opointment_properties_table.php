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
        Schema::table('d_opointment_properties', function (Blueprint $table) {
            $table->foreign(['d_opointment_id'])->references(['id'])->on('d_opointments')->onUpdate('CASCADE')->onDelete('CASCADE');
            $table->foreign(['d_property_id'])->references(['id'])->on('d_properties')->onUpdate('CASCADE')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('d_opointment_properties', function (Blueprint $table) {
            $table->dropForeign('d_opointment_properties_d_opointment_id_foreign');
            $table->dropForeign('d_opointment_properties_d_property_id_foreign');
        });
    }
};
