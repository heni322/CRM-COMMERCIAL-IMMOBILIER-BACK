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
        Schema::table('d_property_prices', function (Blueprint $table) {
            $table->foreign(['d_property_id'])->references(['id'])->on('d_properties')->onUpdate('CASCADE')->onDelete('CASCADE');
            $table->foreign(['p_client_category_id'])->references(['id'])->on('p_client_categories')->onUpdate('CASCADE')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('d_property_prices', function (Blueprint $table) {
            $table->dropForeign('d_property_prices_d_property_id_foreign');
            $table->dropForeign('d_property_prices_p_client_category_id_foreign');
        });
    }
};
