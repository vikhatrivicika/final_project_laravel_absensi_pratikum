<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ProcedureAttedanceStudent extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::unprepared("
        CREATE DEFINER=`root`@`localhost`PROCEDURE IF NOT EXISTS AttedanceStudent (IN id INT)
            BEGIN
                SELECT
                    tbl_t_attedance.id_tta,
                    tbl_m_user.id_tmu,
                    tbl_m_lab.no_room_tml as room,
                    tbl_m_course.name_tmc as course,
                    dayIndo(tbl_t_attedance.time_tta) AS dayIndo,
                    dateIndo(tbl_t_attedance.time_tta) AS dateIndo,
                    DATE_FORMAT(tbl_t_attedance.time_tta, '%H:%i') AS hoursIndo
                FROM
                    tbl_t_attedance
                JOIN tbl_m_user ON tbl_m_user.id_tmu = tbl_t_attedance.id_tmu
                JOIN tbl_m_schedule ON tbl_m_schedule.id_tms = tbl_t_attedance.id_tms
                JOIN tbl_m_lab ON tbl_m_lab.id_tml = tbl_m_schedule.id_tml
                JOIN tbl_m_course ON tbl_m_course.id_tmc = tbl_m_schedule.id_tmc
                WHERE
                    tbl_t_attedance.id_tmu = id
                ORDER BY
                    tbl_t_attedance.time_tta DESC;
            END ;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS AttedanceStudent');
    }
}