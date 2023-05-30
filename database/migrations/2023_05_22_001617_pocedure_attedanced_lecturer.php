<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PocedureAttedancedLecturer extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::unprepared("
        CREATE DEFINER=`root`@`localhost` PROCEDURE IF NOT EXISTS `AttedancedLecturer`(IN user INT)
            BEGIN
                SELECT
                    tbl_t_attedance.id_tta,
                    tbl_m_lab.no_room_tml as room,
                    tbl_m_course.name_tmc as course,
                    dayIndo(tbl_t_attedance.time_tta) AS dayIndo,
                    dateIndo(tbl_t_attedance.time_tta) AS dateIndo,
                    DATE_FORMAT(tbl_t_attedance.time_tta, '%H:%i') AS hoursIndo,
                    (COUNT(*)-1)  AS total
                FROM
                    tbl_t_attedance
                JOIN tbl_m_user ON tbl_m_user.id_tmu = tbl_t_attedance.id_tmu
                JOIN tbl_m_schedule ON tbl_m_schedule.id_tms = tbl_t_attedance.id_tms
                JOIN tbl_m_lab ON tbl_m_lab.id_tml = tbl_m_schedule.id_tml
                JOIN tbl_m_course ON tbl_m_course.id_tmc = tbl_m_schedule.id_tmc
                WHERE
                    tbl_m_schedule.id_tms IN (
                        SELECT id_tms
                        FROM tbl_m_schedule
                        WHERE id_tmu = user
                        ORDER BY id_tms DESC
                    )
                GROUP BY
                    tbl_m_schedule.id_tms,
                    DATE(tbl_t_attedance.time_tta)
                ORDER BY
                    DATE(tbl_t_attedance.time_tta) DESC,
                    tbl_m_schedule.id_tms;
            END
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS AttedancedLecturer;');
    }
}