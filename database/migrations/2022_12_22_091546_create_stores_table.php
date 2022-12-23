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
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
			$table->string('store_number');
            $table->string('store_name');
			$table->string('address');
            $table->string('mobile_no');
			$table->string('email')->nullable();
			$table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
			$table->enum('status', ['0', '1'])->default('1');
			$table->softDeletes();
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
        Schema::dropIfExists('stores');
    }
};
