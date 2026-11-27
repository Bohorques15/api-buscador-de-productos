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
        Schema::create('enterprises', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->string("slug")->unique();
            $table->longText("description")->nullable();
            $table->string("latitude")->nullable();
            $table->string("longitude")->nullable();
            $table->string("x_url")->nullable();
            $table->text("logo")->nullable();
            $table->text("address")->nullable();
            $table->text("config_url")->nullable();
            $table->text("business_type")->nullable();
            $table->text("banner")->nullable();
            $table->text("user_name")->nullable();
            $table->timestamps();
        });

        Schema::create('category_enterprise', function (Blueprint $table) {
            $table->foreignId('category_id')->constrained();
            $table->foreignId('enterprise_id')->constrained();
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
        Schema::dropIfExists('category_enterprise');
        Schema::dropIfExists('enterprises');
    }
};
