<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ViewLabs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Drop the table if it exists
        DB::statement('DROP TABLE IF EXISTS `view_labs`');

        // Create the view
        $viewQuery = "
        CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW IF NOT EXISTS  `view_labs` AS
        SELECT 
            tbl_m_lab.id_tml,
            tbl_m_lab.no_room_tml as room
        FROM 
            tbl_m_lab
        WHERE
            tbl_m_lab.status_deleted_tml = 0
        ORDER BY
            tbl_m_lab.id_tml DESC;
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
        DB::statement('DROP VIEW IF EXISTS `view_labs`');
    }

}
