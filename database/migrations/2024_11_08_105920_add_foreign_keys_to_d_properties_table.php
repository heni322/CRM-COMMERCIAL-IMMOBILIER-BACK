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
        Schema::table('d_properties', function (Blueprint $table) {
            $table->foreign(['d_bloc_id'])->references(['id'])->on('d_blocs')->onUpdate('CASCADE')->onDelete('CASCADE');
            $table->foreign(['d_project_id'])->references(['id'])->on('d_projects')->onUpdate('CASCADE')->onDelete('CASCADE');
            $table->foreign(['p_property_type_id'])->references(['id'])->on('p_property_types')->onUpdate('CASCADE')->onDelete('CASCADE');
            $table->foreign(['p_usage_type_id'])->references(['id'])->on('p_usage_types')->onUpdate('CASCADE')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('d_properties', function (Blueprint $table) {
            $table->dropForeign('d_properties_d_bloc_id_foreign');
            $table->dropForeign('d_properties_d_project_id_foreign');
            $table->dropForeign('d_properties_p_property_type_id_foreign');
            $table->dropForeign('d_properties_p_usage_type_id_foreign');
        });
    }
};
