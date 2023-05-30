<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'tbl_m_user';
    protected $primaryKey = 'id_tmu';
    protected $fillable = [
        'id_tmu' .
        'number_id_tmu',
        'name_tmu',
        'class_tmu',
        'study_program_tmu',
        'faculty_tmu',
        'place_of_birth_tmu',
        'date_of_birth_tmu',
        'handphone_tmu',
        'photo_tmu',
        'email_tmu',
        'password_tmu',
        'status_deactive_tmu',
        'status_deleted_tmu',
        'created_by_tmu',
        'created_date_tmu',
        'updated_by_tmu',
        'updated_date_tmu',
    ];

    public function getAuthPassword()
    {
        return $this->password_tmu;
    }

    public function setUpdatedAt($value)
    {
      return NULL;
    }


    public function setCreatedAt($value)
    {
      return NULL;
    }

}