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
        Schema::table('users', function (Blueprint $table) {
            $table->foreign(['p_client_category_id'])->references(['id'])->on('p_client_categories')->onUpdate('CASCADE')->onDelete('CASCADE');
            $table->foreign(['type'])->references(['id'])->on('p_current_pieces')->onUpdate('CASCADE')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('users_p_client_category_id_foreign');
            $table->dropForeign('users_type_foreign');
        });
    }
};
