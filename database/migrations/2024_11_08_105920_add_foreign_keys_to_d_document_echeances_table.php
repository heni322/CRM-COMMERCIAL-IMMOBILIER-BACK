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
        Schema::table('d_document_echeances', function (Blueprint $table) {
            $table->foreign(['d_document_header_id'])->references(['id'])->on('d_document_headers')->onUpdate('CASCADE')->onDelete('CASCADE');
            $table->foreign(['p_type_echeance_id'])->references(['id'])->on('p_type_echeances')->onUpdate('CASCADE')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('d_document_echeances', function (Blueprint $table) {
            $table->dropForeign('d_document_echeances_d_document_header_id_foreign');
            $table->dropForeign('d_document_echeances_p_type_echeance_id_foreign');
        });
    }
};
