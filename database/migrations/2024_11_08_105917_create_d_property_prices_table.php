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
        Schema::create('d_property_prices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('entitled')->nullable();
            $table->unsignedBigInteger('d_property_id')->nullable()->index('d_property_prices_d_property_id_foreign');
            $table->unsignedBigInteger('p_client_category_id')->nullable()->index('d_property_prices_p_client_category_id_foreign');
            $table->decimal('selling_price', 24, 6);
            $table->decimal('various_price', 24, 6)->nullable();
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
        Schema::dropIfExists('d_property_prices');
    }
};
