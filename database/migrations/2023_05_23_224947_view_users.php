<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ViewUsers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Drop the table if it exists
        DB::statement('DROP TABLE IF EXISTS `view_user`');

        // Create the view
        $viewQuery = "
        CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW IF NOT EXISTS  `view_user` AS
        SELECT
            `tbl_m_user`.`id_tmu`,
            `tbl_m_user`.`number_id_tmu` AS number,
            `tbl_m_user`.`email_tmu` AS email,
            `tbl_m_user`.`name_tmu` AS name,
            `tbl_m_user`.`role_tmu` AS role,
            `tbl_m_user`.`status_deactive_tmu` AS deactive
        FROM
            `tbl_m_user`
        WHERE
            `tbl_m_user`.`status_deleted_tmu` = 0
        ORDER BY
             `tbl_m_user`.`id_tmu` DESC;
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
        DB::statement('DROP VIEW IF EXISTS `view_user`');
    }
}