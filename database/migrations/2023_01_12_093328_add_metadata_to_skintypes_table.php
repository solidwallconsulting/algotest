<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMetadataToSkintypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('skintypes', function (Blueprint $table) {
            $table->string('meta_title')->after('trie')->nullable();
            $table->text('meta_description')->after('meta_title')->nullable();
            $table->string('meta_keywords')->after('meta_description')->nullable();
            $table->string('meta_canonical')->after('meta_keywords')->nullable();
            $table->string('meta_robots')->after('meta_canonical')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('skintypes', function (Blueprint $table) {
            //
        });
    }
}
