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
        Schema::table('d_document_lines', function (Blueprint $table) {
            $table->foreign(['d_document_header_id'])->references(['id'])->on('d_document_headers')->onUpdate('CASCADE')->onDelete('CASCADE');
            $table->foreign(['d_property_id'])->references(['id'])->on('d_properties')->onUpdate('CASCADE')->onDelete('CASCADE');
            $table->foreign(['line_parent_id'])->references(['id'])->on('d_document_lines')->onUpdate('NO ACTION')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('d_document_lines', function (Blueprint $table) {
            $table->dropForeign('d_document_lines_d_document_header_id_foreign');
            $table->dropForeign('d_document_lines_d_property_id_foreign');
            $table->dropForeign('d_document_lines_line_parent_id_foreign');
        });
    }
};
