<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ProcedureSelectSchedule extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $procedure = "
        CREATE DEFINER=`root`@`localhost`PROCEDURE IF NOT EXISTS SelectSchedule(IN user INT)
            BEGIN
                SELECT
                    tbl_m_schedule.id_tms,
                    tbl_m_course.name_tmc AS course,
                    tbl_m_lab.no_room_tml AS room,
                    tbl_m_user.name_tmu AS name,
                    tbl_m_schedule.day_tms AS day,
                    DATE_FORMAT(tbl_m_schedule.early_hours_tms, '%H:%i') AS early_hours,
                    DATE_FORMAT(tbl_m_schedule.final_hour_tms, '%H:%i') AS final_hours,
                    dateIndo(tbl_m_schedule.start_date_tms) AS dateIn
                FROM
                    tbl_m_schedule
                JOIN tbl_m_lab ON tbl_m_lab.id_tml = tbl_m_schedule.id_tml
                JOIN tbl_m_course ON tbl_m_course.id_tmc = tbl_m_schedule.id_tmc
                JOIN tbl_m_user ON tbl_m_user.id_tmu = tbl_m_schedule.id_tmu
                WHERE
                    tbl_m_schedule.id_tmu = user
                ORDER BY
                    tbl_m_schedule.id_tms DESC;
            END
        ";

        DB::unprepared($procedure);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $procedure = "DROP PROCEDURE IF EXISTS SelectSchedule";
        DB::unprepared($procedure);
    }
}
