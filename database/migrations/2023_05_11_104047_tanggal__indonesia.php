<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class TanggalIndonesia extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::unprepared('CREATE FUNCTION IF NOT EXISTS dateIndo(dateValue DATE) RETURNS VARCHAR(100) CHARSET utf8mb4
            BEGIN
                DECLARE dayOfMonth INT;
                DECLARE monthName VARCHAR(255);
                DECLARE year INT;
                DECLARE result VARCHAR(255);

                SET dayOfMonth = DAY(dateValue);
                SET monthName = CASE
                    WHEN MONTH(dateValue) = 1 THEN "Januari"
                    WHEN MONTH(dateValue) = 2 THEN "Februari"
                    WHEN MONTH(dateValue) = 3 THEN "Maret"
                    WHEN MONTH(dateValue) = 4 THEN "April"
                    WHEN MONTH(dateValue) = 5 THEN "Mei"
                    WHEN MONTH(dateValue) = 6 THEN "Juni"
                    WHEN MONTH(dateValue) = 7 THEN "Juli"
                    WHEN MONTH(dateValue) = 8 THEN "Agustus"
                    WHEN MONTH(dateValue) = 9 THEN "September"
                    WHEN MONTH(dateValue) = 10 THEN "Oktober"
                    WHEN MONTH(dateValue) = 11 THEN "November"
                    WHEN MONTH(dateValue) = 12 THEN "Desember"
                END;
                SET year = YEAR(dateValue);

                SET result = CONCAT(dayOfMonth, " ", monthName, " ", year);

                RETURN result;
            END');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::unprepared('DROP FUNCTION IF EXISTS dateIndo');
    }
}