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
        Schema::create('trackings', function (Blueprint $table) {
            $table->id();
            $table->string('item')->nullable();
            $table->string('trackid')->nullable();
            $table->string('port1')->nullable();
            $table->string('clocation')->nullable();
            $table->string('port2')->nullable();
            $table->string('transport')->nullable();
            $table->string('pieces')->nullable();
            $table->string('Weight')->nullable();
            $table->string('fdate')->nullable();
            $table->string('ftime')->nullable();
            $table->string('sdate')->nullable();
            $table->string('stime')->nullable();
            $table->string('status')->nullable();
            $table->longtext('message')->nullable();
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
        Schema::dropIfExists('trackings');
    }
};
