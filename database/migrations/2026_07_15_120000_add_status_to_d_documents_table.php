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
        Schema::table('d_documents', function (Blueprint $table) {
            $table->string('status')->default('en_attente')->after('description');
            // Possible values: en_attente, valide, refuse, en_cours
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('d_documents', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
