<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_m_user', function (Blueprint $table) {
            $table->increments('id_tmu');
            $table->string('number_id_tmu', 30);
            $table->string('name_tmu', 30)->nullable();
            $table->string('class_tmu', 7)->nullable();
            $table->string('study_program_tmu', 50)->nullable();
            $table->string('faculty_tmu', 50)->nullable();
            $table->string('place_of_birth_tmu', 30)->nullable();
            $table->date('date_of_birth_tmu')->nullable();
            $table->string('handphone_tmu', 15)->nullable();
            $table->string('photo_tmu')->nullable(); 
            $table->string('email_tmu', 50);
            $table->enum('role_tmu', ['ADMIN', 'DOSEN', 'MAHASISWA'])->default('MAHASISWA');
            $table->text('password_tmu');
            $table->tinyInteger('status_deactive_tmu')->default(0);
            $table->tinyInteger('status_deleted_tmu')->default(0);
            $table->integer('created_by_tmu')->unsigned()->nullable();
            $table->timestamp('created_date_tmu')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->integer('updated_by_tmu')->nullable();
            $table->timestamp('updated_date_tmu')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_m_user');
    }
}