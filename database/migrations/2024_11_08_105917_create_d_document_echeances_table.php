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
        Schema::create('d_document_echeances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('p_type_echeance_id')->index('d_document_echeances_p_type_echeance_id_foreign');
            $table->decimal('amount', 24, 6)->nullable();
            $table->unsignedBigInteger('d_document_header_id')->index('d_document_echeances_d_document_header_id_foreign');
            $table->date('date_echeance')->nullable();
            $table->double('percentage', 8, 2);
            $table->timestamps();
            $table->tinyInteger('pre_contract')->nullable();
            $table->string('bank')->nullable();
            $table->string('reference')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('d_document_echeances');
    }
};
