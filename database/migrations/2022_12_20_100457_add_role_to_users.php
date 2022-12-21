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
        Schema::table('users', function (Blueprint $table) {
            //
			$table->string('role')->nullable()->after('id');
			$table->string('mobile_no')->nullable()->after('email');
			$table->string('user_image')->nullable()->after('password');
			$table->integer('status')->default('1')->comment("activate=1,deactivate=0")->after('user_image');
			
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            //
			$table->dropColumn('role');
			$table->dropColumn('mobile_no');
			$table->dropColumn('user_image');
			$table->dropColumn('status');
        });
    }
};
