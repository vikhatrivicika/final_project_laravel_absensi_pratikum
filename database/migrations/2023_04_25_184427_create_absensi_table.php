<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAbsensiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_t_attedance', function (Blueprint $table) {
            $table->increments('id_tta');
            $table->unsignedInteger('id_tms');
            $table->foreign('id_tms')->references('id_tms')->on('tbl_m_schedule')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedInteger('id_tmu');
            $table->foreign('id_tmu')->references('id_tmu')->on('tbl_m_user')->onDelete('cascade')->onUpdate('cascade');
            $table->double('longitude_tta');
            $table->double('latitude_tta');
            $table->text('serial_number_tta');
            $table->timestamp('time_tta')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
            $table->tinyInteger('status_deactive_tta')->default(0);
            $table->integer('updated_by_tta')->nullable();
            $table->timestamp('updated_date_tta')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_t_attedance');
    }
}