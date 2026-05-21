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
        Schema::create('d_clients', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->string('email', 191)->nullable()->unique();
            $table->string('reference')->nullable()->unique();
            $table->boolean('active')->default(true);
            $table->integer('state');
            $table->string('contact')->nullable();
            $table->string('phone_number_1')->nullable()->unique();
            $table->string('phone_number_2')->nullable()->unique();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->integer('zip_code')->nullable();
            $table->unsignedBigInteger('p_client_category_id')->nullable()->index('d_clients_p_client_category_id_foreign');
            $table->unsignedBigInteger('p_client_type_id')->nullable()->index('d_clients_p_client_type_id_foreign');
            $table->rememberToken();
            $table->timestamps();
            $table->unsignedBigInteger('p_client_type_people_id')->nullable()->index('d_clients_p_client_type_people_id_foreign');
            $table->string('identifier_number')->nullable();
            $table->date('identifier_date')->nullable();
            $table->string('contact_number')->nullable();
            $table->unsignedBigInteger('commercial_id')->nullable()->index('d_clients_commercial_id_foreign');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('d_clients');
    }
};
