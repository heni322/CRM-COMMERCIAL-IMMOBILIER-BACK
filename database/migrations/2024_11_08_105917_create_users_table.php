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
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->string('reference')->nullable()->unique();
            $table->string('email', 191)->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->tinyInteger('auth')->default(0);
            $table->boolean('active')->default(true);
            $table->integer('state');
            $table->string('contact')->nullable();
            $table->string('phone_number_1')->nullable();
            $table->unsignedBigInteger('type')->nullable()->index('users_type_foreign');
            $table->string('phone_number_2')->nullable()->unique();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->unsignedBigInteger('p_client_category_id')->nullable()->index('users_p_client_category_id_foreign');
            $table->rememberToken();
            $table->timestamps();
            $table->integer('zip_code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
