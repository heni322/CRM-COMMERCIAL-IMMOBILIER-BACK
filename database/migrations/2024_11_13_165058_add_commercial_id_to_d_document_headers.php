<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('d_document_headers', function (Blueprint $table) {
            //
            $table->unsignedBigInteger('commercial_id')->nullable()->index('d_document_headers_commercial_id_foreign');
            $table->foreign('commercial_id', 'd_document_headers_commercial_id_foreign')
                ->references('id')->on('users')->onUpdate('RESTRICT')->onDelete('RESTRICT');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('d_document_headers', function (Blueprint $table) {
            //
            $table->dropForeign('d_document_headers_commercial_id_foreign');
            $table->dropColumn('commercial_id');
        });
    }
};
