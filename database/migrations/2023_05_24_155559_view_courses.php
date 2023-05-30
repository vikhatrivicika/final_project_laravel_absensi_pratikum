<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ViewCourses extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Drop the table if it exists
        DB::statement('DROP TABLE IF EXISTS `view_courses`');

        // Create the view
        $viewQuery = "
        CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW IF NOT EXISTS  `view_courses` AS
        SELECT
            tbl_m_course.id_tmc,
            tbl_m_course.name_tmc as course,
            tbl_m_course.sks_tmc as sks,
            tbl_m_course.semester_tmc as semester,
            tbl_m_course.faculty_tmc as faculty,
            tbl_m_course.study_program_tmc as study_program
        FROM	
            tbl_m_course
        WHERE	
            tbl_m_course.status_deleted_tmc = 0
        ORDER BY
            tbl_m_course.id_tmc DESC;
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
        DB::statement('DROP VIEW IF EXISTS `view_courses`');
    }
}
