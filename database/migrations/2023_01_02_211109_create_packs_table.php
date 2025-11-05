<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePacksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('packs', function (Blueprint $table) {
            $table->id();
            $table->string('hidden')->default('false');
            $table->string('uuid')->unique();
            $table->string('name');
            $table->string('price');
            $table->string('specialPrice')->nullable();
            $table->text('description')->nullable();
            $table->string('discount')->nullable();
            $table->string('discountPrice')->nullable();
            $table->string('discountEnabled')->default('false');
            $table->string('discountStartDate')->nullable();
            $table->string('discountEndDate')->nullable();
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
        Schema::dropIfExists('packs');
    }
}
