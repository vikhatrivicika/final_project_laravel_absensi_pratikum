<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLokasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_m_location', function (Blueprint $table) {
            $table->increments('id_tmlo');
            $table->double('first_longitude_tmlo');
            $table->double('first_latitude_tmlo');
            $table->double('second_longitude_tmlo');
            $table->double('second_latitude_tmlo');
            $table->tinyInteger('status_deactive_tmlo')->default(1);
            $table->tinyInteger('status_deleted_tmlo')->default(0);
            $table->integer('created_by_tmlo');
            $table->timestamp('created_date_tmlo')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
            $table->integer('updated_by_tmlo')->nullable();
            $table->timestamp('updated_date_tmlo')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_m_location');
    }
}