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
        Schema::create('d_document_lines', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('d_document_header_id')->index('d_document_lines_d_document_header_id_foreign');
            $table->unsignedBigInteger('d_property_id')->index('d_document_lines_d_property_id_foreign');
            $table->text('designation_article')->nullable();
            $table->decimal('qte', 24, 6)->nullable();
            $table->decimal('price_unitaire_HT', 24, 6);
            $table->decimal('discount', 24, 6);
            $table->decimal('price_unitaire_HTNet', 24, 6);
            $table->decimal('amount_TVA', 24, 6)->nullable();
            $table->decimal('price_unitaire_TTC', 24, 6);
            $table->decimal('amount_HT', 24, 6)->nullable();
            $table->decimal('amount_HTNet', 24, 6)->nullable();
            $table->decimal('amount_TTC', 24, 6)->nullable();
            $table->text('comment')->nullable();
            $table->timestamps();
            $table->decimal('lotiss_fees', 24, 6)->nullable();
            $table->decimal('trustee_fees', 24, 6)->nullable();
            $table->decimal('folder_fees', 24, 6)->nullable();
            $table->decimal('lawyer_fees', 24, 6)->nullable();
            $table->decimal('others_fees', 24, 6)->nullable();
            $table->decimal('cpf', 24, 6)->nullable();
            $table->decimal('registration_fees', 24, 6)->nullable();
            // $table->decimal('registration_fees_compl', 24, 6)->nullable();
            $table->string('project_name')->nullable();
            $table->decimal('total_fees', 24, 6)->nullable();
            $table->string('reference_property')->nullable();
            $table->string('entitled_property')->nullable();
            $table->decimal('amount_total', 24, 6)->nullable();
            $table->integer("tva");
            $table->unsignedBigInteger('line_parent_id')->nullable()->index('d_document_lines_line_parent_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('d_document_lines');
    }
};
