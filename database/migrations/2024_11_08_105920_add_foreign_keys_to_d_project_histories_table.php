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
        Schema::table('d_project_histories', function (Blueprint $table) {
            $table->foreign(['d_project_id'])->references(['id'])->on('d_projects')->onUpdate('CASCADE')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('d_project_histories', function (Blueprint $table) {
            $table->dropForeign('d_project_histories_d_project_id_foreign');
        });
    }
};
