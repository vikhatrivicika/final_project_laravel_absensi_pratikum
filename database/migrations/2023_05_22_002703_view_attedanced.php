<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ViewAttedanced extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Drop the table if it exists
        DB::statement('DROP TABLE IF EXISTS `view_attendance`');

        // Create the view
        $viewQuery = "
        CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW IF NOT EXISTS `view_attendance` AS
        SELECT
            `tbl_t_attedance`.`id_tta`,
            `tbl_m_user`.`number_id_tmu` AS `number`,
            `tbl_m_user`.`name_tmu` AS `name`,
            `tbl_m_user`.`role_tmu` AS `role`,
            `tbl_m_lab`.`no_room_tml` AS `room`,
            `tbl_m_course`.`name_tmc` AS `course`,
            dayIndo(`tbl_t_attedance`.`time_tta`) AS `dayIndo`,
            dateIndo(`tbl_t_attedance`.`time_tta`) AS `dateIndo`,
            DATE_FORMAT(tbl_t_attedance.time_tta, '%H:%i') AS hoursIndo,
            `tbl_t_attedance`.`status_deactive_tta` AS `deactive`
        FROM
            ((((`tbl_t_attedance`
            JOIN `tbl_m_user` ON (`tbl_m_user`.`id_tmu` = `tbl_t_attedance`.`id_tmu`))
            JOIN `tbl_m_schedule` ON (`tbl_m_schedule`.`id_tms` = `tbl_t_attedance`.`id_tms`))
            JOIN `tbl_m_lab` ON (`tbl_m_lab`.`id_tml` = `tbl_m_schedule`.`id_tml`))
            JOIN `tbl_m_course` ON (`tbl_m_course`.`id_tmc` = `tbl_m_schedule`.`id_tmc`))
        ORDER BY `tbl_t_attedance`.`time_tta` DESC;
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
        DB::statement('DROP VIEW IF EXISTS `view_attendance`');
    }
}
