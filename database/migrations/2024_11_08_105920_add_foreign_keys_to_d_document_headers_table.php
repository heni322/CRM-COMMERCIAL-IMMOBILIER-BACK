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
        Schema::table('d_document_headers', function (Blueprint $table) {
            $table->foreign(['creator_id'])->references(['id'])->on('users')->onUpdate('CASCADE')->onDelete('CASCADE');
            $table->foreign(['document_parent_id'])->references(['id'])->on('d_document_headers')->onUpdate('NO ACTION')->onDelete('CASCADE');
            $table->foreign(['d_client_id'])->references(['id'])->on('d_clients')->onUpdate('CASCADE')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('d_document_headers', function (Blueprint $table) {
            $table->dropForeign('d_document_headers_creator_id_foreign');
            $table->dropForeign('d_document_headers_document_parent_id_foreign');
            $table->dropForeign('d_document_headers_d_client_id_foreign');
        });
    }
};
