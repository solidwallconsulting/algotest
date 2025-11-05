<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUuidToGammesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('gammes', function (Blueprint $table) {
            //
            $table->string('uuid')->after('id')->nullable()->unique();
            $table->text('description')->after('name')->nullable();
            $table->string('function')->after('description')->nullable();
            $table->string('skin')->after('description')->nullable();
            $table->integer('show')->after('image')->nullable()->default(0);
            $table->integer('hidden')->after('categorie_id')->nullable()->default(0);
            $table->integer('restrictedToPriviliged')->after('hidden')->nullable()->default(0);
        }); 
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('gammes', function (Blueprint $table) {
            //
        });
    }
}
