<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PocedureCsvUserDate extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $procedure = "
        CREATE DEFINER=`root`@`localhost` PROCEDURE IF NOT EXISTS  `csvUsersDate` (IN `p_id` INT, IN `p_awal` DATE, IN `p_akhir` DATE)
        BEGIN
            SELECT 
                tbl_t_attedance.id_tta,
                tbl_m_user.number_id_tmu as nim,
                tbl_m_user.name_tmu as name,
                UPPER(tbl_m_user.class_tmu) as class,
                tbl_m_course.name_tmc as course,
                tbl_m_lab.no_room_tml as lab,
                dateIndo(tbl_t_attedance.time_tta) as dateIndo,
                dayIndo(tbl_t_attedance.time_tta) as dayIndo,
                DATE_FORMAT(tbl_t_attedance.time_tta, '%H:%i') AS hoursIndo
            FROM
                tbl_t_attedance
            JOIN tbl_m_user ON tbl_m_user.id_tmu = tbl_t_attedance.id_tmu
            JOIN tbl_m_schedule ON tbl_m_schedule.id_tms = tbl_t_attedance.id_tms
            JOIN tbl_m_lab ON tbl_m_lab.id_tml = tbl_m_schedule.id_tml
            JOIN tbl_m_course ON tbl_m_course.id_tmc = tbl_m_schedule.id_tmc
            WHERE
                tbl_m_schedule.id_tms = p_id
                AND DATE(tbl_t_attedance.time_tta) BETWEEN p_awal AND p_akhir
                AND tbl_m_user.id_tmu NOT IN (
                    SELECT tbl_m_user.id_tmu
                    FROM tbl_m_user
                    JOIN tbl_m_schedule ON tbl_m_user.id_tmu = tbl_m_schedule.id_tmu
                    WHERE tbl_m_schedule.id_tms = p_id
                )
            GROUP BY 
                tbl_m_user.id_tmu, 
                WEEK(tbl_t_attedance.time_tta),
                tbl_t_attedance.id_tta
            ORDER BY
                tbl_m_user.class_tmu ASC,
                tbl_m_user.number_id_tmu ASC;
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
        $procedure = "DROP PROCEDURE IF EXISTS csvUsersDate";
        DB::unprepared($procedure);
    }
}