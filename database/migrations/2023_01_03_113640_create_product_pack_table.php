<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductPackTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_pack', function (Blueprint $table) {
            $table->bigInteger('product_id')->unsigned();
            $table->bigInteger('pack_id')->unsigned();
            $table->primary(['product_id', 'pack_id']);//added the primary keys
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');//foreign key
            $table->foreign('pack_id')->references('id')->on('packs')->onDelete('cascade');//foreign key
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_pack');
    }
}
