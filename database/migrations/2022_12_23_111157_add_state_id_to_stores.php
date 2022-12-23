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
        Schema::table('stores', function (Blueprint $table) {
            //
			$table->bigInteger('state_id')->unsigned()->after('id');
			$table->bigInteger('city_id')->unsigned()->after('state_id');
			$table->string('pincode_id')->after('city_id');
			$table->string('image')->after('email');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('stores', function (Blueprint $table) {
            //
			$table->dropColumn('state_id');
			$table->dropColumn('city_id');
			$table->dropColumn('pincode_id');
			$table->dropColumn('image');
        });
    }
};
