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
        Schema::create('d_opointments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('entitled')->nullable();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('d_client_id')->index('d_opointments_d_client_id_foreign');
            $table->unsignedBigInteger('p_appointment_type_id')->index('d_opointments_p_appointment_type_id_foreign');
            $table->unsignedBigInteger('d_document_header_id')->nullable()->index('d_opointments_d_document_header_id_foreign');
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->integer('state');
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
        Schema::dropIfExists('d_opointments');
    }
};
