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
        Schema::create('d_properties', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('entitled')->nullable();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('d_project_id')->index('d_properties_d_project_id_foreign');
            $table->unsignedBigInteger('d_bloc_id')->nullable()->index('d_properties_d_bloc_id_foreign');
            $table->unsignedBigInteger('p_property_type_id')->index('d_properties_p_property_type_id_foreign');
            $table->unsignedBigInteger('p_usage_type_id')->nullable()->index('d_properties_p_usage_type_id_foreign');
            $table->string('surface')->nullable();
            $table->string('covered_surface')->nullable();
            $table->decimal('selling_price', 24, 6)->nullable();
            // $table->decimal('various_price', 24, 6)->nullable();
            // $table->decimal('m_price', 24, 6)->nullable();
            $table->string('floor')->nullable();
            $table->string('piece_number')->nullable();
            $table->integer('state');
            $table->string('reference')->nullable()->unique();
            $table->decimal('lotiss_fees', 24, 6)->nullable();
            $table->decimal('trustee_fees', 24, 6)->nullable();
            $table->decimal('folder_fees', 24, 6)->nullable();
            $table->decimal('lawyer_fees', 24, 6)->nullable();
            $table->decimal('others_fees', 24, 6)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('d_properties');
    }
};
