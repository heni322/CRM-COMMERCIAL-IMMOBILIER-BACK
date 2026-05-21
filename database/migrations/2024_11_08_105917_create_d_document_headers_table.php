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
        Schema::create('d_document_headers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('reference')->nullable()->unique();
            $table->string('num_piece')->nullable();
            $table->unsignedBigInteger('creator_id')->index('d_document_headers_creator_id_foreign');
            $table->unsignedBigInteger('d_client_id')->index('d_document_headers_d_client_id_foreign');
            $table->integer('state');
            $table->unsignedBigInteger('document_parent_id')->nullable()->index('d_document_headers_document_parent_id_foreign');
            $table->date('date_document');
            $table->decimal('amount_total_negative', 24, 6)->nullable();
            $table->decimal('amount_HT_total', 24, 6)->nullable();
            $table->decimal('amount_discount', 24, 6)->nullable();
            $table->decimal('amount_HTNet_total', 24, 6)->nullable();
            $table->decimal('amount_TVA_total', 24, 6)->nullable();
            $table->decimal('amount_TTC_total', 24, 6)->nullable();
            $table->decimal('amount_NetaPayer', 24, 6)->nullable();
            $table->decimal('amount_TVA', 24, 6)->nullable();
            $table->boolean('payed')->default(false);
            $table->string('file_path')->nullable();
            $table->text('comment')->nullable();
            $table->string('object')->nullable();
            $table->timestamps();
            $table->integer('nature');
            $table->integer('step');
            $table->string('client_contact')->nullable();
            $table->json('project_ids');
            $table->decimal('total_fees', 24, 6)->nullable();
            $table->decimal('amount_total', 24, 6)->nullable();
            $table->date('date_echeance')->nullable();
            $table->tinyInteger('transferred')->nullable();
            $table->date('date_desistement')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('d_document_headers');
    }
};
