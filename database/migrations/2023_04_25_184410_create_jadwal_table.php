<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJadwalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_m_schedule', function (Blueprint $table) {
            $table->increments('id_tms');
            $table->unsignedInteger('id_tmu');
            $table->foreign('id_tmu')->references('id_tmu')->on('tbl_m_user')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedInteger('id_tml');
            $table->foreign('id_tml')->references('id_tml')->on('tbl_m_lab')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedInteger('id_tmc');
            $table->foreign('id_tmc')->references('id_tmc')->on('tbl_m_course')->onDelete('cascade')->onUpdate('cascade');
            $table->enum('day_tms', ['SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU', 'MINGGU']);
            $table->time('early_hours_tms');
            $table->time('final_hour_tms');
            $table->date('start_date_tms');
            $table->tinyInteger('status_deactive_tms')->default(0);
            $table->integer('created_by_tms');
            $table->timestamp('created_date_tms')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
            $table->integer('updated_by_tms')->nullable();
            $table->timestamp('updated_date_tms')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_m_schedule');
    }
}