<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatakuliahTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_m_course', function (Blueprint $table) {
            $table->increments('id_tmc');
            $table->string('name_tmc', 150);
            $table->tinyInteger('sks_tmc');
            $table->tinyInteger('semester_tmc');
            $table->string('faculty_tmc', 50);
            $table->string('study_program_tmc', 50);
            $table->tinyInteger('status_deleted_tmc')->default(0);
            $table->integer('created_by_tmc');
            $table->timestamp('created_date_tmc')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
            $table->integer('updated_by_tmc')->nullable();
            $table->timestamp('updated_date_tmc')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_m_course');
    }
}