<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ViewSchedule extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Drop the table if it exists
        DB::statement('DROP TABLE IF EXISTS `view_schedule`');

        // Create the view
        $viewQuery = "
        CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW IF NOT EXISTS  `view_schedule` AS
        SELECT
            `tbl_m_schedule`.`id_tms`,
            `tbl_m_user`.`id_tmu`,
            `tbl_m_course`.`id_tmc`,
            `tbl_m_lab`.`id_tml`,
            `tbl_m_user`.`number_id_tmu`,
            `tbl_m_course`.`name_tmc` AS `course`,
            `tbl_m_lab`.`no_room_tml` AS `room`,
            `tbl_m_user`.`name_tmu` AS `name`,
            `tbl_m_schedule`.`day_tms` AS `day`,
            date_format(`tbl_m_schedule`.`early_hours_tms`, '%H:%i') AS `early_hours`,
            date_format(`tbl_m_schedule`.`final_hour_tms`, '%H:%i') AS `final_hours`,
            `dateIndo`(`tbl_m_schedule`.`start_date_tms`) AS `dateIn`,
            `tbl_m_schedule`.`start_date_tms` AS dateSql,
            `tbl_m_schedule`.`early_hours_tms` AS earlySql,
            `tbl_m_schedule`.`final_hour_tms` AS finalSql,
            `tbl_m_schedule`.`status_deactive_tms` AS `deactive`
        FROM
            (((`tbl_m_schedule`
            JOIN `tbl_m_lab` ON (`tbl_m_lab`.`id_tml` = `tbl_m_schedule`.`id_tml`))
            JOIN `tbl_m_course` ON (`tbl_m_course`.`id_tmc` = `tbl_m_schedule`.`id_tmc`))
            JOIN `tbl_m_user` ON (`tbl_m_user`.`id_tmu` = `tbl_m_schedule`.`id_tmu`))
        ORDER BY `tbl_m_schedule`.`id_tms` DESC;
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
        // Drop the view
        DB::statement('DROP VIEW IF EXISTS `view_schedule`');
    }
}
