<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductSkintypeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_skintype', function (Blueprint $table) {
            $table->bigInteger('product_id')->unsigned();
            $table->bigInteger('skintype_id')->unsigned();
            $table->primary(['product_id', 'skintype_id']);//added the primary keys
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');//foreign key
            $table->foreign('skintype_id')->references('id')->on('skintypes')->onDelete('cascade');//foreign key
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_skintype');
    }
}
