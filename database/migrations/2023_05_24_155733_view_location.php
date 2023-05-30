<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ViewLocation extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Drop the table if it exists
        DB::statement('DROP TABLE IF EXISTS `view_location`');

        // Create the view
        $viewQuery = "
        CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW IF NOT EXISTS  `view_location` AS
        SELECT
            tbl_m_location.id_tmlo,
            tbl_m_location.first_longitude_tmlo as first_longitude,
            tbl_m_location.second_longitude_tmlo as second_longitude,
            tbl_m_location.first_latitude_tmlo as first_latitude,
            tbl_m_location.second_latitude_tmlo as second_latitude,
            tbl_m_location.status_deactive_tmlo as deactive
        FROM
            tbl_m_location
        WHERE
            tbl_m_location.status_deleted_tmlo = 0;
            ";

        DB::statement($viewQuery);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('DROP VIEW IF EXISTS `view_location`');
    }
}