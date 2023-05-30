<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_m_lab', function (Blueprint $table) {
            $table->increments('id_tml');
            $table->string('no_room_tml', 10);
            $table->tinyInteger('status_deleted_tml')->default(0);
            $table->integer('created_by_tml');
            $table->timestamp('created_date_tml')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
            $table->integer('updated_by_tml')->nullable();
            $table->timestamp('updated_date_tml')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_m_lab');
    }
}