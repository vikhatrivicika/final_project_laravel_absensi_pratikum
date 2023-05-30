<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class NamaHari extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::unprepared('CREATE FUNCTION IF NOT EXISTS dayIndo(dateValue DATE) RETURNS VARCHAR(20) CHARSET utf8mb4
        BEGIN
            DECLARE hari VARCHAR(20);
            SET lc_time_names = "id_ID";

            SET hari = DAYNAME(dateValue);

            RETURN hari;
        END');
    }

    public function down()
    {
        DB::unprepared('DROP FUNCTION IF EXISTS dayIndo');
    }

}