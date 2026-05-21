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
        Schema::table('d_client_histories', function (Blueprint $table) {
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
        Schema::table('d_client_histories', function (Blueprint $table) {
            $table->dropForeign('d_client_histories_d_client_id_foreign');
        });
    }
};
