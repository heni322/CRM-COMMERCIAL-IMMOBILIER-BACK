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
        Schema::table('d_opointments', function (Blueprint $table) {
            $table->foreign(['d_client_id'])->references(['id'])->on('d_clients')->onUpdate('CASCADE')->onDelete('CASCADE');
            $table->foreign(['d_document_header_id'])->references(['id'])->on('d_document_headers')->onUpdate('CASCADE')->onDelete('CASCADE');
            $table->foreign(['p_appointment_type_id'])->references(['id'])->on('p_appointment_types')->onUpdate('CASCADE')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('d_opointments', function (Blueprint $table) {
            $table->dropForeign('d_opointments_d_client_id_foreign');
            $table->dropForeign('d_opointments_d_document_header_id_foreign');
            $table->dropForeign('d_opointments_p_appointment_type_id_foreign');
        });
    }
};
