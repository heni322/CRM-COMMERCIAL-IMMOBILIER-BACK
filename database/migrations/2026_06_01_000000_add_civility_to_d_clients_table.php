<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('d_clients', function (Blueprint $table) {
            $table->string('civility')->default('Mr')->after('name');
        });
    }

    public function down()
    {
        Schema::table('d_clients', function (Blueprint $table) {
            $table->dropColumn('civility');
        });
    }
};
