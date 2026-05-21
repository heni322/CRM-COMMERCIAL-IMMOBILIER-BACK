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
        Schema::table('d_clients', function (Blueprint $table) {
            $table->foreign(['commercial_id'])->references(['id'])->on('users')->onUpdate('CASCADE')->onDelete('CASCADE');
            $table->foreign(['p_client_category_id'])->references(['id'])->on('p_client_categories')->onUpdate('CASCADE')->onDelete('CASCADE');
            $table->foreign(['p_client_type_id'])->references(['id'])->on('p_client_types')->onUpdate('CASCADE')->onDelete('CASCADE');
            $table->foreign(['p_client_type_people_id'])->references(['id'])->on('p_client_type_people')->onUpdate('CASCADE')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('d_clients', function (Blueprint $table) {
            $table->dropForeign('d_clients_commercial_id_foreign');
            $table->dropForeign('d_clients_p_client_category_id_foreign');
            $table->dropForeign('d_clients_p_client_type_id_foreign');
            $table->dropForeign('d_clients_p_client_type_people_id_foreign');
        });
    }
};
